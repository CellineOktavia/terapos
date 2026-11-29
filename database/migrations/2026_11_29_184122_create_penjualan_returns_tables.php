<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('penjualan_returns')) {
            Schema::create('penjualan_returns', function (Blueprint $table) {
                $table->id();
                $table->foreignId('penjualan_id')->constrained('penjualans')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('nomor_retur')->nullable();
                $table->date('tanggal')->nullable();
                $table->decimal('refund_amount', 15, 2)->default(0);
                $table->text('alasan')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('detail_penjualan_returns')) {
            Schema::create('detail_penjualan_returns', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('penjualan_return_id');
                $table->unsignedBigInteger('detail_penjualan_id');
                $table->unsignedBigInteger('product_id')->nullable();
                $table->integer('qty')->default(0);
                $table->decimal('harga', 15, 2)->default(0);
                $table->decimal('subtotal', 15, 2)->default(0);
                $table->timestamps();

                $table->foreign('penjualan_return_id', 'fk_dpr_return_id')
                    ->references('id')->on('penjualan_returns')->cascadeOnDelete();
                $table->foreign('detail_penjualan_id', 'fk_dpr_detail_id')
                    ->references('id')->on('detail_penjualans')->cascadeOnDelete();
                $table->foreign('product_id', 'fk_dpr_product_id')
                    ->references('id')->on('products')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penjualan_returns');
        Schema::dropIfExists('penjualan_returns');
    }
};