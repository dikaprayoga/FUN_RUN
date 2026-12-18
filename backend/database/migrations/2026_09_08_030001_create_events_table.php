<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->date('event_date');
            $table->string('start_time')->default('06:00 WIB');
            $table->string('location');
            $table->string('location_map_url')->nullable();
            $table->string('banner_image')->nullable();
            $table->string('route_image')->nullable();
            $table->date('registration_start');
            $table->date('registration_end');
            $table->date('rpc_start_date')->nullable();
            $table->date('rpc_end_date')->nullable();
            $table->string('rpc_location')->nullable();
            $table->text('rpc_rules')->nullable();
            $table->enum('status', ['active', 'closed', 'completed'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
