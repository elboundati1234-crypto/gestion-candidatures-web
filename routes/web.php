

<?php 

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CondidaController;
use App\Http\Controllers\DiplomeController;
use App\Http\Controllers\LangueController;
use App\Http\Controllers\ProfessionnelController;
use App\Http\Controllers\PersonalityController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\ExtraController;
use App\Http\Controllers\UserDataController;

use App\Http\Controllers\ContactController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\AdminDashboardController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::get('/admin/dashboard', [HomeController::class, 'index'])->middleware('admin')->name('admin.dashboard');

Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
Route::get('/user/index', [UserController::class, 'index'])->name('user.index');


Route::get('/condida/create', [CondidaController::class, 'create'])->name('condida.create');
Route::get('/condida/index', [CondidaController::class, 'index'])->name('condida.index');
Route::post('/user/store', [UserController::class, 'store'])->name('user.store');


Route::get('/users', [UserController::class, 'index'])->name('user.index');
Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
Route::post('/user', [UserController::class, 'store'])->name('user.store');
Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');



Route::resource('condida', CondidaController::class);
Route::resource('diplome', DiplomeController::class);
Route::resource('langue', LangueController::class);
Route::view("/logout/index", '/logout/index' );
Route::view("/logout/contact", '/logout/contact' );
Route::resource('professionnel', ProfessionnelController::class);
Route::resource('personalitie', PersonalityController::class);


Route::resource('skill', SkillController::class);
Route::resource('test', TestController::class);
Route::resource('extra', ExtraController::class);
Route::resource('contact', ContactController::class);

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/cv', [CvController::class, 'showCv'])->name('cv.show');
    Route::get('/condida/{id}/cv', [CondidaController::class, 'showCV'])->name('condida.cv');
});


Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');


Route::middleware(['auth'])->group(function () {
    Route::get('/contact', [ContactController::class, 'contact'])->name('logout.contact');
    Route::post('/contact', [ContactController::class, 'store'])->name('logout.store');
    Route::delete('/contact/{id}', [ContactController::class, 'destroy'])->name('contact.destroy');
});

Route::get('/dashboard', [ContactController::class, 'Dashboard'])->name('dashboard');

require __DIR__.'/auth.php';


