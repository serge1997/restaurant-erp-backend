<?php

use App\Http\Controllers\Api\PrinterController;
use Illuminate\Support\Facades\Route;

Route::controller(PrinterController::class)->group(function(){
    Route::prefix("printers")->name("printers.")->group(function(){
        Route::get("/",  "index")->name("index");
        Route::post("/", "store")->name("store");
        Route::get("/{printer}", "show")->name("show");
        Route::put("/", "update")->name("update");
        Route::delete("/{id}", "delete")->name("delete");
    });
});
