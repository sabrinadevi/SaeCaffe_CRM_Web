
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menghapus kolom khusus integrasi Moka.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropUnique('transactions_external_transaction_id_unique');

            $table->dropColumn([
                'source',
                'external_transaction_id',
            ]);
        });
    }

    /**
     * Mengembalikan struktur kolom jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->enum('source', ['manual', 'moka'])->default('manual');

            $table->string('external_transaction_id', 255)->nullable();

            $table->unique('external_transaction_id');
        });
    }
};
