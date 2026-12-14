<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE users_roles MODIFY role ENUM('owner', 'accountant', 'inventory_manager', 'hr') NOT NULL");

        Schema::table('announcements', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('workspace_id');
        });
    }

    public function down()
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->dropColumn('user_id');
        });

        DB::statement("ALTER TABLE users_roles MODIFY role ENUM('owner', 'accountant', 'inventory_manager') NOT NULL");
    }
};
