<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {

            // Remove the existing foreign key
            $table->dropForeign('tasks_list_id_foreign');

            // Recreate it with cascading deletion
            $table->foreign('list_id', 'tasks_list_id_foreign')
                ->references('list_id')
                ->on('task_lists')
                ->cascadeOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {

            $table->dropForeign('tasks_list_id_foreign');

            $table->foreign('list_id', 'tasks_list_id_foreign')
                ->references('list_id')
                ->on('task_lists')
                ->restrictOnDelete();

        });
    }
};
