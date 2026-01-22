<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Company;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class ProductController extends Controller
{
    public function index(Request $request) {
        $product_model = new Product();
        $params = $request->only([
            'keyword',
            'company_id',
            'min_price',
            'max_price',
            'min_stock',
            'max_stock',
            'sort',
            'direction'
        ]);

        $products = $product_model->searchProducts($params)->load('company');
        $companies = Company::all();

        if ($request->ajax()) {
            return response()->json([
                'products' => $products
            ]);
        }

        return view('products.index', compact('products', 'companies'));
    }

    public function create() {
        $companies = Company::all();
        return view('products.create', compact('companies'));
    }

    public function store(ProductRequest $request) {
        try {
            DB::beginTransaction();

            $img_path = null;
            if ($request->hasFile('img_path')) {
                $file = $request->file('img_path');
                $file_name = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/images', $file_name);
                $img_path = 'storage/images/' . $file_name;
            }

            Product::create([
                'product_name' => $request->product_name,
                'company_id' => $request->company_id,
                'price' => $request->price,
                'stock' => $request->stock,
                'comment' => $request->comment,
                'img_path' => $img_path,
            ]);

            DB::commit();
            return back()->with('success', '商品を登録しました。');

        } catch (Exception $exception) {
            DB::rollBack();
            return back()->withInput()->with('error', '登録に失敗しました: ' . $exception->getMessage());
        }
    }

    public function show(Product $product) {
        return view('products.show', compact('product'));
    }

    public function destroy(Product $product) {
        try {
            DB::beginTransaction();

            $product->delete();
            DB::commit();

            return response()->json(['success' => '商品を削除しました。']);

        } catch (Exception $exception) {
            DB::rollBack();
            return response()->json(['error' => '削除に失敗しました。'], 500);
        }
    }

    public function edit(Product $product) {
        $companies = Company::all();
        return view('products.edit', compact('product', 'companies'));
    }

    public function update(ProductRequest $request, Product $product) {
        try {
            DB::beginTransaction();

            $update_data = [
                'product_name' => $request->product_name,
                'price' => $request->price,
                'stock' => $request->stock,
                'company_id' => $request->company_id,
                'comment' => $request->comment,
            ];

            if ($request->hasFile('img_path')) {
                $file = $request->file('img_path');
                $file_name = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/images', $file_name);
                $update_data['img_path'] = 'storage/images/' . $file_name;
            }

            $product->update($update_data);

            DB::commit();
            return redirect()->route('products.edit', $product->id)
                ->with('success', '情報を更新しました。');

        } catch (Exception $exception) {
            DB::rollBack();
            return back()->withInput()->with('error', '更新に失敗しました。');
        }
    }
}
