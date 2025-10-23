<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'client',
        'description',
        'start_date',
        'end_date', 
        'total_sum',
        'status'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'total_sum' => 'decimal:2'
    ];

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_contract')->withPivot('percentage');
    }
}