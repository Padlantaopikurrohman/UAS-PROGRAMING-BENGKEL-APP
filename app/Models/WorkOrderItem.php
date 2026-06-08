<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class WorkOrderItem extends Model
{
    protected $fillable = [
        'work_order_id', 'tipe', 'nama', 'qty', 'harga_satuan', 'subtotal'
    ];

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class);
    }
}