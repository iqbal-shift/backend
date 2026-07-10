<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\FutsalApiController;

Route::get('/lapangan', [FutsalApiController::class, 'getVenues']);
Route::get('/lapangan/{id}', [FutsalApiController::class, 'getVenueDetail']);
Route::get('/jadwal', [FutsalApiController::class, 'getSchedule']);
Route::post('/booking', [FutsalApiController::class, 'storeBooking']);
Route::get('/booking/{kode_booking}', [FutsalApiController::class, 'getBookingDetail']);
