<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Company;

class ProductController extends Controller
{
    public function index(Request $request) {
        $keyword = $request->input('keyword');
        $company_id = $request->input('company_id');

        $product_model = new Product();
        $products = $product_model->searchProducts($keyword, $company_id);

        $companies = Company::all();

        return view('products.index', compact('products', 'companies'));
    }

    public function create() {
        $companies = Company::all();
        return view('products.create', compact('companies'));
    }

    public function store(Request $request) {
        $request->validate([
            'product_name' => 'required',
            'company_id' => 'required',
            'price' => 'required|integer',
            'stock' => 'required|integer',
            'img_path' => 'nullable|image|max:2048',
        ], [
            'product_name.required' => '商品名は必須項目です。',
            'company_id.required' => 'メーカー名は必須項目です。',
            'price.required' => '価格は必須項目です。',
            'price.integer' => '価格は数値で入力してください。',
            'stock.required' => '在庫数は必須項目です。',
            'stock.integer' => '在庫数は数値で入力してください。',
            'img_path.image' => '画像ファイルを選択してください。',
        ]);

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

        return back()->with('success', '商品を登録しました。続けて登録できます。');
    }

    public function show(Product $product) {
        return view('products.show', compact('product'));
    }

    public function destroy(Product $product) {
        $product->delete();
        return redirect()->route('products.index');
    }

    public function edit(Product $product) {
        $companies = Company::all();
        return view('products.edit', compact('product', 'companies'));
    }

    public function update(Request $request, Product $product) {
        $request->validate([
            'product_name' => 'required',
            'price' => 'required|integer',
            'stock' => 'required|integer',
            'company_id' => 'required',
            'img_path' => 'nullable|image|max:2048',
        ], [
            'product_name.required' => '商品名は必須項目です。',
            'price.required' => '価格は必須項目です。',
            'price.integer' => '価格は数値で入力してください。',
            'stock.required' => '在庫数は必須項目です。',
            'stock.integer' => '在庫数は数値で入力してください。',
            'company_id.required' => 'メーカー名は必須項目です。',
            'img_path.image' => '画像ファイルを選択してください。',
        ]);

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

        return redirect()->route('products.edit', $product->id)
            ->with('success', '情報を更新しました。');
    }
}
