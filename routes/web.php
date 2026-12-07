<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookRequestSubmissionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InterlibraryLoanController;
use App\Http\Controllers\LibraryReportController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfessorController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use App\Models\Book;
use App\Models\Category;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        $user = auth()->user();

        $userPermissions = $user->roles()
            ->with('permissions')
            ->get()
            ->pluck('permissions')
            ->flatten()
            ->pluck('name')
            ->unique();

        $isAdmin = $user->roles()
            ->whereRaw('LOWER(name) IN (?, ?)', ['admin', 'administrador'])
            ->exists() || $userPermissions->contains('gestionar_usuarios');

        return view('dashboard', [
            'isAdmin' => $isAdmin,
            'permissions' => $userPermissions,
            'stats' => [
                'books_count' => Book::count(),
                'total_copies' => (int) Book::sum('total_copies'),
                'available_copies' => (int) Book::sum('available_copies'),
                'categories_count' => Category::count(),
                'users_count' => User::count(),
                'roles_count' => Role::count(),
                'permissions_count' => Permission::count(),
            ],
            'lowStockBooks' => Book::with('category')
                ->orderBy('available_copies', 'asc')
                ->take(6)
                ->get(),
        ]);
    })->name('dashboard');

    Route::resource('users', UserController::class)
        ->except(['show'])
        ->middleware('permission:gestionar_usuarios');

    Route::resource('students', StudentController::class)
        ->middleware('permission:gestionar_estudiantes');

    Route::resource('professors', ProfessorController::class)
        ->middleware('permission:gestionar_profesores');

    Route::prefix('reservations')->name('reservations.')->controller(ReservationController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::get('/manage', 'manage')->name('manage');
        Route::get('/{reservation}/signature', 'signature')->name('signature');
        Route::post('/', 'store')->name('store');
        Route::post('/{reservation}/lend', 'lend')->name('lend');
        Route::post('/{reservation}/return', 'returnBook')->name('return');
        Route::post('/{reservation}/cancel', 'cancel')->name('cancel');
    });

    Route::prefix('reports')->name('reports.')->middleware('permission:gestionar_reservas')
        ->controller(LibraryReportController::class)->group(function () {
            Route::get('/reservations', 'reservations')->name('reservations');
            Route::get('/reservations/export', 'export')->name('reservations.export');
            Route::get('/statistics', 'statistics')->name('statistics');
        });

    Route::prefix('book-requests')->name('book-submissions.')->controller(BookRequestSubmissionController::class)->group(function () {
        Route::middleware('permission:solicitar_libros')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
        });

        Route::middleware('permission:gestionar_solicitudes_libros')->group(function () {
            Route::get('/manage', 'manage')->name('manage');
            Route::patch('/{submission}/review', 'review')->name('review');
        });
    });

    Route::middleware('permission:gestionar_interbibliotecarios')->group(function () {
        Route::resource('interlibrary', InterlibraryLoanController::class)->except('destroy');
        Route::patch('/interlibrary/{interlibrary}/status', [InterlibraryLoanController::class, 'transition'])
            ->name('interlibrary.status');
    });

    Route::resource('roles', RoleController::class)
        ->except(['show'])
        ->middleware('permission:gestionar_roles');

    Route::resource('permissions', PermissionController::class)
        ->except(['show'])
        ->middleware('permission:gestionar_permisos');

    Route::resource('categories', CategoryController::class)
        ->except(['show'])
        ->middleware('permission:gestionar_categorias');

    Route::resource('books', BookController::class)
        ->except(['index', 'show'])
        ->middleware('permission:gestionar_libros');

    Route::get('books/export', [BookController::class, 'export'])
        ->middleware('permission:ver_libros')
        ->name('books.export');

    Route::resource('books', BookController::class)
        ->only(['index', 'show'])
        ->middleware('permission:ver_libros');
});
