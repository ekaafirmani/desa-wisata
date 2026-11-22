<?php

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
        Schema::rename('tiket_masuk', 'parkir');
    }

    public function down(): void
    {
        Schema::rename('parkir', 'tiket_masuk');
    }
};
