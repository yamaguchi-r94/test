<x-app-layout>
    <x-slot name="header">商品情報編集画面</x-slot>

    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        {{-- 成功メッセージ --}}
        @if (session('success'))
            <div class="auth-success-message auth-card-container">
                {{ session('success') }}
            </div>
        @endif

        {{-- システムエラー（try-catch用） --}}
        @if (session('error'))
            <div class="auth-error-list auth-card-container">
                {{ session('error') }}
            </div>
        @endif

        {{-- バリデーションエラーメッセージ --}}
        @if ($errors->any())
            <div class="auth-error-list auth-card-container">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update', $product->id) }}" 
            method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="product-detail-container">
                <span class="detail-label">ID</span>
                <span class="detail-content">{{ $product->id }}</span>
            </div>

            <div class="product-detail-container">
                <label class="detail-label" for="product_name">
                    商品名<span class="required-mark">*</span>
                </label>
                <input type="text" name="product_name" id="product_name" 
                    value="{{ old('product_name', $product->product_name) }}" 
                    class="input-field">
            </div>

            <div class="product-detail-container">
                <label class="detail-label" for="company_id">
                    メーカー名<span class="required-mark">*</span>
                </label>
                <select name="company_id" id="company_id" class="input-field">
                    @foreach ($companies as $company)
                        <option value="{{ $company->id }}" 
                            {{ old('company_id', $product->company_id) == $company->id ? 'selected' : '' }}>
                            {{ $company->company_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="product-detail-container">
                <label class="detail-label" for="price">
                    価格<span class="required-mark">*</span>
                </label>
                <input type="number" name="price" id="price" 
                    value="{{ old('price', $product->price) }}" class="input-field">
            </div>

            <div class="product-detail-container">
                <label class="detail-label" for="stock">
                    在庫数<span class="required-mark">*</span>
                </label>
                <input type="number" name="stock" id="stock" 
                    value="{{ old('stock', $product->stock) }}" class="input-field">
            </div>

            <div class="product-detail-container">
                <label class="detail-label" for="comment">コメント</label>
                <textarea name="comment" id="comment" 
                    class="input-field">{{ old('comment', $product->comment) }}</textarea>
            </div>

            <div class="product-detail-container">
                <label class="detail-label" for="img_path">商品画像</label>
                <input type="file" name="img_path" id="img_path" class="input-field">
            </div>

            <div class="mt-6 flex items-center gap-4">
                <button type="submit" class="btn-base btn-orange">
                    更新
                </button>
                <a href="{{ route('products.index') }}" class="btn-base btn-gray">
                    戻る
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
