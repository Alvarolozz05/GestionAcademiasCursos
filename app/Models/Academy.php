<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Academy extends Model
{
    protected $fillable = ['user_id', 'name', 'description', 'address', 'phone', 'email'];
}