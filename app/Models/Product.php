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
    public function searchProducts($keyword, $company_id) {
        $query = Product::query();

        if ($keyword) {
            $query->where('product_name', 'LIKE', '%' . $keyword . '%');
        }

        if ($company_id) {
            $query->where('company_id', $company_id);
        }

        return $query->get();
    }

    public function company() {
        return $this->belongsTo(Company::class);
    }
}
