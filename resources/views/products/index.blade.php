<x-app-layout>
    <x-slot name="header">
        <span class="font-normal">商品一覧画面</span>
    </x-slot>

    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <script src="{{ asset('js/products.js') }}" defer></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                {{-- 検索フォームエリア --}}
                <div class="mb-8">
                    <form id="search-form" action="{{ route('products.index') }}" method="GET" class="search-form">
                        <input type="text" name="keyword" value="{{ request('keyword') }}" 
                            placeholder="検索キーワード" class="input-field">

                        <select name="company_id" class="input-field">
                            <option value="">メーカー名を選択</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company->id }}" 
                                    {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                    {{ $company->company_name }}
                                </option>
                            @endforeach
                        </select>

                        {{-- 価格範囲検索 --}}
                        <div class="flex gap-2 items-center inline-flex">
                            <input type="number" name="min_price" placeholder="価格下限" class="input-field w-24">
                            <span>〜</span>
                            <input type="number" name="max_price" placeholder="価格上限" class="input-field w-24">
                        </div>

                        {{-- 在庫数範囲検索 --}}
                        <div class="flex gap-2 items-center inline-flex">
                            <input type="number" name="min_stock" placeholder="在庫下限" class="input-field w-24">
                            <span>〜</span>
                            <input type="number" name="max_stock" placeholder="在庫上限" class="input-field w-24">
                        </div>

                        <button type="submit" id="search-button" class="btn-base btn-orange px-6 search-button">
                            検索
                        </button>
                    </form>
                </div>

                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th class="border px-4 py-3 text-left sortable" data-sort="id">ID</th>
                            <th class="border px-4 py-3 text-left">商品画像</th>
                            <th class="border px-4 py-3 text-left sortable" data-sort="product_name">商品名</th>
                            <th class="border px-4 py-3 text-left sortable" data-sort="price">価格</th>
                            <th class="border px-4 py-3 text-left sortable" data-sort="stock">在庫数</th>
                            <th class="border px-4 py-3 text-left sortable" data-sort="company_id">メーカー名</th>
                            <th class="border px-4 py-3 text-center">
                                <a href="{{ route('products.create') }}" 
                                    class="btn-base btn-orange text-sm">
                                    新規登録
                                </a>
                            </th>
                        </tr>
                    </thead>
                    <tbody id="product-table-body">
                        @foreach ($products as $product)
                            <tr class="hover:bg-gray-50" data-product-id="{{ $product->id }}">
                                <td class="border px-4 py-3 align-middle">
                                    {{ $product->id }}
                                </td>
                                <td class="border px-4 py-3 align-middle">
                                    @if ($product->img_path)
                                        <img src="{{ asset($product->img_path) }}" alt="商品画像" class="w-16 h-auto">
                                    @else
                                        <span class="text-gray-400 text-xs">画像なし</span>
                                    @endif
                                </td>
                                <td class="border px-4 py-3 align-middle">
                                    {{ $product->product_name }}
                                </td>
                                <td class="border px-4 py-3 align-middle">
                                    {{ $product->price }}円
                                </td>
                                <td class="border px-4 py-3 align-middle">
                                    {{ $product->stock }}
                                </td>
                                <td class="border px-4 py-3 align-middle">
                                    {{ $product->company->company_name ?? 'なし' }}
                                </td>
                                <td class="border px-4 py-3 align-middle">
                                    <div class="flex justify-center items-center gap-3">
                                        <a href="{{ route('products.show', $product->id) }}" 
                                            class="btn-base btn-orange text-sm">
                                            詳細
                                        </a>

                                        <form action="{{ route('products.destroy', $product->id) }}" 
                                            method="POST" class="m-0 delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" data-id="{{ $product->id }}" 
                                                class="js-delete-btn bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm">
                                                削除
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="delete-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded shadow-lg">
            <p class="mb-4">本当に削除しますか？</p>
            <div class="flex justify-end gap-4">
                <button id="modal-cancel" class="btn-base btn-gray">キャンセル</button>
                <button id="modal-ok" class="bg-red-500 text-white px-4 py-2 rounded font-bold">削除</button>
            </div>
        </div>
    </div>
</x-app-layout>
