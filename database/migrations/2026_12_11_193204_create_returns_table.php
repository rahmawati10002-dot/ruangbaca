
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('returns', function (Blueprint $table) {
            $table->id('id_return');

            $table->unsignedBigInteger('id_borrowing');
            $table->unsignedBigInteger('id_admin');

            $table->date('tanggal_pengembalian');
            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->foreign('id_borrowing')
                ->references('id_borrowing')
                ->on('borrowings')
                ->onDelete('cascade');

            $table->foreign('id_admin')
                ->references('id_user')
                ->on('users')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('returns');
    }
};
