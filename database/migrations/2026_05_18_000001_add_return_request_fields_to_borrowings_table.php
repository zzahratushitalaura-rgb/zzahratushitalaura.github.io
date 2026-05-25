<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->enum('return_status', ['none', 'menunggu', 'disetujui', 'ditolak'])
                ->default('none')
                ->after('status');
            $table->timestamp('return_requested_at')->nullable()->after('return_status');
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropColumn(['return_status', 'return_requested_at']);
        });
    }
};
