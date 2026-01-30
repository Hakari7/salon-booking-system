<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $primaryKey = 'service_id';

    protected $fillable = [
        'category_id',
        'service_name',
        'slug',
        'price',
        'image',
        'title',
        'duration',
        'description',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function employees()
{
    return $this->belongsToMany(Employee::class, 'employee_service', 'service_id', 'employee_id');
}

public function promotions()
{
    return $this->belongsToMany(Promotion::class, 'promotion_service', 'service_id', 'promotion_id');
}
public function getRouteKeyName()
{
    return 'slug';
}
}
