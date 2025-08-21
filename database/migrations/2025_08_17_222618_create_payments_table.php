<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Enums\PaymentStatus;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments__methods', function (Blueprint $table) {
            $table->id();

            $table->string('name')->unique();
            $table->string('code')->unique();

            $table->customColumns();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('participant_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('payment_method_id')->constrained('payments__methods')->cascadeOnDelete();

            $table->decimal('amount', 10, 2);
            $table->string('currency')->default('MXN');
            $table->enum('status', PaymentStatus::all())->default(PaymentStatus::PENDING);
            $table->string('transaction_reference');
            $table->dateTime('payment_date');

            $table->customColumns();
        });

        Schema::create('payments__invoices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('payment_id')->constrained('payments')->cascadeOnDelete();
            $table->string('invoice_number')->unique();
            $table->dateTime('issued_date')->useCurrent();
            $table->json('fiscal_data');

            $table->customColumns();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments__methods');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('payments__invoices');
    }
};
