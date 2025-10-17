<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\ApiController;

Route::post("Register",[ApiController::class,"Register"]);
Route::post("Login",[ApiController::class,"Login"]);

Route::group(["middleware"=>["auth:sanctum"]],function(){
  Route::get("Profile",[ApiController::class,"Profile"]);
  Route::get("Logout",[ApiController::class,"Logout"]);
  
});

