<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['list_id']);

            $table->foreign('list_id')
                ->references('list_id')
                ->on('task_lists')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['list_id']);

            $table->foreign('list_id')
                ->references('list_id')
                ->on('task_lists');
        });
    }
};