<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class TransactionDatabase extends Model
{
    protected $table = 'transaction';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'description',
        'amount',
        'receipt_date'
    ];

}
