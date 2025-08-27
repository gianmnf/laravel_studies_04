<?php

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