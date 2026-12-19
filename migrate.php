<?php
// One-time database updater. Run it once after uploading an update, then DELETE this file.
$app_dir = __DIR__.'/learniq-app';
require $app_dir.'/vendor/autoload.php';
$app = require_once $app_dir.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Artisan;

header('Content-Type: text/html; charset=utf-8');
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!hash_equals((string) env('INSTALL_KEY'), (string) ($_POST['key'] ?? ''))) {
            throw new Exception('Wrong install key.');
        }
        Artisan::call('migrate', ['--force' => true]);
        $msg = '<pre>'.e(Artisan::output()).'</pre><p style="color:green"><b>Done. Now DELETE migrate.php from htdocs.</b></p>';
    } catch (Throwable $e) {
        $msg = '<p style="color:red">'.e($e->getMessage()).'</p>';
    }
}
?>
<!doctype html><meta charset="utf-8"><title>LearnIQ database update</title>
<body style="font-family:sans-serif;max-width:480px;margin:40px auto">
<h2>PUP LearnIQ database update</h2><?= $msg ?>
<form method="post">
<p>Install key (INSTALL_KEY in learniq-app/.env)<br><input name="key" required style="width:100%"></p>
<button>Update database</button></form></body>
