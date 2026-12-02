<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 160)->nullable();
            $table->string('type', 30)->default('masukan'); // 'sapa' | 'masukan'
            $table->text('message');
            $table->string('status', 20)->default('pending'); // 'pending' | 'approved' | 'rejected'
            $table->foreignId('reviewed_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'type', 'created_at'], 'feedbacks_status_type_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
    }
};
