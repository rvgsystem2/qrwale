<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['businesses', 'business_requests'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->string('whatsapp_group_url', 2048)->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['businesses', 'business_requests'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn('whatsapp_group_url');
            });
        }
    }
};
