<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'company_id',
        'product_name',
        'price',
        'stock',
        'comment',
        'img_path',
    ];

    /**
     * 商品一覧を検索条件付きで取得
     */
    public function searchProducts($params) {
        $query = Product::query();

        if (!empty($params['keyword'])) {
            $query->where('product_name', 'LIKE', '%' . $params['keyword'] . '%');
        }

        if (!empty($params['company_id'])) {
            $query->where('company_id', $params['company_id']);
        }

        if (!empty($params['min_price'])) {
            $query->where('price', '>=', $params['min_price']);
        }

        if (!empty($params['max_price'])) {
            $query->where('price', '<=', $params['max_price']);
        }

        if (!empty($params['min_stock'])) {
            $query->where('stock', '>=', $params['min_stock']);
        }

        if (!empty($params['max_stock'])) {
            $query->where('stock', '<=', $params['max_stock']);
        }

        $sort = $params['sort'] ?? 'id';
        $direction = $params['direction'] ?? 'desc';

        return $query->orderBy($sort, $direction)->get();
    }

    public function company() {
        return $this->belongsTo(Company::class);
    }
}
