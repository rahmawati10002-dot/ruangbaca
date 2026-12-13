
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('return_details', function (Blueprint $table) {
            $table->id('id_return_detail');

            $table->unsignedBigInteger('id_return');
            $table->unsignedBigInteger('id_detail');

            $table->integer('jumlah_dikembalikan')->default(1);

            $table->enum('kondisi_buku', [
                'baik',
                'rusak',
                'hilang'
            ])->default('baik');

            $table->timestamps();

            $table->foreign('id_return')
                ->references('id_return')
                ->on('returns')
                ->onDelete('cascade');

            $table->foreign('id_detail')
                ->references('id_detail')
                ->on('borrowing_details')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('return_details');
    }
};
