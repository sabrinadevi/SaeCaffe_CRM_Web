<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registration_verifications', function (Blueprint $table) {
            $table->dropIndex('registration_verifications_phone_index');
        });

        Schema::table('registration_verifications', function (Blueprint $table) {
            $table->renameColumn('phone', 'email');
        });

        Schema::table('registration_verifications', function (Blueprint $table) {
            $table->string('email', 255)->change();
            $table->index('email', 'registration_verifications_email_index');
        });
    }

    public function down(): void
    {
        Schema::table('registration_verifications', function (Blueprint $table) {
            $table->dropIndex('registration_verifications_email_index');
        });

        Schema::table('registration_verifications', function (Blueprint $table) {
            $table->renameColumn('email', 'phone');
        });

        Schema::table('registration_verifications', function (Blueprint $table) {
            $table->string('phone', 25)->change();
            $table->index('phone', 'registration_verifications_phone_index');
        });
    }
};