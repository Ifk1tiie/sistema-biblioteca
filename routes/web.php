<?php

use App\Http\Controllers\AccountActivationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookRequestController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExternalLibraryController;
use App\Http\Controllers\InterlibraryLoanController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentReservationController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use App\Models\Book;
use App\Models\Category;
use App\Models\Permission;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/register', [AccountActivationController::class, 'show'])->name('register');
    Route::post('/register', [AccountActivationController::class, 'sendCode'])->middleware('throttle:3,10')->name('register.store');
    Route::get('/register/verify', [AccountActivationController::class, 'showVerify'])->name('register.verify');
    Route::post('/register/verify', [AccountActivationController::class, 'verify'])->middleware('throttle:5,10')->name('register.verify.store');
    Route::get('/register/password', [AccountActivationController::class, 'showPassword'])->name('register.password');
    Route::post('/register/password', [AccountActivationController::class, 'complete'])->middleware('throttle:5,10')->name('register.password.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $permissions = $user->roles()->with('permissions')->get()->pluck('permissions')->flatten()->pluck('name')->unique();
        $isAdmin = $user->roles()->whereRaw('LOWER(name) IN (?, ?)', ['admin', 'administrador'])->exists() || $permissions->contains('gestionar_usuarios');

        return view('dashboard', [
            'isAdmin' => $isAdmin,
            'permissions' => $permissions,
            'stats' => [
                'books_count' => Book::count(),
                'total_copies' => (int) Book::sum('total_copies'),
                'available_copies' => (int) Book::sum('available_copies'),
                'categories_count' => Category::count(),
                'users_count' => User::count(),
                'roles_count' => Role::count(),
                'permissions_count' => Permission::count(),
                'students_count' => Student::count(),
                'teachers_count' => Teacher::count(),
                'reservations_count' => Reservation::count(),
            ],
            'lowStockBooks' => Book::with('category')->orderBy('available_copies')->take(6)->get(),
        ]);
    })->name('dashboard');

    Route::resource('users', UserController::class)->except(['show'])->middleware('permission:gestionar_usuarios');
    Route::resource('roles', RoleController::class)->except(['show'])->middleware('permission:gestionar_roles');
    Route::resource('permissions', PermissionController::class)->except(['show'])->middleware('permission:gestionar_permisos');
    Route::resource('categories', CategoryController::class)->except(['show'])->middleware('permission:gestionar_categorias');

    Route::resource('books', BookController::class)->except(['index', 'show'])->middleware('permission:gestionar_libros');
    Route::get('books/export', [BookController::class, 'export'])->middleware('permission:ver_libros')->name('books.export');
    Route::resource('books', BookController::class)->only(['index', 'show'])->middleware('permission:ver_libros');

    Route::resource('students', StudentController::class)->middleware('permission:gestionar_estudiantes');
    Route::resource('teachers', TeacherController::class)->middleware('permission:gestionar_docentes');

    Route::get('mis-reservas', [StudentReservationController::class, 'index'])->name('student.reservations.index');
    Route::get('mis-reservas/crear', [StudentReservationController::class, 'create'])->name('student.reservations.create');
    Route::post('mis-reservas', [StudentReservationController::class, 'store'])->name('student.reservations.store');

    Route::resource('reservations', ReservationController::class)->only(['index', 'create', 'store', 'destroy'])->middleware('permission:gestionar_reservas');
    Route::patch('reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])->middleware('permission:gestionar_reservas')->name('reservations.status');

    Route::get('book-requests', [BookRequestController::class, 'index'])->name('book-requests.index');
    Route::get('book-requests/create', [BookRequestController::class, 'create'])->name('book-requests.create');
    Route::post('book-requests', [BookRequestController::class, 'store'])->name('book-requests.store');
    Route::patch('book-requests/{bookRequest}', [BookRequestController::class, 'update'])->middleware('permission:gestionar_solicitudes')->name('book-requests.update');

    // Préstamos interbibliotecarios
    Route::resource('external-libraries', ExternalLibraryController::class)
        ->except(['show'])
        ->middleware('permission:gestionar_prestamos_interbibliotecarios');

    Route::get('interlibrary-loans', [InterlibraryLoanController::class, 'index'])
        ->name('interlibrary-loans.index');

    Route::get('interlibrary-loans/create', [InterlibraryLoanController::class, 'create'])
        ->name('interlibrary-loans.create');

    Route::post('interlibrary-loans', [InterlibraryLoanController::class, 'store'])
        ->name('interlibrary-loans.store');

    Route::patch('interlibrary-loans/{interlibraryLoan}', [InterlibraryLoanController::class, 'update'])
        ->middleware('permission:gestionar_prestamos_interbibliotecarios')
        ->name('interlibrary-loans.update');

    Route::get('reports', [ReportController::class, 'index'])->middleware('permission:ver_reportes')->name('reports.index');
    Route::get('reports/export', [ReportController::class, 'export'])->middleware('permission:ver_reportes')->name('reports.export');
});
