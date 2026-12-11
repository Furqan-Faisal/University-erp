<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $fillable = ['program_id', 'name'];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function offerings()
    {
        return $this->hasMany(SubjectOffering::class);
    }
}
