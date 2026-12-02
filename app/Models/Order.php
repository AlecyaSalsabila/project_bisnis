<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
    'customer_name',
    'email',
    'whatsapp',
    'design_type',
    'size',
    'package',
    'brief',
    'reference_file',
    'status',
];
}