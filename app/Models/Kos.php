<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kos extends Model
{
    use HasFactory;
    protected $table = 'kos';
    // Sesuaikan dengan kolom di database
    protected $fillable = [
        'nama_kos', 
        'harga', 
        'jarak', 
        'fasilitas', // Asumsi: Input angka 1-5
        'keamanan',  // Asumsi: Input angka 1-5
        'kebersihan' // Asumsi: Input angka 1-5
    ];
}