<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize() {
        return true;
    }

    public function rules(): array {
        return [
            'product_name' => 'required',
            'company_id' => 'required',
            'price' => 'required|integer',
            'stock' => 'required|integer',
            'img_path' => 'nullable|image|max:2048',
        ];
    }

    public function messages(): array {
        return [
            'product_name.required' => '商品名は必須項目です。',
            'company_id.required' => 'メーカー名は必須項目です。',
            'price.required' => '価格は必須項目です。',
            'price.integer' => '価格は数値で入力してください。',
            'stock.required' => '在庫数は必須項目です。',
            'stock.integer' => '在庫数は数値で入力してください。',
            'img_path.image' => '画像ファイルを選択してください。',
        ];
    }
}
