<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class SalesController extends Controller
{
    /**
     * 購入処理API
     */
    public function purchase(Request $request) {
        try {
            DB::beginTransaction();

            $product_id = $request->input('product_id');
            $quantity = $request->input('quantity', 1);

            // 商品情報の取得とロック（在庫の競合防止）
            $product = Product::lockForUpdate()->find($product_id);

            // 商品が存在しない場合
            if (!$product) {
                return response()->json(['message' => '商品が存在しません。'], 404);
            }

            // 在庫が0、または購入希望数より少ない場合
            if ($product->stock < $quantity || $product->stock <= 0) {
                return response()->json(['message' => '在庫が不足しているため購入できません。'], 400);
            }

            // ① salesテーブルにレコードを追加
            Sale::create([
                'product_id' => $product_id,
            ]);

            // ② productsテーブルの在庫数を減算
            $product->stock -= $quantity;
            $product->save();

            DB::commit();

            return response()->json(['message' => '購入が完了しました。'], 200);

        } catch (Exception $exception) {
            DB::rollBack();
            return response()->json(['message' => '購入処理に失敗しました。'], 500);
        }
    }
}
