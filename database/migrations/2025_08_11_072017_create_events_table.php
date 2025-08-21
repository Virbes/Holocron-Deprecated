<?php

use App\Enums\EventRegistrationStatus;
use App\Enums\EventStatus;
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
        Schema::create('event__types', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);

            $table->customColumns();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_type_id')->constrained('event__types')->cascadeOnDelete();

            $table->string('name');
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->string('location')->nullable();
            $table->string('country', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->dateTime('start_date');
            $table->dateTime('end_date')->nullable();
            $table->integer('max_participants')->nullable();
            $table->json('extra_data')->nullable();
            $table->enum('status', EventStatus::all())->default(EventStatus::ACTIVE);

            $table->customColumns();
        });

        Schema::create('event__categories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            
            $table->string('name');
            $table->string('description')->nullable();
            $table->decimal('distance', 8, 2)->nullable();
            $table->json('extra_data')->nullable();
            $table->boolean('is_active')->default(true);

            $table->customColumns();
        });

        Schema::create('event__participants', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('event__categories')->cascadeOnDelete();

            $table->dateTime('registration_date')->default(now());
            $table->enum('registration_status', EventRegistrationStatus::all())->default(EventRegistrationStatus::PENDING);
            $table->boolean('payment_required')->default(false);
            $table->json('extra_data')->nullable();
            $table->unique(['user_id', 'event_id']);

            $table->customColumns();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
        Schema::dropIfExists('event__types');
        Schema::dropIfExists('event__categories');
        Schema::dropIfExists('event__participants');
    }
};
