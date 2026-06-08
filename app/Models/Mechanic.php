<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Mechanic extends Model
{
    protected $fillable = ['nama', 'no_hp', 'spesialisasi', 'status'];

    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class);
    }
}