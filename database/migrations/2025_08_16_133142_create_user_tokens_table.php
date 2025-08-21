<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_tokens', static function (Blueprint $table) {
            $table->id();
            $table->string('token');
            $table->boolean('is_used')->default(false);
            $table->timestamp('created_at');
            $table->timestamp('expires_at');
            $table->string('type')->nullable();
            $table->bigInteger('user_id')->unsigned();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->index('token');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_tokens');
    }
};
