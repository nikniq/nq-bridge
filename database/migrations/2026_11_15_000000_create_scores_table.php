<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('contract', 8);
            $table->string('declarer', 8);
            $table->smallInteger('result');
            $table->integer('points');
            $table->date('played_at');
            $table->string('notes', 500)->nullable();
            $table->timestamps();
            $table->index(['user_id', 'played_at']);
        });
    }

    public function down(): void { Schema::dropIfExists('scores'); }
};
