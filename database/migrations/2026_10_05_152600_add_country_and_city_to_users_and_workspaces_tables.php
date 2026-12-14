<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('country')->nullable()->after('phone');
            $table->string('city')->nullable()->after('country');
        });

        Schema::table('workspaces', function (Blueprint $table) {
            $table->string('country')->nullable()->after('phone');
            $table->string('city')->nullable()->after('country');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['country', 'city']);
        });

        Schema::table('workspaces', function (Blueprint $table) {
            $table->dropColumn(['country', 'city']);
        });
    }
};
