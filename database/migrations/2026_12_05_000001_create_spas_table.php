<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('business_name');
            $table->string('business_type');
            $table->string('owner_name');
            $table->string('business_contact_number', 32);
            $table->string('business_email');
            $table->string('region');
            $table->string('province');
            $table->string('city');
            $table->text('address');
            $table->string('google_maps_location', 2048)->nullable();
            $table->text('description');
            $table->unsignedSmallInteger('treatment_rooms');
            $table->string('operating_hours');
            $table->string('business_logo_path')->nullable();
            $table->json('business_photo_paths')->nullable();
            $table->string('dti_sec_registration_path');
            $table->string('business_permit_path');
            $table->string('owner_valid_id_path');
            $table->string('bir_registration_path')->nullable();
            $table->json('additional_permit_paths')->nullable();
            $table->string('verification_status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spas');
    }
};
