<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Book;
use App\Http\Controllers\webAuthController;

Route::get('/', function () {
    return view('welcome');
});
// Route::get('/books',function(){
//     return book::all();
// });
Route::post('/register', [WebAuthController::class, 'register']);
Route::post('/login', [WebAuthController::class, 'login']);
Route::post('/logout', [WebAuthController::class, 'logout']);
Route::get('/books', function (Request $request) {
    return $request->user()->books; // Or return a Blade view with the books
})->middleware('auth');