<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Saving extends Model
{
    protected $fillable = ['group_id', 'name', 'target_amount', 'current_amount'];
}
