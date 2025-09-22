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
        Schema::create('pengumumen',  callback: function (Blueprint $table): void {
            $table->bigIncrements(column: 'id');
            $table->String(column: 'judul');
            $table->text(column: 'isi');
            $table->date(column: 'tanggal publikasi');
            $table->boolean(column: 'status publikasi')->default(value: false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengumumen');
    }
};
