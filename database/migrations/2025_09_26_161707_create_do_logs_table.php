<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('do_logs', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('delivery_order_id')->index('do_idx');
            $table->bigInteger('user_id')->index('user_idx');
            $table->string('action')->comment('created, edited, scanned, upload, etc');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('do_logs');
    }
};
