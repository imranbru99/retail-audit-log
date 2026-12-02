<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0065_diary', function (Blueprint $table) {
            $table->id();
            $table->string('entry_title');
            $table->string('owner_name');
            $table->string('location_name');
            $table->date('follow_up_on')->nullable();
            $table->string('witness_name');
            $table->boolean('public_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0065_diary');
    }
};
