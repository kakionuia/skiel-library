<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('literacy_events', function (Blueprint $table) {
            $table->foreignId('winner_work_id')
                ->nullable()
                ->after('winner_user_id')
                ->constrained('repository_works')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('literacy_events', function (Blueprint $table) {
            $table->dropConstrainedForeignId('winner_work_id');
        });
    }
};
