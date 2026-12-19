<?php
// Temporary diagnostic. DELETE after use.
ini_set('display_errors', 1); error_reporting(E_ALL);
header('Content-Type: text/plain');
$app = __DIR__.'/learniq-app';
echo "PHP version: ".PHP_VERSION." (need 8.2+)\n";
foreach (['mbstring','openssl','pdo_mysql','tokenizer','xml','ctype','json','fileinfo','curl'] as $e)
    echo "ext $e: ".(extension_loaded($e) ? 'ok' : 'MISSING')."\n";
foreach (['vendor/autoload.php','bootstrap/app.php','.env','vendor/laravel/framework/src/Illuminate/Foundation/Application.php'] as $f)
    echo "$f: ".(file_exists("$app/$f") ? 'ok' : 'MISSING')."\n";
foreach (['storage','storage/framework/sessions','storage/framework/views','storage/framework/cache/data','storage/logs','bootstrap/cache'] as $d)
    echo "$d writable: ".(is_writable("$app/$d") ? 'yes' : 'NO / missing')."\n";
echo "\nBooting Laravel...\n";
try {
    require "$app/vendor/autoload.php";
    $a = require "$app/bootstrap/app.php";
    $k = $a->make(Illuminate\Contracts\Console\Kernel::class); $k->bootstrap();
    echo "Boot OK\n";
    try { Illuminate\Support\Facades\DB::connection()->getPdo(); echo "DB connection OK\n"; }
    catch (Throwable $e) { echo "DB ERROR: ".$e->getMessage()."\n"; }
} catch (Throwable $e) {
    echo "ERROR: ".$e->getMessage()."\n".$e->getFile().':'.$e->getLine()."\n";
}
