<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\BelongsToTenant;

class Customer extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'cedula',
        'name',
        'phone',
        'email',
        'is_new_customer'
    ];

    protected $casts = [
        'is_new_customer' => 'boolean'
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
