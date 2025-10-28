<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'number',
        'catalog_colors',
        'number_colors',
        'height',
        'width',
        'amt',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
