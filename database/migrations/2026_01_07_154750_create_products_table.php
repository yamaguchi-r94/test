<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // id: オートインクリメント
            $table->integer('company_id'); // メーカーID
            $table->string('product_name'); // 商品名
            $table->integer('price'); // 価格
            $table->integer('stock'); // 在庫
            $table->text('comment')->nullable(); // コメント（空OK）
            $table->string('img_path')->nullable(); // 画像パス（空OK）
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
