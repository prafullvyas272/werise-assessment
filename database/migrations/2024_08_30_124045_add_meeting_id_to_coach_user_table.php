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
        Schema::table('coach_user', function (Blueprint $table) {
            $table->bigInteger('zoom_meeting_id')->nullable();
            $table->text('zoom_meeting_url')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('coach_user', function (Blueprint $table) {
            $table->dropColumn('zoom_meeting_id');
            $table->dropColumn('zoom_meeting_url');
        });
    }
};
