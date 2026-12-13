
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('borrowing_details', function (Blueprint $table) {
            $table->id('id_detail');

            $table->unsignedBigInteger('id_borrowing');
            $table->unsignedBigInteger('id_book');

            $table->integer('jumlah')->default(1);

            $table->enum('status_item', [
                'menunggu',
                'disetujui',
                'dipinjam',
                'dikembalikan'
            ])->default('menunggu');

            $table->timestamps();

            $table->foreign('id_borrowing')
                ->references('id_borrowing')
                ->on('borrowings')
                ->onDelete('cascade');

            $table->foreign('id_book')
                ->references('id_book')
                ->on('books')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrowing_details');
    }
};
