<?php

use App\Enums\EventRegistrationStatus;
use App\Enums\EventStatus;
use App\Enums\EventModality;
use App\Enums\EventCompletionStatus;
use App\Enums\EventCategory;
use App\Enums\EventBranch;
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
            $table->string('event_id')->nullable()->unique(); // ID generado automáticamente
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->text('detailed_description')->nullable(); // Descripción detallada
            $table->text('prize_description')->nullable(); // Descripción de premiación
            $table->string('location')->nullable();
            $table->string('place')->nullable(); // Lugar específico
            $table->string('country', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->enum('modality', EventModality::all())->nullable(); // Física o Virtual
            $table->dateTime('start_date');
            $table->dateTime('end_date')->nullable();
            $table->time('start_time')->nullable(); // Hora de inicio
            $table->decimal('price', 10, 2)->nullable(); // Precio
            $table->string('race_type')->nullable(); // Tipo de carrera
            $table->integer('max_participants')->nullable();
            $table->json('extra_data')->nullable();
            $table->enum('status', EventStatus::all())->default(EventStatus::ACTIVE);
            $table->enum('completion_status', EventCompletionStatus::all())->default(EventCompletionStatus::DRAFT); // Status de completitud
            $table->json('completion_checks')->nullable(); // Checks de qué tabs están completos

            $table->customColumns();
        });

        Schema::create('event__categories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            
            $table->string('name');
            $table->enum('category', EventCategory::all())->nullable(); // Categoría predefinida
            $table->enum('branch', EventBranch::all())->nullable(); // Rama (Varonil/Femenil/Mixto)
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

        Schema::create('event_sponsors', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            
            $table->string('name');
            $table->string('logo_path');
            $table->string('website_url')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->customColumns();
        });

        Schema::create('event_routes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();

            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('distance', 8, 2)->nullable();
            $table->json('gps_coordinates')->nullable();

            $table->customColumns();
        });

        Schema::create('event_prizes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('event__categories')->cascadeOnDelete();
            $table->string('position');
            $table->string('prize_description');
            $table->decimal('monetary_value', 10, 2)->nullable();
            $table->integer('sort_order')->default(0);

            $table->customColumns();
        });

        Schema::create('event_files', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->enum('file_type', [
                'logo', 
                'convocatoria', 
                'event_image', 
                'shirt_design', 
                'medal_design', 
                'promotional_design'
            ]);
            $table->string('file_path');
            $table->string('original_name');
            $table->string('file_size')->nullable();
            $table->string('mime_type')->nullable();
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->customColumns();
        });

        Schema::create('event_results', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('participant_id')->constrained('event__participants')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('event__categories')->cascadeOnDelete();
            
            $table->time('finish_time')->nullable(); // Tiempo de llegada
            $table->time('net_time')->nullable(); // Tiempo neto (sin incluir tiempo de salida)
            $table->time('gun_time')->nullable(); // Tiempo desde el disparo de salida
            $table->integer('position')->nullable(); // Posición en la categoría
            $table->integer('overall_position')->nullable(); // Posición general
            $table->decimal('pace_per_km', 5, 2)->nullable(); // Ritmo por kilómetro
            $table->boolean('did_not_finish')->default(false); // DNF
            $table->boolean('disqualified')->default(false); // Descalificado
            $table->text('notes')->nullable(); // Notas adicionales
            $table->json('split_times')->nullable(); // Tiempos parciales
            $table->boolean('is_final')->default(false); // Resultado final o provisional
            $table->dateTime('recorded_at')->default(now()); // Cuándo se registró el resultado

            $table->customColumns();
            
            // Índices para optimizar consultas
            $table->index(['event_id', 'category_id', 'position']);
            $table->index(['event_id', 'overall_position']);
            $table->unique(['participant_id', 'event_id']); // Un participante solo puede tener un resultado por evento
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_results');
        Schema::dropIfExists('event_files');
        Schema::dropIfExists('event_prizes');
        Schema::dropIfExists('event_routes');
        Schema::dropIfExists('event_sponsors');
        Schema::dropIfExists('event__participants');
        Schema::dropIfExists('event__categories');
        Schema::dropIfExists('events');
        Schema::dropIfExists('event__types');
    }
};
