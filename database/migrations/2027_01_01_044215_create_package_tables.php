<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('category');
            $t->string('destination');
            $t->text('summary');
            $t->longText('description')->nullable();
            $t->unsignedSmallInteger('duration_days');
            $t->string('difficulty')->nullable();
            $t->unsignedInteger('max_altitude')->nullable();
            $t->unsignedSmallInteger('min_people')->default(1);
            $t->unsignedSmallInteger('max_people')->default(12);
            $t->decimal('price', 10, 2);
            $t->string('currency', 3)->default('USD');
            $t->string('cover_image')->nullable();
            foreach (['gallery', 'highlights', 'inclusions', 'exclusions', 'faqs'] as $col) {
                $t->json($col)->nullable();
            }
            $t->text('cancellation_policy')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->string('status')->default('draft');
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('package_itineraries', function (Blueprint $t) {
            $t->id();
            $t->foreignId('package_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->text('description')->nullable();
            $t->string('accommodation')->nullable();
            $t->string('meals')->nullable();
            $t->unsignedSmallInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('package_departures', function (Blueprint $t) {
            $t->id();
            $t->foreignId('package_id')->constrained()->cascadeOnDelete();
            $t->date('start_date');
            $t->date('end_date');
            $t->unsignedSmallInteger('seats');
            $t->decimal('price_override', 10, 2)->nullable();
            $t->string('status')->default('open');
            $t->timestamps();
        });

        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->string('reference')->unique();
            $t->foreignId('package_id')->constrained();
            $t->foreignId('departure_id')->nullable()->constrained('package_departures')->nullOnDelete();
            $t->date('departure_date');
            $t->string('name');
            $t->string('email');
            $t->string('phone');
            $t->string('country');
            $t->unsignedSmallInteger('travellers');
            $t->text('special_requests')->nullable();
            $t->decimal('total_price', 10, 2);
            $t->string('currency', 3);
            $t->string('status')->default('pending');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['bookings', 'package_departures', 'package_itineraries', 'packages'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
