<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = ['group_id', 'name', 'amount', 'is_paid'];
}
