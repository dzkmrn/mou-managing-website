<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\GrupKoordinasiController;
use App\Http\Controllers\PenomoranSuratController;
use App\Http\Controllers\RisetPotensialController;
use App\Http\Controllers\LegalitasMoupksController;
use App\Http\Controllers\LegalitasIaController;
use App\Http\Controllers\LegalitasSpktorController;
use App\Models\Kontak;
use App\Http\Controllers\AudiensiController;
use App\Http\Controllers\SatisfactionSurveyController;
use App\Http\Controllers\RisetKolaborasiController;
use App\Http\Controllers\Admin\SurveyQuestionController;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        
        if ($user->hasRole('po')) {
            return redirect()->route('dashboard.po');
        } elseif ($user->hasRole('mitra')) {
            return redirect()->route('survey.main');
        }
        
        // Default redirect for authenticated users without specific roles
        return redirect()->route('dashboard');
    }
    
    return view('auth.login');
});

//login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::prefix('notifikasi')->group(function () {
    Route::get('/', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::get('/data', [NotifikasiController::class, 'getNotifikasi'])->name('notifikasi.data');
    Route::post('/baca', [NotifikasiController::class, 'bacaNotifikasi'])->name('notifikasi.baca');
});


// Middleware untuk menangani redirect setelah login
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->hasRole('po')) {
            return redirect()->route('dashboard.po');
        } elseif ($user->hasRole('mitra')) {
            return redirect()->route('survey.main');
        }

        return redirect('/'); 
    })->name('dashboard');
});

// Rute PO
Route::middleware(['auth', 'role:po'])->group(function () {
    Route::get('/po/dashboard', [App\Http\Controllers\DashboardController::class, 'po'])->name('dashboard.po');

    // Grup Koordinasi
    //main
    Route::get('/po/grupkoordinasi/main', [GrupKoordinasiController::class, 'index'])
        ->name('grupkoordinasi.main');

    //crud
    Route::resource('grupkoordinasi', GrupKoordinasiController::class);
    
    //create
    Route::get('/po/grupkoordinasi/create', [GrupKoordinasiController::class, 'create'])
        ->name('grupkoordinasi.create');

    //edit
    Route::get('/po/grupkoordinasi/{id}/edit', [GrupKoordinasiController::class, 'edit'])
    ->name('grupkoordinasi.edit');
    Route::put('/po/grupkoordinasi/{id}', [GrupKoordinasiController::class, 'update'])
    ->name('grupkoordinasi.update');

    //detail
    Route::get('/po/grupkoordinasi/{id}', [GrupKoordinasiController::class, 'show'])
    ->name('grupkoordinasi.show');

    // KONTAK
    //edit
    Route::put('/po/grupkoordinasi/kontak/{id}', [KontakController::class, 'update'])
    ->name('kontak.updatedata');
    //store
    Route::post('/po/grupkoordinasi/kontak/add', [KontakController::class, 'store'])
    ->name('kontak.store');
    //delete
    Route::delete('/po/grupkoordinasi/kontak/{id}', [KontakController::class, 'delete'])
    ->name('kontak.delete');

     // End of Grup Koordinasi


    // PENOMORAN SURAT
    Route::get('/po/penomoransurat/main', [PenomoranSuratController::class, 'index'])
    ->name('penomoransurat.main');

    //crud
    Route::resource('penomoransurat', PenomoranSuratController::class);

    //create
    Route::get('/po/penomoransurat/add', [PenomoranSuratController::class, 'create'])
        ->name('penomoransurat.create');
    Route::get('/get-instansi', [PenomoranSuratController::class, 'getInstansi']);
    Route::get('/get-divisi', [PenomoranSuratController::class, 'getDivisi']);
    //store
    Route::post('/po/penomoransurat/store', [PenomoranSuratController::class, 'store'])
    ->name('penomoransurat.store');

    // AUDIENSI
    // CRUD Audiensi
    Route::resource('audiensi', AudiensiController::class);

    Route::get('/po/audiensi/main', [AudiensiController::class, 'index'])
    ->name('audiensi.main');
    
    // Create
    Route::get('/po/audiensi/add', [AudiensiController::class, 'create'])
        ->name('audiensi.create');
 
    // Store
    Route::post('/po/audiensi/store', [AudiensiController::class, 'store'])
        ->name('audiensi.store');
 
    // Edit
    Route::get('/po/audiensi/{id}/edit', [AudiensiController::class, 'edit'])
        ->name('audiensi.edit');
    Route::put('/po/audiensi/{id}', [AudiensiController::class, 'update'])
        ->name('audiensi.update');
 
    // Detail / Show
    Route::get('/po/audiensi/{id}', [AudiensiController::class, 'show'])
        ->name('audiensi.show');
     
    // Delete
    Route::delete('/po/audiensi/{id}', [AudiensiController::class, 'destroy'])
        ->name('audiensi.delete');

    // Get divisi instansi from riset potensial
    Route::get('/po/audiensi/get-divisi/{risetPotensialId}', [AudiensiController::class, 'getDivisiInstansi'])
        ->name('audiensi.get-divisi');

    // Audiensi routes
    Route::get('/po/audiensi/get-divisi/{id}', [AudiensiController::class, 'getRisetPotensialData'])->name('audiensi.get-riset-potensial-data');

    // End of Audiensi

    // Legalitas SPK/TOR
    // Halaman utama Legalitas SPK/TOR
    Route::get('/po/legalitas-spktor/main', [LegalitasSpktorController::class, 'index'])
        ->name('legalitas_spktor.main');

    // CRUD Legalitas SPK/TOR
    Route::resource('legalitas_spktor', LegalitasSpktorController::class);

    // Create
    Route::get('/po/legalitas-spktor/add', [LegalitasSpktorController::class, 'create'])
        ->name('legalitas_spktor.create');
    
    // Store
    Route::post('/po/legalitas-spktor/store', [LegalitasSpktorController::class, 'store'])
        ->name('legalitas_spktor.store');
    
    // Edit
    Route::get('/po/legalitas-spktor/{id}/edit', [LegalitasSpktorController::class, 'edit'])
        ->name('legalitas_spktor.edit');
    Route::put('/po/legalitas_spktor/{id}', [LegalitasSpktorController::class, 'update'])
        ->name('legalitas_spktor.update');
    
    // Detail / Show
    Route::get('/po/legalitas-spktor/{id}', [LegalitasSpktorController::class, 'show'])
        ->name('legalitas_spktor.show');

    // Get audiensi data for divisi instansi
    Route::get('/po/legalitas-spktor/get-audiensi-data/{risetPotensialId}', [LegalitasSpktorController::class, 'getAudiensiData'])
        ->name('legalitas_spktor.get-audiensi-data');

    // Legalitas IA
    // Halaman utama Legalitas IA
    Route::get('/po/legalitas-ia/main', [LegalitasIaController::class, 'index'])
        ->name('legalitas_ia.main');

    // CRUD Legalitas IA
    Route::resource('legalitas_ia', LegalitasIaController::class);

    // Create
    Route::get('/po/legalitas-ia/add', [LegalitasIaController::class, 'create'])
        ->name('legalitas_ia.create');
    
    // Store
    Route::post('/po/legalitas-ia/store', [LegalitasIaController::class, 'store'])
        ->name('legalitas_ia.store');
    
    // Edit
    Route::get('/po/legalitas-ia/{id}/edit', [LegalitasIaController::class, 'edit'])
        ->name('legalitas_ia.edit');
    Route::put('/po/legalitas_ia/{id}', [LegalitasIaController::class, 'update'])
        ->name('legalitas_ia.update');
    
    // Detail / Show
    Route::get('/po/legalitas-ia/{id}', [LegalitasIaController::class, 'show'])
        ->name('legalitas_ia.show');

    // Riset Potensial
    Route::resource('riset-potensial', RisetPotensialController::class);

    // Halaman utama riset potensial
    Route::get('/po/riset-potensial/main', [RisetPotensialController::class, 'main'])
        ->name('riset-potensial.main');

    // Create
    Route::get('/po/riset-potensial/lembaga/add', [RisetPotensialController::class, 'createLembaga'])
        ->name('riset-potensial.create_lembaga');
    Route::get('/po/riset-potensial/univ/add', [RisetPotensialController::class, 'createUniv'])
        ->name('riset-potensial.create_univ');

    // Store
    Route::post('/po/riset-potensial/store', [RisetPotensialController::class, 'store'])
        ->name('riset-potensial.store');

    // Edit
    Route::get('/po/riset-potensial/lembaga/{id}/edit', [RisetPotensialController::class, 'editLembaga'])
        ->name('riset-potensial.edit_lembaga');
    Route::get('/po/riset-potensial/univ/{id}/edit', [RisetPotensialController::class, 'editUniv'])
        ->name('riset-potensial.edit_univ');
    Route::put('/po/riset-potensial/{id}', [RisetPotensialController::class, 'update'])
        ->name('riset-potensial.update');

    // Detail/Show
    Route::get('/po/riset-potensial/{id}', [RisetPotensialController::class, 'show'])
        ->name('riset-potensial.show');

    // Delete
    Route::delete('/po/riset-potensial/{id}', [RisetPotensialController::class, 'destroy'])
        ->name('riset-potensial.delete');

    });

    // Legalitas MoU/PKS

    // Halaman utama Legalitas MoU/PKS
    Route::get('/po/legalitas-moupks/main', [LegalitasMoupksController::class, 'index'])
        ->name('legalitas_moupks.main');

    // CRUD Legalitas MoU/PKS
    Route::resource('legalitas_moupks', LegalitasMoupksController::class);

    // Create
    Route::get('/po/legalitas-moupks/add', [LegalitasMoupksController::class, 'create'])
        ->name('legalitas_moupks.create');
    
    // Store
    Route::post('/po/legalitas-moupks/store', [LegalitasMoupksController::class, 'store'])
        ->name('legalitas_moupks.store');
    
    // Edit
    Route::get('/po/legalitas-moupks/{id}/edit', [LegalitasMoupksController::class, 'edit'])
        ->name('legalitas_moupks.edit');
    Route::put('/po/legalitas-moupks/{id}', [LegalitasMoupksController::class, 'update'])
        ->name('legalitas_moupks.update');
    
    // Detail / Show
    Route::get('/po/legalitas-moupks/{id}', [LegalitasMoupksController::class, 'show'])
        ->name('legalitas_moupks.show');
    
    // Delete
    Route::delete('/po/legalitas-moupks/{id}', [LegalitasMoupksController::class, 'destroy'])
        ->name('legalitas_moupks.delete');

    // Get audiensi data for divisi instansi
    Route::get('/po/legalitas-moupks/get-audiensi-data/{risetPotensialId}', [LegalitasMoupksController::class, 'getAudiensiData'])
        ->name('legalitas_moupks.get-audiensi-data');

    // End of Legalitas MoU/PKS

    // Rekap PTA

    Route::get('po/rekap-pta/main', [LegalitasMoupksController::class, 'rekapPTA'])->name('rekap_pta.main');
    Route::get('po/rekap-pta/detail/{id}', [LegalitasMoupksController::class, 'showDetail'])->name('rekap_pta.show');

    // End of Rekap PTA

    // Satisfaction Survey Admin

    Route::prefix('surveys')->group(function () {
        Route::get('/', [SatisfactionSurveyController::class, 'index'])->name('admin.surveys.index');
        Route::get('/{id}', [SatisfactionSurveyController::class, 'show'])->name('admin.surveys.show');
    });

    // End of Satisfaction Survey Admin

    // routes/web.php

    // Riset Kolaborasi
    Route::prefix('po/riset-kolaborasi')->group(function () {
        Route::get('/main', [RisetKolaborasiController::class, 'main'])->name('riset-kolaborasi.main');
        Route::get('/create', [RisetKolaborasiController::class, 'create'])->name('riset-kolaborasi.create');
        Route::post('/store', [RisetKolaborasiController::class, 'store'])->name('riset-kolaborasi.store');
        Route::get('/{id}', [RisetKolaborasiController::class, 'show'])->name('riset-kolaborasi.show');
        Route::get('/{id}/edit', [RisetKolaborasiController::class, 'edit'])->name('riset-kolaborasi.edit');
        Route::put('/{id}/update', [RisetKolaborasiController::class, 'update'])->name('riset-kolaborasi.update');
        Route::delete('/{id}/delete', [RisetKolaborasiController::class, 'destroy'])->name('riset-kolaborasi.delete');
    });

    // End of Riset Kolaborasi

    // Grup Koordinasi routes
    Route::get('/po/grupkoordinasi/get-audiensi-data/{id}', [GrupKoordinasiController::class, 'getAudiensiData'])->name('grupkoordinasi.get-audiensi-data');
    Route::resource('/po/grupkoordinasi', GrupKoordinasiController::class);


// Rute Mitra
Route::middleware(['auth', 'role:mitra'])->group(function () {

    Route::get('/', [SatisfactionSurveyController::class, 'main'])->name('survey.main');
    Route::post('/survey', [SatisfactionSurveyController::class, 'store'])->name('survey.store');
    Route::get('/thankyou', [SatisfactionSurveyController::class, 'thankyou'])->name('survey.thankyou');
    Route::get('/survey/history', [SatisfactionSurveyController::class, 'history'])->name('survey.history');
    Route::get('/survey/{id}', [SatisfactionSurveyController::class, 'show'])->name('survey.show');
    Route::get('/mitra/survey/form', [App\Http\Controllers\SatisfactionSurveyController::class, 'showForm'])->name('survey.form');
    Route::get('/mitra/dashboard', [App\Http\Controllers\SatisfactionSurveyController::class, 'main'])->name('mitra.dashboard');
});

// Pengajuan MoU oleh Mitra
Route::middleware(['auth', 'role:mitra'])->group(function () {
    Route::get('/mitra/ajukan-mou', [App\Http\Controllers\LegalitasMoupksController::class, 'createMitra'])->name('mitra.mou.create');
    Route::post('/mitra/ajukan-mou', [App\Http\Controllers\LegalitasMoupksController::class, 'storeMitra'])->name('mitra.mou.store');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('survey-questions', SurveyQuestionController::class);
});

Route::get('/test-divisi-instansi', function () {
    $divisiInstansi = DB::table('grup_koordinasis')->distinct()->pluck('divisi_instansi');
    return response()->json($divisiInstansi);
});
