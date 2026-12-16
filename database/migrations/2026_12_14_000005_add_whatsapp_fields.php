<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('no_wa', 20)->nullable()->after('email');      // format 62xxxxxxxxxx
            $table->boolean('wa_aktif')->default(false)->after('no_wa');
        });

        Schema::table('reminders', function (Blueprint $table) {
            $table->timestamp('wa_terkirim_pada')->nullable()->after('sudah_dikirim');
        });
    }

    public function down(): void
    {
        Schema::table('reminders', function (Blueprint $table) {
            $table->dropColumn('wa_terkirim_pada');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['no_wa', 'wa_aktif']);
        });
    }
};
