<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClassModel extends Model
{
    use HasFactory;

    protected $table = 'classes';
    protected $fillable = ['name', 'major_id'];

    public function major()
    {
        return $this->belongsTo(\App\Models\Major::class, 'major_id');
    }

}
