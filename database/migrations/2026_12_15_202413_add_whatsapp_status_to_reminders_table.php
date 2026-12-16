<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reminders', function (Blueprint $table) {
            $table->string('wa_status', 20)->default('menunggu')->after('wa_terkirim_pada');
            $table->text('wa_pesan_error')->nullable()->after('wa_status');
        });
    }

    public function down(): void
    {
        Schema::table('reminders', function (Blueprint $table) {
            $table->dropColumn(['wa_status', 'wa_pesan_error']);
        });
    }
};
