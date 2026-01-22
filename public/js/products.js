$(document).ready(function () {
    let currentDeleteId = null;
    let currentSort = 'id';
    let currentDirection = 'desc';

    $('#search-button').on('click', function (e) {
        e.preventDefault();
        fetchProducts();
    });

    $(document).on('click', '.sortable', function () {
        const sortField = $(this).data('sort');
        
        if (currentSort === sortField) {
            currentDirection = currentDirection === 'asc' ? 'desc' : 'asc';
        } else {
            currentSort = sortField;
            currentDirection = 'asc';
        }
        
        fetchProducts();
    });

    $(document).on('click', '.js-delete-btn', function () {
        currentDeleteId = $(this).data('id');
        $('#delete-modal').removeClass('hidden');
    });

    $('#modal-cancel').on('click', function () {
        $('#delete-modal').addClass('hidden');
        currentDeleteId = null;
    });

    $('#modal-ok').on('click', function () {
        if (!currentDeleteId) return;

        const url = `/products/${currentDeleteId}`;
        const token = $('meta[name="csrf-token"]').attr('content');

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _method: 'DELETE',
                _token: token
            },
            dataType: 'json'
        })
        .done(function (data) {
            $(`tr[data-product-id="${currentDeleteId}"]`).remove();
            $('#delete-modal').addClass('hidden');
        })
        .fail(function () {
            alert('削除に失敗しました。');
            $('#delete-modal').addClass('hidden');
        });
    });

    function fetchProducts() {
        const formData = $('#search-form').serialize() + `&sort=${currentSort}&direction=${currentDirection}`;

        $.ajax({
            url: $('#search-form').attr('action'),
            type: 'GET',
            data: formData,
            dataType: 'json'
        })
        .done(function (data) {
            updateTable(data.products);
        })
        .fail(function () {
            alert('情報の取得に失敗しました。');
        });
    }

    function updateTable(products) {
        let html = '';
        const assetBaseUrl = '/'; 

        $.each(products, function (index, product) {
            const imgHtml = product.img_path 
                ? `<img src="${assetBaseUrl}${product.img_path}" alt="商品画像" class="w-16 h-auto">`
                : '<span class="text-gray-400 text-xs">画像なし</span>';

            const companyName = (product.company && product.company.company_name) 
                ? product.company.company_name 
                : 'なし';

            html += `
                <tr class="hover:bg-gray-50" data-product-id="${product.id}">
                    <td class="border px-4 py-3 align-middle">${product.id}</td>
                    <td class="border px-4 py-3 align-middle">${imgHtml}</td>
                    <td class="border px-4 py-3 align-middle">${product.product_name}</td>
                    <td class="border px-4 py-3 align-middle">${product.price}円</td>
                    <td class="border px-4 py-3 align-middle">${product.stock}</td>
                    <td class="border px-4 py-3 align-middle">${companyName}</td>
                    <td class="border px-4 py-3 align-middle">
                        <div class="flex justify-center items-center gap-3">
                            <a href="/products/${product.id}" class="btn-base btn-orange text-sm">詳細</a>
                            <form action="/products/${product.id}" method="POST" class="m-0 delete-form">
                                <button type="button" data-id="${product.id}" 
                                    class="js-delete-btn bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm">
                                    削除
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>`;
        });
        $('#product-table-body').html(html);
    }
});
