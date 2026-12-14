<?php

require __DIR__.'/vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

$capsule = new Capsule;
$capsule->addConnection([
    'driver' => 'mysql',
    'host' => '127.0.0.1',
    'database' => 'dev_plus',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();

// Add foreign key to profile_change_request
try {
    DB::statement('ALTER TABLE profile_change_request ADD CONSTRAINT profile_change_request_admin_id_foreign FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE SET NULL');
    echo "Foreign key added successfully\n";
} catch (Exception $e) {
    echo 'Error: '.$e->getMessage()."\n";
}
