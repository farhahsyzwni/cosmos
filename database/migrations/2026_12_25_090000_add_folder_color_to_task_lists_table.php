<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Existing task lists become indigo
    public function up(): void
    {
        Schema::table('task_lists', function (Blueprint $table) {
            $table->string('folder_color', 20)->default('indigo')->after('list_title');
        });
    }

    public function down(): void
    {
        Schema::table('task_lists', function (Blueprint $table) {
            $table->dropColumn('folder_color');
        });
    }
};
