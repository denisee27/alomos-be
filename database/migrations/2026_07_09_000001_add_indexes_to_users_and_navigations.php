<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->index('email');
            $table->index('nik');
            $table->index('status');
        });

        Schema::table('navigations', function (Blueprint $table) {
            $table->index(['status', 'parent_id']);
            $table->index('link');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['email']);
            $table->dropIndex(['nik']);
            $table->dropIndex(['status']);
        });

        Schema::table('navigations', function (Blueprint $table) {
            $table->dropIndex(['status', 'parent_id']);
            $table->dropIndex(['link']);
        });
    }
};
