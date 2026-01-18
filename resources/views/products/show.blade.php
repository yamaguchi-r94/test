<x-app-layout>
    <x-slot name="header">商品情報詳細画面</x-slot>

    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow sm:rounded-lg">
            
            <div class="product-detail-container">
                <span class="detail-label">ID</span>
                <span class="detail-content">{{ $product->id }}</span>
            </div>

            <div class="product-detail-container">
                <span class="detail-label">商品画像</span>
                <div class="detail-content">
                    @if ($product->img_path)
                        <img src="{{ asset($product->img_path) }}" alt="商品画像" class="product-image">
                    @else
                        <span>画像なし</span>
                    @endif
                </div>
            </div>

            <div class="product-detail-container">
                <span class="detail-label">商品名</span>
                <span class="detail-content">{{ $product->product_name }}</span>
            </div>

            <div class="product-detail-container">
                <span class="detail-label">メーカー</span>
                <span class="detail-content">{{ $product->company->company_name }}</span>
            </div>

            <div class="product-detail-container">
                <span class="detail-label">価格</span>
                <span class="detail-content">{{ $product->price }}円</span>
            </div>

            <div class="product-detail-container">
                <span class="detail-label">在庫数</span>
                <span class="detail-content">{{ $product->stock }}</span>
            </div>

            <div class="product-detail-container">
                <span class="detail-label">コメント</span>
                <span class="detail-content">{{ $product->comment }}</span>
            </div>

            <div class="mt-6 flex gap-4">
                <a href="{{ route('products.edit', $product->id) }}" class="btn-base btn-orange">
                    編集
                </a>
                <a href="{{ route('products.index') }}" class="btn-base btn-gray">
                    戻る
                </a>
            </div>
            
        </div>
    </div>
</x-app-layout>
