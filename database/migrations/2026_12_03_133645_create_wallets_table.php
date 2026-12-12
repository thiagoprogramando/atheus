<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
   
    public function up(): void {
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->decimal('opening_balance', 14, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('entries', function (Blueprint $table) {
            $table->foreignId('wallet_id')->nullable()->after('budget_item_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void {
        Schema::table('entries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('wallet_id');
        });

        Schema::dropIfExists('wallets');
    }
};
