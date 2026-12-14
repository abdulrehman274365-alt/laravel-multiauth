<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('item_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('workspace_id');
            $table->unsignedBigInteger('user_id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['workspace_id', 'name']);
        });

        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('workspace_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('item_category_id');
            $table->string('name');
            $table->string('sku')->nullable();
            $table->string('barcode')->nullable();
            $table->text('description')->nullable();
            $table->string('unit')->default('pcs');
            $table->decimal('cost_price', 12, 2)->default(0);
            $table->decimal('retail_price', 12, 2)->default(0);
            $table->decimal('wholesale_price', 12, 2)->default(0);
            $table->string('discount_type')->default('none');
            $table->decimal('discount_value', 12, 2)->default(0);
            $table->string('wholesale_discount_type')->default('none');
            $table->decimal('wholesale_discount_value', 12, 2)->default(0);
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->boolean('tax_inclusive')->default(false);
            $table->decimal('stock_qty', 12, 3)->default(0);
            $table->decimal('low_stock', 12, 3)->default(0);
            $table->boolean('track_stock')->default(true);
            $table->string('status')->default('active');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['workspace_id', 'item_category_id']);
            $table->index(['workspace_id', 'sku']);
            $table->index(['workspace_id', 'barcode']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('items');
        Schema::dropIfExists('item_categories');
    }
};
