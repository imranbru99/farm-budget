<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0511_record', function (Blueprint $table) {
            $table->id();
            $table->string('budget_name');
            $table->string('period_label');
            $table->decimal('actual_amt', 12, 2)->default(0);
            $table->date('opened_on')->nullable();
            $table->string('channel_name');
            $table->string('location_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0511_record');
    }
};
