<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('buyers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('workspace_id');
            $table->unsignedBigInteger('user_id');
            $table->string('company');
            $table->string('email');
            $table->string('number', 30);
            $table->string('contact_person_name');
            $table->string('contact_person_email');
            $table->string('source');
            $table->decimal('pending_amount', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->decimal('available_amount', 12, 2)->default(0);
            $table->timestamps();
            $table->index(['workspace_id', 'company']);
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('workspace_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('buyer_id');
            $table->unsignedBigInteger('ticket_id')->nullable();
            $table->string('ticket_number')->nullable();
            $table->string('company');
            $table->string('email');
            $table->string('number', 30);
            $table->string('contact_person_name');
            $table->string('contact_person_email');
            $table->string('source');
            $table->dateTime('departure_at');
            $table->dateTime('delivery_at');
            $table->decimal('total_cost', 12, 2);
            $table->decimal('amount_received', 12, 2)->default(0);
            $table->decimal('available_applied', 12, 2)->default(0);
            $table->decimal('amount_pending', 12, 2)->default(0);
            $table->string('paid_status');
            $table->string('workspace_name');
            $table->string('workspace_number')->nullable();
            $table->string('workspace_email')->nullable();
            $table->string('person_name');
            $table->string('person_email');
            $table->string('person_number')->nullable();
            $table->string('person_role')->nullable();
            $table->timestamps();
            $table->index(['workspace_id', 'buyer_id']);
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('item_id');
            $table->string('name');
            $table->string('sku')->nullable();
            $table->string('unit');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('quantity', 12, 3);
            $table->decimal('line_total', 12, 2);
            $table->timestamps();
            $table->index('order_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('buyers');
    }
};
