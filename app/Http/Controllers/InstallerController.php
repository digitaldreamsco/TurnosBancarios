<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use App\Models\Tenant;
use App\Models\User;

class InstallerController extends Controller
{
    /**
     * Constructor - Deshabilitar middleware
     */
    public function __construct()
    {
        // Usar sesiones de archivo durante la instalación
        if (!$this->isInstalled()) {
            config(['session.driver' => 'file']);
        }
    }

    /**
     * Mostrar página de bienvenida del instalador
     */
    public function welcome()
    {
        // Si ya está instalado, redirigir
        if ($this->isInstalled()) {
            return redirect()->route('home');
        }

        return view('installer.welcome');
    }

    /**
     * Verificar requisitos del sistema
     */
    public function requirements()
    {
        $requirements = [
            'php' => [
                'name' => 'PHP >= 8.2',
                'met' => version_compare(PHP_VERSION, '8.2.0', '>='),
                'current' => PHP_VERSION
            ],
            'extensions' => [
                'pdo' => [
                    'name' => 'PDO',
                    'met' => extension_loaded('pdo')
                ],
                'mbstring' => [
                    'name' => 'Mbstring',
                    'met' => extension_loaded('mbstring')
                ],
                'openssl' => [
                    'name' => 'OpenSSL',
                    'met' => extension_loaded('openssl')
                ],
                'tokenizer' => [
                    'name' => 'Tokenizer',
                    'met' => extension_loaded('tokenizer')
                ],
                'xml' => [
                    'name' => 'XML',
                    'met' => extension_loaded('xml')
                ],
                'ctype' => [
                    'name' => 'Ctype',
                    'met' => extension_loaded('ctype')
                ],
                'json' => [
                    'name' => 'JSON',
                    'met' => extension_loaded('json')
                ],
                'bcmath' => [
                    'name' => 'BCMath',
                    'met' => extension_loaded('bcmath')
                ],
            ],
            'permissions' => [
                'storage' => [
                    'name' => 'storage/',
                    'met' => is_writable(storage_path())
                ],
                'bootstrap_cache' => [
                    'name' => 'bootstrap/cache/',
                    'met' => is_writable(base_path('bootstrap/cache'))
                ],
            ]
        ];

        $allMet = $requirements['php']['met'];
        foreach ($requirements['extensions'] as $ext) {
            $allMet = $allMet && $ext['met'];
        }
        foreach ($requirements['permissions'] as $perm) {
            $allMet = $allMet && $perm['met'];
        }

        return view('installer.requirements', compact('requirements', 'allMet'));
    }

    /**
     * Configuración de base de datos principal
     */
    public function database()
    {
        return view('installer.database');
    }

    /**
     * Probar conexión a base de datos
     */
    public function testDatabase(Request $request)
    {
        $request->validate([
            'db_host' => 'required',
            'db_port' => 'required|numeric',
            'db_database' => 'required',
            'db_username' => 'required',
        ]);

        try {
            $connection = new \PDO(
                "mysql:host={$request->db_host};port={$request->db_port}",
                $request->db_username,
                $request->db_password
            );

            // Verificar si la base de datos existe, si no, crearla
            $dbName = $request->db_database;
            $connection->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            return response()->json([
                'success' => true,
                'message' => 'Conexión exitosa. Base de datos lista.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de conexión: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Guardar configuración de base de datos
     */
    public function saveDatabase(Request $request)
    {
        $request->validate([
            'db_host' => 'required',
            'db_port' => 'required|numeric',
            'db_database' => 'required',
            'db_username' => 'required',
        ]);

        try {
            // Actualizar archivo .env
            $this->updateEnv([
                'DB_HOST' => $request->db_host,
                'DB_PORT' => $request->db_port,
                'DB_DATABASE' => $request->db_database,
                'DB_USERNAME' => $request->db_username,
                'DB_PASSWORD' => $request->db_password,
            ]);

            // Guardar datos en sesión para ejecutar migraciones después
            session([
                'database_configured' => true,
                'db_config' => [
                    'host' => $request->db_host,
                    'port' => $request->db_port,
                    'database' => $request->db_database,
                    'username' => $request->db_username,
                    'password' => $request->db_password,
                ]
            ]);
            
            return redirect()->route('installer.tenant')
                ->with('success', 'Base de datos configurada correctamente');
                
        } catch (\Exception $e) {
            \Log::error('Error en saveDatabase: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Error al configurar base de datos: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Configuración del primer tenant
     */
    public function tenant()
    {
        // Ejecutar migraciones si aún no se han ejecutado
        if (session('database_configured') && !session('migrations_executed')) {
            try {
                $dbConfig = session('db_config');
                
                // Configurar conexión temporal
                DB::purge('mysql');
                config(['database.connections.mysql' => [
                    'driver' => 'mysql',
                    'host' => $dbConfig['host'],
                    'port' => $dbConfig['port'],
                    'database' => $dbConfig['database'],
                    'username' => $dbConfig['username'],
                    'password' => $dbConfig['password'],
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                    'prefix' => '',
                    'strict' => true,
                    'engine' => null,
                ]]);
                DB::reconnect('mysql');

                // Verificar si ya hay tablas (migraciones ya ejecutadas)
                $tables = DB::select('SHOW TABLES');
                
                if (empty($tables)) {
                    // Ejecutar migraciones solo si no hay tablas
                    Artisan::call('migrate', ['--force' => true]);
                }
                
                session(['migrations_executed' => true]);
            } catch (\Exception $e) {
                // Si el error es por tablas existentes, continuar de todas formas
                if (strpos($e->getMessage(), 'already exists') !== false) {
                    session(['migrations_executed' => true]);
                } else {
                    return redirect()->route('installer.database')
                        ->withErrors(['error' => 'Error al ejecutar migraciones: ' . $e->getMessage()]);
                }
            }
        }
        
        return view('installer.tenant');
    }

    /**
     * Crear primer tenant
     */
    public function createTenant(Request $request)
    {
        $request->validate([
            'subdomain' => 'required|alpha_dash|unique:tenants,subdomain',
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email',
            'admin_password' => 'required|min:8|confirmed',
            'db_name' => 'required|alpha_dash',
        ]);

        try {
            // Crear tenant (sin transacción porque cambiamos de conexión)
            $tenant = Tenant::create([
                'subdomain' => $request->subdomain,
                'name' => $request->name,
                'database_name' => $request->db_name,
                'database_host' => env('DB_HOST', '127.0.0.1'),
                'database_port' => env('DB_PORT', '3306'),
                'database_username' => env('DB_USERNAME', 'root'),
                'database_password' => env('DB_PASSWORD', ''),
                'status' => 'trial',
                'trial_ends_at' => now()->addDays(30),
            ]);

            // Subir logo si existe
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('tenants/logos', 'public');
                $tenant->update(['logo' => $logoPath]);
            }

            // Crear base de datos del tenant
            $tenant->createDatabase();

            // Ejecutar migraciones para el tenant
            $tenant->runMigrations();

            // Configurar el tenant
            $tenant->configure();

            // Crear usuario administrador del tenant
            User::on('tenant')->create([
                'tenant_id' => $tenant->id,
                'name' => $request->admin_name,
                'email' => $request->admin_email,
                'password' => Hash::make($request->admin_password),
            ]);

            // Ejecutar seeders básicos
            $tenant->runSeeders();

            // Marcar como instalado
            $this->markAsInstalled();

            return redirect()->route('installer.complete');
        } catch (\Exception $e) {
            \Log::error('Error al crear tenant: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            // Intentar limpiar si hay error
            if (isset($tenant) && $tenant->id) {
                try {
                    $tenant->delete();
                } catch (\Exception $deleteError) {
                    // Ignorar errores al limpiar
                }
            }
            
            return back()->withErrors(['error' => 'Error al crear tenant: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Instalación completada
     */
    public function complete()
    {
        return view('installer.complete');
    }

    /**
     * Actualizar archivo .env
     */
    private function updateEnv(array $data)
    {
        $envFile = base_path('.env');
        $envContent = file_get_contents($envFile);

        foreach ($data as $key => $value) {
            $pattern = "/^{$key}=.*/m";
            $replacement = "{$key}={$value}";

            if (preg_match($pattern, $envContent)) {
                $envContent = preg_replace($pattern, $replacement, $envContent);
            } else {
                $envContent .= "\n{$replacement}";
            }
        }

        file_put_contents($envFile, $envContent);
    }

    /**
     * Verificar si ya está instalado
     */
    private function isInstalled()
    {
        return file_exists(storage_path('installed'));
    }

    /**
     * Marcar como instalado
     */
    private function markAsInstalled()
    {
        file_put_contents(storage_path('installed'), date('Y-m-d H:i:s'));
    }
}
