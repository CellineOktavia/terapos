<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('penjualans', 'status')) {
            Schema::table('penjualans', function (Blueprint $table) {
                $table->string('status')->default('completed')->after('total');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('penjualans', 'status')) {
            Schema::table('penjualans', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};