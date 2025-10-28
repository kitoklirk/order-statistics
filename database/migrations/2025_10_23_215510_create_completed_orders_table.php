<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('completed_orders', function (Blueprint $table) {
            $table->id();
            $table->integer('provider_id');
            $table->integer('service_id');
            $table->string('total_time', 100);
            $table->string('earnings', 100);
            $table->enum('status', [
                'created', 'payed', 'started', 'finished', 'confirmed', 'closed', 'canceled',
            ])->default('created');

            $table->timestamps();

            $table->index(['provider_id', 'status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('completed_orders');
    }
};
