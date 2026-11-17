<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['academy_id', 'name', 'description', 'start_date', 'end_date', 'capacity'];
}
