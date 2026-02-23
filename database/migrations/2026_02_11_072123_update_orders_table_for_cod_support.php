<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            // ADD (if not already proper)
            $table->string('payment_method')->default('cod')->change();
            $table->string('order_status')->default('pending')->change();

            // REMOVE Stripe specific columns
            $table->dropColumn([
                'stripe_session_id',
                'stripe_payment_intent_id',
                'stripe_response',
                'payer_email',
                'payer_id',
                'cart_items',
                'payment_status'
            ]);
        });
    }

    public function down(): void
    {
        //
    }
};
