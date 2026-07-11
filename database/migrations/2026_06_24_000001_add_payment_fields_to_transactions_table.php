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
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'paid')) {
                $table->decimal('paid', 15, 2)->default(0)->after('total_price');
            }

            if (!Schema::hasColumn('transactions', 'change')) {
                $table->decimal('change', 15, 2)->default(0)->after('paid');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'change')) {
                $table->dropColumn('change');
            }

            if (Schema::hasColumn('transactions', 'paid')) {
                $table->dropColumn('paid');
            }
        });
    }
};
