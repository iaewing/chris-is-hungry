<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('hungry_entries', function (Blueprint $table) {
            $table->string('note')->nullable()->after('time');
            $table->index('time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hungry_entries', function (Blueprint $table) {
            $table->dropIndex(['time']);
            $table->dropColumn('note');
        });
    }
};
