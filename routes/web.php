<?php

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/mysql', function(){
    try {
        DB::connection('MyConnection')->getPdo();
        echo 'DB Connection: ' . DB::connection()->getDatabaseName();
    } catch (\Exception $e) {
        die("Error connecting to the database. Error: " . $e->getMessage());
    }
});

Route::get('/sqlite', function(){
    try {
        DB::connection()->getPdo();
        echo 'DB Connection: ' . DB::connection()->getDatabaseName();
    } catch (\Exception $e) {
        die("Error connecting to the database. Error: " . $e->getMessage());
    }
});

Route::get('/mysql_test_two_databases', function(){
    try {
        // First DB
        DB::connection('mysql_users')->getPdo();
        echo "Success: " . DB::connection('mysql_users')->getDatabaseName();
        echo '<br>';

        // Second DB
        DB::connection('mysql_app')->getPdo();
        echo "Success: " . DB::connection('mysql_app')->getDatabaseName();
        echo '<br>';

    } catch (\Exception $e) {
        die("Error: " . $e->getMessage());
    }
});

Route::get('/mysql_test_dynamic_connection', function() {
    try {
        Config::set('database.connections.mysql', [
            'driver' => 'mysql',
            'url' => '',
            'host' => 'localhost',
            'port' => 3307,
            'database' => 'laravel_mysql_auth',
            'username' => 'user_laravel_mysql_database',
            'password' => 'N7VIKorIw234YITAr2SOf2Y26avisE',
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
            ]);

            DB::connection('mysql')->getPdo();
            echo 'Connected Successfully';
    } catch (\Exception $e) {
        echo 'Connection Failed';
    }
});