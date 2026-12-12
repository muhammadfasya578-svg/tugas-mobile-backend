<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $t) {
            $t->foreignId('suplaer_id')->nullable()->constrained('suplaers');
        });
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $t) {
            $t->dropConstrainedForeignId('suplaer_id');
        });
    }
};
