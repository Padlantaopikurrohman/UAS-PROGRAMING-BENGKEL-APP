<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    protected $fillable = [
        'no_wo', 'customer_id', 'vehicle_id', 'mechanic_id',
        'tanggal_masuk', 'tanggal_keluar', 'status',
        'total_biaya', 'keluhan', 'catatan'
    ];

    public function customer()  { return $this->belongsTo(Customer::class); }
    public function vehicle()   { return $this->belongsTo(Vehicle::class); }
    public function mechanic()  { return $this->belongsTo(Mechanic::class); }
    public function items()     { return $this->hasMany(WorkOrderItem::class); }
}