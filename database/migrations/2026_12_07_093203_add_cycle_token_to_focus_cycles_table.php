<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('focus_cycles', function (Blueprint $table) {
            $table->uuid('cycle_token')->unique();
        });
    }

    public function down(): void
    {
        Schema::table('focus_cycles', function (Blueprint $table) {
            $table->dropUnique(['cycle_token']);
            $table->dropColumn('cycle_token');
        });
    }
};
