<?php
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', fn(Request $request) => $request->user());
// Public-read API skeleton for future mobile apps (protect with Sanctum in production).
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::get('/patients', fn() => Patient::paginate(15));
    Route::get('/doctors', fn() => Doctor::paginate(15));
    Route::get('/appointments', fn() => Appointment::with(['patient','doctor'])->paginate(15));
});
