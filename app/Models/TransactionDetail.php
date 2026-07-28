<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    protected $guarded = [];

    public function transaction(){
        return $this->hasMany(TransactionDetail::class);
    }
    public function item(){
        return $this->belongsTo(Transaction::class);
    }
}
