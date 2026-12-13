<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Throwable;

class OpsController extends Controller
{
    public function handle(Request $request, string $token)
    {
        $expected = (string) config('app.ops_token');

        if ($expected === '' || ! hash_equals($expected, $token)) {
            abort(404);
        }

        $action = (string) $request->query('action', 'status');

        if ($action === 'status') {
            return $this->text($this->status());
        }

        if ($action === 'clear') {
            Artisan::call('optimize:clear');

            return $this->text("CLEAR OK\n\n".Artisan::output());
        }

        if ($action === 'clear-sessions') {
            return $this->text($this->clearSessions());
        }

        return $this->text("Unknown action. Use: status, clear, clear-sessions.\n", 422);
    }

    private function status(): string
    {
        $checks = [
            'php' => PHP_VERSION,
            'laravel' => app()->version(),
            'app_env' => config('app.env'),
            'app_debug' => config('app.debug') ? 'true' : 'false',
            'app_url' => config('app.url'),
            'app_key' => config('app.key') ? 'SET' : 'MISSING',
            'session_driver' => config('session.driver'),
            'session_cookie' => config('session.cookie'),
            'session_secure' => config('session.secure') ? 'true' : 'false',
            'cache_driver' => config('cache.default'),
            'queue_connection' => config('queue.default'),
            'database' => $this->databaseStatus(),
        ];

        $paths = [
            'storage' => storage_path(),
            'sessions' => storage_path('framework/sessions'),
            'views' => storage_path('framework/views'),
            'cache' => storage_path('framework/cache/data'),
            'bootstrap_cache' => base_path('bootstrap/cache'),
        ];

        foreach ($paths as $name => $path) {
            $checks['writable_'.$name] = is_dir($path)
                ? (is_writable($path) ? 'YES' : 'NO')
                : 'MISSING';
        }

        $checks['session_files'] = $this->countFiles(storage_path('framework/sessions'));
        $checks['config_cache'] = file_exists(base_path('bootstrap/cache/config.php')) ? 'YES' : 'NO';
        $checks['route_cache'] = file_exists(base_path('bootstrap/cache/routes-v7.php')) ? 'YES' : 'NO';

        $lines = [];
        foreach ($checks as $key => $value) {
            $lines[] = str_pad($key, 24).': '.$value;
        }

        return implode("\n", $lines)."\n";
    }

    private function databaseStatus(): string
    {
        try {
            DB::connection()->getPdo();

            return 'OK';
        } catch (Throwable $e) {
            return 'FAIL ('.class_basename($e).')';
        }
    }

    private function clearSessions(): string
    {
        $path = storage_path('framework/sessions');

        if (! is_dir($path)) {
            return "Session directory missing: {$path}\n";
        }

        $deleted = 0;
        foreach (glob($path.'/*') ?: [] as $file) {
            if (is_file($file) && basename($file) !== '.gitignore' && @unlink($file)) {
                $deleted++;
            }
        }

        return "Sessions deleted: {$deleted}\n";
    }

    private function countFiles(string $path): int
    {
        if (! is_dir($path)) {
            return 0;
        }

        return count(glob($path.'/*') ?: []);
    }

    private function text(string $body, int $status = 200)
    {
        return response($body, $status, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
