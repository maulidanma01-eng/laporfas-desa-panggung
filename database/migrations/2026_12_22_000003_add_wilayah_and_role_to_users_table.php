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
        Schema::table('users', function (Blueprint $table) {
            $table->string('no_hp')->nullable()->after('email');
            $table->enum('role', ['warga', 'rt', 'kadus', 'kades', 'admin'])->default('warga')->after('no_hp');
            $table->foreignId('dusun_id')->nullable()->after('role')->constrained('dusuns')->nullOnDelete();
            $table->foreignId('rt_id')->nullable()->after('dusun_id')->constrained('rts')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rt_id');
            $table->dropConstrainedForeignId('dusun_id');
            $table->dropColumn(['no_hp', 'role']);
        });
    }
};
