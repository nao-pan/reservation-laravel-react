<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = ['customer_id','menu','start_at','end_at','note'];
    protected $casts = ['start_at' => 'datetime', 'end_at' => 'datetime'];
    public function customer() { return $this->belongsTo(Customer::class); }
}
