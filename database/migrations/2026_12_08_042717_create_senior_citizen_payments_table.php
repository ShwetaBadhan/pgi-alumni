<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('senior_citizen_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('senior_citizen_alumni_id')
                  ->constrained('senior_citizen_alumni')
                  ->onDelete('cascade');

            // Payment status
            $table->string('status')->nullable(); // Success / Failed / Pending

            // Payment mode
            $table->string('mode_of_payment')->nullable(); // Unified Payments / Credit Card / Net Banking / Old User / Backend / manual

            // Transaction details
            $table->date('transaction_date')->nullable();
            $table->string('order_id', 100)->nullable();
            $table->string('tracking_id', 150)->nullable(); // CCAvenue Ref
            $table->string('bank_ref_no', 150)->nullable();

            // Currency
            $table->string('currency', 10)->default('INR');

            // Amounts (nullable — jo jo pay kiya)
            $table->decimal('membership_fee', 10, 2)->default(0);
            $table->decimal('summit_fee', 10, 2)->default(0);
            $table->decimal('donation_paid', 10, 2)->default(0);
            $table->decimal('accommodation_paid', 10, 2)->default(0);

            // Accompanying persons details (raw text as in CSV)
            $table->text('accompanying_person_details')->nullable();

            // Comment (if any)
            $table->text('comment')->nullable();

            $table->timestamps();

            // Indexes for fast lookup
            $table->index('status');
            $table->index('order_id');
            $table->index('transaction_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('senior_citizen_payments');
    }
};