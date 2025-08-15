<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nip', 18)->unique();
            $table->string('nama');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->enum('golongan', [
                'I/a', 'I/b', 'I/c', 'I/d',
                'II/a', 'II/b', 'II/c', 'II/d',
                'III/a', 'III/b', 'III/c', 'III/d',
                'IV/a', 'IV/b', 'IV/c', 'IV/d', 'IV/e'
            ])->nullable();
            $table->enum('eselon', ['I', 'II', 'III', 'IV'])->nullable();
            $table->uuid('id_jabatan');
            $table->uuid('id_tempat_tugas');
            $table->enum('agama', ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu']);
            $table->uuid('id_unit_kerja');
            $table->string('nomor_hp');
            $table->string('email');
            $table->string('npwp', 16)->unique()->nullable();
            $table->string('foto_path')->nullable();
            $table->string('foto_original_name')->nullable();
            $table->timestamps();

            $table->foreign('id_unit_kerja')->references('id')->on('unit_kerja')->onDelete('no action');;
            $table->foreign('id_jabatan')->references('id')->on('jabatan')->onDelete('no action');;
            $table->foreign('id_tempat_tugas')->references('id')->on('tempat_tugas')->onDelete('no action');;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
