<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Crypt;
use App\Traits\BelongsToTenant;

class Configuration extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'key',
        'value',
        'type',
        'is_encrypted'
    ];

    protected $casts = [
        'is_encrypted' => 'boolean'
    ];

    // Obtener valor de configuración
    public static function getValue($key, $default = null)
    {
        $config = self::where('key', $key)->first();
        
        if (!$config) {
            return $default;
        }

        $value = $config->is_encrypted ? Crypt::decryptString($config->value) : $config->value;

        return match($config->type) {
            'json' => json_decode($value, true),
            'boolean' => (bool) $value,
            'integer' => (int) $value,
            default => $value
        };
    }

    // Establecer valor de configuración
    public static function setValue($key, $value, $type = 'string', $encrypt = false)
    {
        $processedValue = match($type) {
            'json' => json_encode($value),
            'boolean' => $value ? '1' : '0',
            'integer' => (string) $value,
            default => (string) $value
        };

        if ($encrypt) {
            $processedValue = Crypt::encryptString($processedValue);
        }

        return self::updateOrCreate(
            ['key' => $key],
            [
                'value' => $processedValue,
                'type' => $type,
                'is_encrypted' => $encrypt
            ]
        );
    }
}
