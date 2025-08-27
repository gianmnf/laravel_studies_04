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