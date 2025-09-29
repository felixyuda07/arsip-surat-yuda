<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model {
    use HasFactory;
    protected $table = 'surat';
    protected $fillable = ['nomor_surat','kategori_id','judul','file_path','waktu_unggah'];

    public function kategori() {
        return $this->belongsTo(KategoriSurat::class, 'kategori_id');
    }
}
