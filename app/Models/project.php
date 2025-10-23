<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
    'title',
    'description',
    'start_date',
    'end_date',
    'status',
    'budget',
    'manager_id'
];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'decimal:2'
    ];

    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function contracts()
    {
        return $this->belongsToMany(Contract::class, 'project_contract')->withPivot('percentage');
    }
}