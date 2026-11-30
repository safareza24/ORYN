<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void{
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedSmallInteger('weekly_capacity')->nullable()->after('password');
            $table->time('active_start')->nullable()->after('weekly_capacity');
            $table->time('active_end')->nullable()->after('active_start');
            $table->json('days_off')->nullable()->after('active_end');
        });
    }

    public function down(): void{
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['weekly_capacity', 'active_start', 'active_end', 'days_off']);
        });
    }
};
