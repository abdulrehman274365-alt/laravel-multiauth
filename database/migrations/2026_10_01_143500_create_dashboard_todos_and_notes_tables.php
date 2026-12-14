<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('dashboard_todos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('workspace_id');
            $table->string('title');
            $table->boolean('is_done')->default(false);
            $table->timestamps();
        });

        Schema::create('dashboard_notes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('workspace_id');
            $table->text('body');
            $table->string('color', 20)->default('yellow');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('dashboard_notes');
        Schema::dropIfExists('dashboard_todos');
    }
};
