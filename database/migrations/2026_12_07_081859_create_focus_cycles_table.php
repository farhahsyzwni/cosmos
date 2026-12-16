<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('focus_cycles', function (Blueprint $table) {
            $table->increments('cycle_id');

            $table->unsignedInteger('session_id');
            $table->unsignedInteger('user_id');

            $table->integer('focus_duration');
            $table->timestamp('completed_at')->useCurrent();

            $table->foreign('session_id')
                ->references('session_id')
                ->on('sessions')
                ->onDelete('cascade');

            $table->foreign('user_id')
                ->references('user_id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_cycles');
    }
};
