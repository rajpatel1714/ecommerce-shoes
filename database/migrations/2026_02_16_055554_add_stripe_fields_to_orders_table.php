<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'stripe_session_id')) {
                $table->string('stripe_session_id')->nullable()->index()->after('payment_method');
            }
            if (!Schema::hasColumn('orders', 'stripe_payment_intent_id')) {
                $table->string('stripe_payment_intent_id')->nullable()->index()->after('stripe_session_id');
            }
            if (!Schema::hasColumn('orders', 'cart_items')) {
                $table->json('cart_items')->nullable()->after('zip');
            }
            if (!Schema::hasColumn('orders', 'stripe_response')) {
                $table->json('stripe_response')->nullable()->after('cart_items');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $dropColumns = [];

            foreach ([
                'stripe_session_id',
                'stripe_payment_intent_id',
                'cart_items',
                'stripe_response'
            ] as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    $dropColumns[] = $column;
                }
            }

            if (!empty($dropColumns)) {
                $table->dropColumn($dropColumns);
            }
        });
    }
};
