<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $primaryKey = 'booking_id';

    protected $fillable = [
        'employee_id',
        'user_id',
        'service_id',
        'booking_date',
        'time',
        'name',
        'email',
        'phone',
        'people',
        'note',
        'amount',
        'booking_source',
        'status',
    ];

    // Relationship: A booking belongs to an employee
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id', 'service_id');
    }
}
