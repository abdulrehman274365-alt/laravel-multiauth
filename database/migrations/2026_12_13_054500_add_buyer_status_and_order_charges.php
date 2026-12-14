<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('buyers', function (Blueprint $table) {
            $table->string('status')->default('active')->after('source');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('subtotal', 12, 2)->default(0)->after('delivery_at');
            $table->decimal('tax_amount', 12, 2)->default(0)->after('subtotal');
            $table->decimal('delivery_charges', 12, 2)->default(0)->after('tax_amount');
        });

        DB::table('orders')->update([
            'subtotal' => DB::raw('total_cost'),
        ]);
    }

    public function down()
    {
        Schema::table('buyers', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'tax_amount', 'delivery_charges']);
        });
    }
};
