<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $primaryKey = 'contact_id';

    protected $fillable = [
        'user_id',
        'phone',
        'subject',
        'message',
    ];

    // Relationship: A contact message belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
