<?php

use App\Http\Controllers\bimbingan_DPLController;
use App\Http\Controllers\bimbingan_GPLController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Kelola_DokumenController;
use App\Http\Controllers\Kelola_PenggunaController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\RekeningController;
use App\Http\Controllers\resume_MahasiswaController;
use App\Http\Controllers\TimelineController;
use App\Models\Pembayaran;

Route::get('/', [LoginController::class, 'login'])->name('login');
Route::get('actionlogin', [LoginController::class, 'actionlogin'])->name('actionlogin');

Route::middleware('auth')->group(function(){

    // global
    Route::get('nilai', [NilaiController::class, 'index'])->name('nilai');
    Route::get('detailNilai/{id}', [NilaiController::class, 'detail'])->name('detailNilai');
    Route::get('Spec_Nilai/{id}', [NilaiController::class, 'specNilai'])->name('Spec_Nilai');
    Route::post('nilai', [NilaiController::class, 'create'])->name('nilai.create');
    Route::put('nilai', [NilaiController::class, 'update'])->name('nilai.update');
    
    
    Route::get('logbook', [LogbookController::class, 'index'])->name('logbook');
    Route::get('logbook_specific/{id}', [LogbookController::class, 'specific'])->name('logbook_specific');
    Route::get('logbook/{id}', [LogbookController::class, 'show'])->name('logbook.show');
    Route::post('logbook', [LogbookController::class, 'create'])->name('logbook.create');
    Route::put('logbook', [LogbookController::class, 'edit'])->name('logbook.edit');
    Route::put('logbook_changeStatus', [LogbookController::class, 'changeStatus'])->name('logbook.changeStatus');
    Route::delete('logbook/{id}', [LogbookController::class, 'delete'])->name('logbook.delete');
    // global end

    // admin
    // home
    Route::get('admin', [HomeController::class, 'index'])->name('admin');
    // home end
    // kelola pengguna
    Route::get('kelola_pengguna', [Kelola_PenggunaController::class, 'index'])->name('kelola_pengguna');
    Route::post('kelola_pengguna', [Kelola_PenggunaController::class, 'createUser'])->name('kelola_pengguna');
    Route::put('kelola_pengguna', [Kelola_PenggunaController::class, 'update'])->name('kelola_pengguna.update');
    Route::delete('kelola_pengguna/{id}', [Kelola_PenggunaController::class, 'delete'])->name('kelola_pengguna.delete');
    Route::get('userSpecification/{user}', [Kelola_PenggunaController::class, 'userSpecification'])->name('userSpecification');
    // kelola pengguna end
    // admin end

    // wakasek
    Route::get('rekening', [RekeningController::class, 'index'])->name('rekening');
    Route::get('rekening_specific/{id}', [RekeningController::class, 'specific'])->name('rekening_specific');
    Route::post('rekening', [RekeningController::class, 'create'])->name('rekening.create');
    Route::put('rekening', [RekeningController::class, 'edit'])->name('rekening.edit');
    Route::delete('rekening/{id}', [RekeningController::class, 'delete'])->name('rekening.delete');
    // wakasekend
    
    // panitia plp
    Route::get('timeline', [TimelineController::class, 'index'])->name('timeline');
    Route::get('timeline_specific/{id}', [TimelineController::class, 'specific'])->name('timeline_specific');
    Route::post('timeline', [TimelineController::class, 'create'])->name('timeline.create');
    Route::put('timeline', [TimelineController::class, 'edit'])->name('timeline.edit');
    Route::put('timeline_changeStatus', [TimelineController::class, 'changeStatus'])->name('timeline.changeStatus');
    Route::delete('timeline/{id}', [TimelineController::class, 'delete'])->name('timeline.delete');

    Route::get('pembayaran', [PembayaranController::class, 'index'])->name('pembayaran');
    Route::get('pembayaran_specific/{id}', [PembayaranController::class, 'specific'])->name('pembayaran_specific');
    Route::post('pembayaran', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::put('pembayaran', [PembayaranController::class, 'edit'])->name('pembayaran.edit');
    Route::put('pembayaran_changeStatus', [PembayaranController::class, 'changeStatus'])->name('pembayaran.changeStatus');
    Route::delete('pembayaran/{id}', [PembayaranController::class, 'delete'])->name('pembayaran.delete');

    Route::get('periode', [PeriodeController::class, 'index'])->name('periode');
    Route::get('periode_specific/{id}', [PeriodeController::class, 'specific'])->name('periode_specific');
    Route::get('periode/{id}', [PeriodeController::class, 'show'])->name('periode.show');
    Route::post('periode', [PeriodeController::class, 'create'])->name('periode.create');
    Route::put('periode', [PeriodeController::class, 'edit'])->name('periode.edit');
    Route::put('periode_changeStatus', [PeriodeController::class, 'changeStatus'])->name('periode.changeStatus');
    Route::delete('periode/{id}', [PeriodeController::class, 'delete'])->name('periode.delete');
    // panitia plp end

    // mahasiswa
    // home
    Route::get('home', [HomeController::class, 'index'])->name('home');
    // home end
    // kelola dokumen
    Route::get('kelola_Dokumen', [Kelola_DokumenController::class, 'index'])->name('kelola_dokumen');
    Route::get('Spec_Kelola_Dokumen/{id}', [Kelola_DokumenController::class, 'specDoc'])->name('Spec_Kelola_dokumen');
    Route::post('kelola_Dokumen', [Kelola_DokumenController::class, 'create'])->name('kelola_dokumen.upload');
    Route::put('kelola_Dokumen', [Kelola_DokumenController::class, 'update'])->name('kelola_dokumen.update');
    Route::get('kelola_Dokumen/{id}', [Kelola_DokumenController::class, 'show'])->name('kelola_dokumen.show');
    Route::delete('kelola_Dokumen/{id}', [Kelola_DokumenController::class, 'delete'])->name('kelola_dokumen.delete');
    // kelola dokumen end
    // resume mahasiswa
    Route::get('resume_mahasiswa', [resume_MahasiswaController::class, 'index'])->name('resume_mahasiswa');
    Route::post('resume_mahasiswa', [resume_MahasiswaController::class, 'create'])->name('resume_mahasiswa.create');
    Route::put('resume_mahasiswa_edit', [resume_MahasiswaController::class, 'edit'])->name('resume_mahasiswa_edit.edit');
    Route::delete('resume_mahasiswa/{id}', [resume_MahasiswaController::class, 'delete'])->name('resume_mahasiswa.delete');
    Route::get('resume_mahasiswa/{id}', [resume_MahasiswaController::class, 'show'])->name('resume_mahasiswa.show');
    Route::get('resume_specific/{id}', [resume_MahasiswaController::class, 'specific'])->name('resume_specific');
    // resume mahasiswa end
    Route::get('bimbingan_gpl', [bimbingan_GPLController::class, 'index'])->name('bimbingan_gpl');
    Route::get('bimbingan_gpl_specific/{id}', [bimbingan_GPLController::class, 'specific'])->name('bimbingan_gpl_specific');
    Route::get('bimbingan_gpl/{id}', [bimbingan_GPLController::class, 'show'])->name('bimbingan_gpl.show');
    Route::post('bimbingan_gpl', [bimbingan_GPLController::class, 'create'])->name('bimbingan_gpl.create');
    Route::put('bimbingan_gpl', [bimbingan_GPLController::class, 'edit'])->name('bimbingan_gpl.edit');
    Route::put('bimbingan_gpl_changeStatus', [bimbingan_GPLController::class, 'changeStatus'])->name('bimbingan_gpl.changeStatus');
    Route::delete('bimbingan_gpl/{id}', [bimbingan_GPLController::class, 'delete'])->name('bimbingan_gpl.delete');

    Route::get('bimbingan_dpl', [bimbingan_DPLController::class, 'index'])->name('bimbingan_dpl');
    Route::get('bimbingan_dpl_specific/{id}', [bimbingan_DPLController::class, 'specific'])->name('bimbingan_dpl_specific');
    Route::get('bimbingan_dpl/{id}', [bimbingan_DPLController::class, 'show'])->name('bimbingan_dpl.show');
    Route::post('bimbingan_dpl', [bimbingan_DPLController::class, 'create'])->name('bimbingan_dpl.create');
    Route::put('bimbingan_dpl', [bimbingan_DPLController::class, 'edit'])->name('bimbingan_dpl.edit');
    Route::put('bimbingan_dpl_changeStatus', [bimbingan_DPLController::class, 'changeStatus'])->name('bimbingan_dpl.changeStatus');
    Route::delete('bimbingan_dpl/{id}', [bimbingan_DPLController::class, 'delete'])->name('bimbingan_dpl.delete');

    Route::get('lokasi', [LokasiController::class, 'index'])->name('lokasi');
    Route::get('lokasi_specific/{id}', [LokasiController::class, 'specific'])->name('lokasi_specific');
    Route::post('lokasi', [LokasiController::class, 'create'])->name('lokasi.create');
    Route::put('lokasi', [LokasiController::class, 'edit'])->name('lokasi.edit');
    Route::put('lokasi_changeStatus', [LokasiController::class, 'changeStatus'])->name('lokasi.changeStatus');
    Route::delete('lokasi/{id}', [LokasiController::class, 'delete'])->name('lokasi.delete');
    Route::get('lokasi/{id}', [LokasiController::class, 'show'])->name('lokasi.show');
    // mahasiswa end
    
    // method
    Route::get('actionlogout', [LoginController::class, 'actionlogout'])->name('actionlogout');
});
