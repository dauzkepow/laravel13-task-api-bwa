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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id(); // kolom id sebagai primary key dengan auto-increment
            $table->string('title'); // varchar(255), tanpa nullable() kolom ini wajib diisi
            $table->text('description')->nullable(); // text lebih panjang, nullable() boleh kosong
            $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending'); // enum
            $table->date('due_date')->nullable(); // untuk deadline task
            $table->unsignedTinyInteger('priority')->default(1); // Tiny = nilai kecil, unsigned tidak perlu nilai negatif
            $table->timestamps(); // buat kolom created_at dan updated_at

            // index untuk kolom yang sering digunakan dalam query WHERE atau ORDER BY
            // meningkatkan performa query secara signifikan
            $table->index('status');
            $table->index('due_date');
            $table->index('priority');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
