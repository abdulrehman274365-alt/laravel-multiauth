<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('workspace_id');
            $table->unsignedBigInteger('user_id');
            $table->string('company_name');
            $table->string('contact_email');
            $table->string('contact_no', 30);
            $table->string('contact_person_name');
            $table->string('contact_person_number', 30);
            $table->string('contact_person_email');
            $table->string('contact_source');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['workspace_id', 'company_name']);
        });

        Schema::table('items', function (Blueprint $table) {
            $table->unsignedBigInteger('vendor_id')->nullable()->after('item_category_id');
            $table->index(['workspace_id', 'vendor_id']);
        });
    }

    public function down()
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropIndex(['workspace_id', 'vendor_id']);
            $table->dropColumn('vendor_id');
        });
        Schema::dropIfExists('vendors');
    }
};
