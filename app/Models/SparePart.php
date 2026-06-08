<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SparePart extends Model
{
    protected $fillable = ['kode', 'nama', 'satuan', 'harga', 'stok', 'stok_minimum'];

    public function isStokMenurun(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }
}