<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

class Tenant extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'subdomain',
        'name',
        'logo',
        'database_name',
        'database_host',
        'database_port',
        'database_username',
        'database_password',
        'plan',
        'status',
        'trial_ends_at',
        'expires_at',
        'settings'
    ];

    protected $casts = [
        'settings' => 'array',
        'trial_ends_at' => 'datetime',
        'expires_at' => 'datetime'
    ];

    protected $hidden = [
        'database_password'
    ];

    /**
     * Relación con configuraciones del tenant
     */
    public function tenantSettings()
    {
        return $this->hasMany(TenantSetting::class);
    }

    /**
     * Obtener configuración específica
     */
    public function getSetting($key, $default = null)
    {
        $setting = $this->tenantSettings()->where('key', $key)->first();
        
        if (!$setting) {
            return $default;
        }

        return match($setting->type) {
            'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $setting->value,
            'json' => json_decode($setting->value, true),
            default => $setting->value
        };
    }

    /**
     * Establecer configuración
     */
    public function setSetting($key, $value, $type = 'string')
    {
        if ($type === 'json') {
            $value = json_encode($value);
        } elseif ($type === 'boolean') {
            $value = $value ? '1' : '0';
        }

        return $this->tenantSettings()->updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'type' => $type]
        );
    }

    /**
     * Configurar conexión de base de datos del tenant
     */
    public function configure()
    {
        Config::set('database.connections.tenant', [
            'driver' => 'mysql',
            'host' => $this->database_host,
            'port' => $this->database_port,
            'database' => $this->database_name,
            'username' => $this->database_username,
            'password' => $this->database_password,
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
            'engine' => null,
        ]);

        DB::purge('tenant');
        DB::reconnect('tenant');
    }

    /**
     * Verificar si el tenant está activo
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Verificar si está en período de prueba
     */
    public function isOnTrial()
    {
        return $this->status === 'trial' && 
               $this->trial_ends_at && 
               $this->trial_ends_at->isFuture();
    }

    /**
     * Crear base de datos para el tenant
     */
    public function createDatabase()
    {
        $charset = config('database.connections.mysql.charset', 'utf8mb4');
        $collation = config('database.connections.mysql.collation', 'utf8mb4_unicode_ci');

        DB::statement("CREATE DATABASE IF NOT EXISTS `{$this->database_name}` CHARACTER SET {$charset} COLLATE {$collation}");
        
        return true;
    }

    /**
     * Ejecutar migraciones para el tenant
     */
    public function runMigrations()
    {
        $this->configure();
        
        \Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => 'database/migrations',
            '--force' => true
        ]);

        return true;
    }

    /**
     * Ejecutar seeders para el tenant
     */
    public function runSeeders()
    {
        $this->configure();
        
        \Artisan::call('db:seed', [
            '--database' => 'tenant',
            '--class' => 'TenantSeeder',
            '--force' => true
        ]);

        return true;
    }
}
