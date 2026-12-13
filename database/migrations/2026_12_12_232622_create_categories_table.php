<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 60);                 
            $table->string('subtitle', 120)->nullable();
            $table->char('color', 7)->default('#144C44');
            $table->timestamps();
            $table->unique(['user_id', 'name']);
        });


        Schema::table('entries', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('wallet_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void {
        Schema::table('entries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
        });

        Schema::dropIfExists('categories');
    }
};
