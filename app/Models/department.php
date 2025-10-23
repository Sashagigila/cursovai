<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'head_id'];

    // Отдел имеет много сотрудников
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    // У отдела один руководитель (сотрудник)
    public function head()
    {
        return $this->belongsTo(Employee::class, 'head_id');
    }
}