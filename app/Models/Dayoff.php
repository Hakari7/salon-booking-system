<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dayoff extends Model
{
    protected $primaryKey = 'dayoff_id';

    protected $fillable = [
        'employee_id',
        'date',
        'recurring',
        'description',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
