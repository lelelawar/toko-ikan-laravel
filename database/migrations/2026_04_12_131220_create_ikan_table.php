<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
       public function up(): void
{
    Schema::create('ikan', function (Blueprint $table) {
        $table->id();
        $table->string('nama_ikan');
        $table->string('jenis')->nullable();
        $table->decimal('harga', 10, 2);
        $table->integer('stok')->default(0);
        $table->string('satuan')->default('ekor');
        $table->text('deskripsi')->nullable();
        $table->string('foto')->nullable();
        $table->boolean('is_active')->default(true); // ← pastikan baris ini ada
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ikan');
    }
};
