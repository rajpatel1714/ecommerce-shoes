<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('admin_calendar_notes', function (Blueprint $table) {
            $table->dateTime('notified_at')->nullable()->after('is_done');
        });
    }

    public function down(): void
    {
        Schema::table('admin_calendar_notes', function (Blueprint $table) {
            $table->dropColumn('notified_at');
        });
    }
};

