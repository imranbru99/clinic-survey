<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0320_party', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->string('chart_no');
            $table->unsignedInteger('visit_count')->default(0);
            $table->date('next_visit')->nullable();
            $table->decimal('open_balance', 12, 2)->default(0);
            $table->date('due_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0320_party');
    }
};
