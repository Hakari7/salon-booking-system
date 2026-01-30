<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $casts = ['days' => 'array'];
    protected $primaryKey = 'employee_id';

    protected $fillable = [
        'user_id',
        'employee_name',
        'position',
        'image',
        'note',
        'duration',
        'breaktime',
        'days',
    ];
    public function services()
    {
        return $this->belongsToMany(Service::class, 'employee_service', 'employee_id', 'service_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    public function dayoffs()
    {
        return $this->hasMany(Dayoff::class, 'employee_id');
    }
}
