<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\BelongsToTenant;

class Survey extends Model
{
    use BelongsToTenant;
    
    protected $fillable = [
        'tenant_id',
        'appointment_id',
        'customer_id',
        'branch_id',
        'service_id',
        'service_rating',
        'wait_time_rating',
        'staff_rating',
        'correct_service',
        'overall_experience',
        'would_recommend',
        'comments',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'correct_service' => 'boolean',
        'would_recommend' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the appointment that owns the survey.
     */
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    /**
     * Get the customer that owns the survey.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the branch that owns the survey.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Get the service that owns the survey.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Get the average rating for all surveys
     */
    public static function getAverageRating($field = 'overall_experience')
    {
        return self::avg($field) ?? 0;
    }

    /**
     * Get satisfaction level based on overall experience
     */
    public function getSatisfactionLevelAttribute()
    {
        if ($this->overall_experience >= 9) return 'Excelente';
        if ($this->overall_experience >= 7) return 'Bueno';
        if ($this->overall_experience >= 5) return 'Regular';
        return 'Malo';
    }

    /**
     * Scope for filtering by date range
     */
    public function scopeDateRange($query, $start, $end)
    {
        return $query->whereBetween('surveys.created_at', [$start, $end]);
    }

    /**
     * Scope for filtering by branch
     */
    public function scopeByBranch($query, $branchId)
    {
        return $query->where('surveys.branch_id', $branchId);
    }

    /**
     * Scope for filtering by service
     */
    public function scopeByService($query, $serviceId)
    {
        return $query->where('surveys.service_id', $serviceId);
    }
}
