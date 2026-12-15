
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_paket', function (Blueprint $table) {
            $table->decimal('stok', 10, 2)->default(100);
        });
    }

    public function down(): void
    {
        Schema::table('tb_paket', function (Blueprint $table) {
            $table->dropColumn('stok');
        });
    }
};
