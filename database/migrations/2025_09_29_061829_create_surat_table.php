<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('surat', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->nullable();
            $table->foreignId('kategori_id')->constrained('kategori_surat')->onDelete('cascade');
            $table->string('judul');
            $table->string('file_path'); // path file di storage/app/public/surats/...
            $table->timestamp('waktu_unggah')->useCurrent();
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('surat');
    }
};
