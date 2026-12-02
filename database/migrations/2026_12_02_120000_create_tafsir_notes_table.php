<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tafsir_notes', function (Blueprint $table) {
            $table->id();
            $table->string('ayah_ref');
            $table->string('mufassir');
            $table->date('read_on')->nullable();
            $table->string('teach_point');
            $table->string('volume');
            $table->boolean('will_teach')->default(false);
            $table->text('excerpt')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tafsir_notes');
    }
};
