<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_requests', function (Blueprint $table) {

            $table->id();

            $table->foreignId('order_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('material_name');

            $table->decimal('quantity', 10, 2);

            $table->string('unit');

            $table->date('required_date');

            $table->string('request_status')
                ->default('Requested');

            $table->dateTime('requested_at');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_requests');
    }
};