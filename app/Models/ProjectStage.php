<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectStage extends Model
{
    protected $fillable = ['project_id', 'sort_order', 'name', 'weight', 'percentage'];
}
