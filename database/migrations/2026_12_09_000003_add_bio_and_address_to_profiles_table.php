<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('profiles', 'bio')) {
                $table->text('bio')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'address')) {
                $table->string('address')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (Schema::hasColumn('profiles', 'bio')) {
                $table->dropColumn('bio');
            }
            if (Schema::hasColumn('profiles', 'address')) {
                $table->dropColumn('address');
            }
        });
    }
};