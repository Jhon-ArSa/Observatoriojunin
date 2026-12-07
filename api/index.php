<?php

use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

define('LARAVEL_START', microtime(true));

$temporaryRoot = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR).'/qaway';
$temporaryDirectory = $temporaryRoot.'/views';

if (! is_dir($temporaryDirectory) && ! mkdir($temporaryDirectory, 0775, true) && ! is_dir($temporaryDirectory)) {
    throw new RuntimeException('Unable to create the temporary view directory.');
}

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';

if (filter_var(getenv('QAWAY_DEMO_MODE'), FILTER_VALIDATE_BOOL)) {
    $lock = fopen($temporaryRoot.'/setup.lock', 'c');

    if ($lock === false || ! flock($lock, LOCK_EX)) {
        throw new RuntimeException('Unable to initialize the demonstration database.');
    }

    try {
        $databasePath = $temporaryRoot.'/demo.sqlite';
        $setupComplete = $temporaryRoot.'/setup-complete';

        if (! is_file($setupComplete)) {
            if (! is_file($databasePath) && ! touch($databasePath)) {
                throw new RuntimeException('Unable to create the demonstration database.');
            }

            $app->make(Kernel::class)->bootstrap();

            if (Artisan::call('migrate', ['--force' => true, '--no-interaction' => true]) !== 0) {
                throw new RuntimeException('Unable to migrate the demonstration database.');
            }

            $password = getenv('DEMO_ADMIN_PASSWORD');

            if (is_string($password) && strlen($password) >= 12) {
                $user = User::firstOrCreate(
                    ['email' => 'demo@observatorio.test'],
                    ['name' => 'Equipo de demostración', 'password' => $password],
                );

                DB::table('staff_roles')->updateOrInsert(['user_id' => $user->id, 'role' => 'admin']);
            }

            if (! touch($setupComplete)) {
                throw new RuntimeException('Unable to complete demonstration setup.');
            }
        }
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}

$app->handleRequest(Request::capture());
