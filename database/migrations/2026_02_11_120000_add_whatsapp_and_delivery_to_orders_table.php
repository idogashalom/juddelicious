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
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'whatsapp_number')) {
                $table->string('whatsapp_number')->nullable()->after('user_id');
            }

            if (!Schema::hasColumn('orders', 'delivery_code')) {
                $table->string('delivery_code')->nullable()->after('payment_status');
            }

            if (!Schema::hasColumn('orders', 'delivery_status')) {
                $table->string('delivery_status')->default('pending')->after('delivery_code');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'whatsapp_number')) {
                $table->dropColumn('whatsapp_number');
            }

            if (Schema::hasColumn('orders', 'delivery_code')) {
                $table->dropColumn('delivery_code');
            }

            if (Schema::hasColumn('orders', 'delivery_status')) {
                $table->dropColumn('delivery_status');
            }
        });
    }
};
