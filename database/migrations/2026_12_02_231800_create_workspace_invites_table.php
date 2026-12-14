<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Invites an owner sends when asking someone who already works in another
     * workspace to join this one.
     *
     * is_accepted stays null until the person responds:
     * true means accepted, false means ignored.
     */
    public function up()
    {
        Schema::create('workspace_invites', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('workspace_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('invited_by');
            $table->enum('role', ['owner', 'hr', 'accountant', 'inventory_manager']);
            $table->boolean('is_accepted')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'is_accepted']);
            $table->index(['workspace_id', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('workspace_invites');
    }
};
