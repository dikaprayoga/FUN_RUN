<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->string('ticket_code')->unique();
            $table->string('bib_number')->nullable()->index();
            $table->string('qr_code_hash')->unique();
            $table->string('runner_name');
            $table->string('runner_id_card'); // KTP
            $table->string('runner_email');
            $table->string('runner_phone');
            $table->string('emergency_contact_name');
            $table->string('emergency_contact_phone');
            $table->enum('blood_type', ['A', 'B', 'AB', 'O', 'UNKNOWN'])->default('UNKNOWN');
            $table->enum('jersey_size', ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL'])->default('L');
            $table->boolean('is_race_pack_collected')->default(false);
            $table->timestamp('race_pack_collected_at')->nullable();
            $table->string('race_pack_admin_name')->nullable();
            $table->boolean('is_checked_in')->default(false);
            $table->timestamp('checked_in_at')->nullable();
            $table->string('check_in_admin_name')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
