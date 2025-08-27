<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    try {
        DB::connection()->getPdo();
        echo 'DB Connection: ' . DB::connection()->getDatabaseName();
    } catch (\Exception $e) {
        die("Error connecting to the database. Error: " . $e->getMessage());
    }
});