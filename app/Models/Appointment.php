<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\BelongsToTenant;

class Appointment extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'customer_id',
        'service_id',
        'branch_id',
        'turn_code',
        'appointment_date',
        'appointment_time',
        'status',
        'email_sent_at',
        'notification_sent_at'
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'email_sent_at' => 'datetime',
        'notification_sent_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($appointment) {
            if (empty($appointment->turn_code)) {
                $service = Service::find($appointment->service_id);
                $serviceCode = $service ? $service->code : 'A';
                $appointment->turn_code = self::generateTurnCode($serviceCode);
            }
        });
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function survey()
    {
        return $this->hasOne(Survey::class);
    }

    // Generar código de turno automáticamente
    public static function generateTurnCode($serviceCode)
    {
        $today = today();
        
        // Buscar el último número usado para este servicio en el día actual
        $lastAppointment = self::whereDate('appointment_date', $today)
            ->where('turn_code', 'like', $serviceCode . '%')
            ->orderByRaw('CAST(SUBSTRING(turn_code, ' . (strlen($serviceCode) + 1) . ') AS UNSIGNED) DESC')
            ->first();

        if (!$lastAppointment) {
            $newNumber = 1;
        } else {
            // Extraer solo los dígitos numéricos del final
            $lastNumber = (int) substr($lastAppointment->turn_code, strlen($serviceCode));
            $newNumber = $lastNumber + 1;
        }
        
        // Asegurar que no exceda 3 dígitos (999)
        if ($newNumber > 999) {
            $newNumber = 1;
        }
        
        $turnCode = $serviceCode . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
        
        // Verificar que el código no exista (por seguridad)
        $attempts = 0;
        while (self::where('turn_code', $turnCode)->exists() && $attempts < 999) {
            $newNumber++;
            if ($newNumber > 999) {
                $newNumber = 1;
            }
            $turnCode = $serviceCode . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
            $attempts++;
        }
        
        return $turnCode;
    }
}
