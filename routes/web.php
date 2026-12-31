<?php

/* |-------------------------------------------------------------------------- | Web Routes |-------------------------------------------------------------------------- | | Here is where you can register web routes for your application. These | routes are loaded by the RouteServiceProvider within a group which | contains the "web" middleware group. Now create something great! | */

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', 'LandingController@index')->name('landing');
Route::get('/landing', 'LandingController@index')->name('landing.page');

Auth::routes(['register' => false]);

Route::get('/verify-ba/{token}', 'Dinkes\Main\PerizinanController@provBaVerify')->name('admin.main.perizinan.prov.ba-verify');

Route::prefix('admin')->group(function () {
    Route::get('/login', 'Auth\AdminLoginController@showLoginForm')->name('admin.login');
    Route::post('/login', 'Auth\AdminLoginController@login')->name('admin.login.submit')->middleware('throttle:10,1');
    Route::any('/logout', 'Auth\AdminLoginController@logout')->name('admin.logout');
    Route::get('/switch-database', 'Auth\AdminLoginController@switchDatabase')->name('admin.switch.db');
    Route::get('/', function () {
        return redirect()->route('admin.main.assessment.index');
    })->name('admin.dashboard');
    Route::get('/user', 'AdminController@user')->name('admin.user');
    Route::get('/profile', 'AdminController@profile')->name('admin.profile');
    Route::patch('/profile/update/{id}', 'AdminController@profile_update')->name('admin.profile_update');
    Route::put('/profile/password', 'AdminController@profile_password')->name('admin.profile_password');
    Route::get('/activity_log', 'AdminController@activity_log')->name('admin.activity_log');

    Route::get('/admin_account', 'AdminController@admin_account')->name('admin.admin_account');
    Route::get('/admin_account/create', 'AdminController@admin_create')->name('admin.admin_create');
    Route::post('/admin_account/store', 'AdminController@admin_store')->name('admin.admin_store');
    Route::get('/admin_account/{id}', 'AdminController@admin_edit')->name('admin.admin_edit');
    Route::delete('/admin_account/delete/{id}', 'AdminController@admin_delete')->name('admin.admin_delete');
    Route::put('/admin_account/update/{id}', 'AdminController@admin_update')->name('admin.admin_update');
    Route::patch('/admin_account/reset/{id}', 'AdminController@admin_reset')->name('admin.admin_reset');
    Route::post('/admin_account/blokir/{id}', 'AdminController@blokir')->name('admin.admin_blokir');
    Route::post('/admin_account/unblokir/{id}', 'AdminController@unblokir')->name('admin.admin_unblokir');
    Route::resource('role', 'RoleController', ["as" => "admin"]);
    Route::resource('permission', 'PermissionController', ["as" => "admin"]);    //    Route::get('/what-is-my-ip', function () {
//        return request()->ip();
//    });
    //  DINKES

    // Master
    Route::prefix('master')->group(function () {
        // Category
        Route::prefix('category')->group(function () {
            Route::get('/', 'Dinkes\Master\CategoryController@index')->name('admin.master.category.index');
            Route::get('/create', 'Dinkes\Master\CategoryController@CreateKategori')->name('admin.master.category.create');
            Route::post('/store', 'Dinkes\Master\CategoryController@StoreKategori')->name('admin.master.category.store');
            Route::get('/{id}', 'Dinkes\Master\CategoryController@EditKategori')->name('admin.master.category.edit');
            Route::patch('/update/{id}', 'Dinkes\Master\CategoryController@UpdateKategori')->name('admin.master.category.update');
            Route::get('/delete/{id}', 'Dinkes\Master\CategoryController@DeleteKategori')->name('admin.master.category.delete');
        });

        // Sub
        Route::prefix('sub_category')->group(function () {
            Route::get('/create', 'Dinkes\Master\CategoryController@CreateSubKategori')->name('admin.master.sub_category.create');
            Route::post('/store', 'Dinkes\Master\CategoryController@StoreSubKategori')->name('admin.master.sub_category.store');
            Route::get('/{id}', 'Dinkes\Master\CategoryController@EditSubKategori')->name('admin.master.sub_category.edit');
            Route::patch('/update/{id}', 'Dinkes\Master\CategoryController@UpdateSubKategori')->name('admin.master.sub_category.update');
            Route::get('/delete/{id}', 'Dinkes\Master\CategoryController@DeleteSubKategori')->name('admin.master.sub_category.delete');
        });

        // Indicator
        Route::prefix('indicator')->group(function () {
            Route::get('/', 'Dinkes\Master\IndicatorController@index')->name('admin.master.indicator.index');
            Route::get('/create', 'Dinkes\Master\IndicatorController@CreateIndicator')->name('admin.master.indicator.create');
            Route::post('/store', 'Dinkes\Master\IndicatorController@StoreIndicator')->name('admin.master.indicator.store');
            Route::get('/{id}', 'Dinkes\Master\IndicatorController@EditIndicator')->name('admin.master.indicator.edit');
            Route::patch('/update/{id}', 'Dinkes\Master\IndicatorController@UpdateIndicator')->name('admin.master.indicator.update');
            Route::get('/delete/{id}', 'Dinkes\Master\IndicatorController@DeleteIndicator')->name('admin.master.indicator.delete');
        });

        // Category Management
        Route::prefix('category_management')->group(function () {
            Route::get('/', 'Dinkes\Master\CategoryManagementController@index')->name('admin.master.category_management.index');
            Route::get('/create', 'Dinkes\Master\CategoryManagementController@CreateKategori')->name('admin.master.category_management.create');
            Route::post('/store', 'Dinkes\Master\CategoryManagementController@StoreKategori')->name('admin.master.category_management.store');
            Route::get('/{id}', 'Dinkes\Master\CategoryManagementController@EditKategori')->name('admin.master.category_management.edit');
            Route::patch('/update/{id}', 'Dinkes\Master\CategoryManagementController@UpdateKategori')->name('admin.master.category_management.update');
            Route::get('/delete/{id}', 'Dinkes\Master\CategoryManagementController@DeleteKategori')->name('admin.master.category_management.delete');
        });

        // Sub Category Management
        Route::prefix('sub_category_management')->group(function () {
            Route::get('/create', 'Dinkes\Master\CategoryManagementController@CreateSubKategori')->name('admin.master.sub_category_management.create');
            Route::post('/store', 'Dinkes\Master\CategoryManagementController@StoreSubKategori')->name('admin.master.sub_category_management.store');
            Route::get('/{id}', 'Dinkes\Master\CategoryManagementController@EditSubKategori')->name('admin.master.sub_category_management.edit');
            Route::patch('/update/{id}', 'Dinkes\Master\CategoryManagementController@UpdateSubKategori')->name('admin.master.sub_category_management.update');
            Route::get('/delete/{id}', 'Dinkes\Master\CategoryManagementController@DeleteSubKategori')->name('admin.master.sub_category_management.delete');
        });

        // Indicator
        Route::prefix('indicator_management')->group(function () {
            Route::get('/', 'Dinkes\Master\IndicatorManagementController@index')->name('admin.master.indicator_management.index');
            Route::get('/create', 'Dinkes\Master\IndicatorManagementController@CreateIndicator')->name('admin.master.indicator_management.create');
            Route::post('/store', 'Dinkes\Master\IndicatorManagementController@StoreIndicator')->name('admin.master.indicator_management.store');
            Route::get('/{id}', 'Dinkes\Master\IndicatorManagementController@EditIndicator')->name('admin.master.indicator_management.edit');
            Route::patch('/update/{id}', 'Dinkes\Master\IndicatorManagementController@UpdateIndicator')->name('admin.master.indicator_management.update');
            Route::get('/delete/{id}', 'Dinkes\Master\IndicatorManagementController@DeleteIndicator')->name('admin.master.indicator_management.delete');
        });
    });

    Route::prefix('main')->group(function () {
        // Assessment
        Route::prefix('assessment')->group(function () {
            Route::get('/', 'Dinkes\Main\AssessmentController@index')->name('admin.main.assessment.index');
            Route::get('/generate-all-report', 'Dinkes\Main\AssessmentController@generateAllReport')->name('admin.main.assessment.generate');
            Route::get('/report/{id}', 'Dinkes\Main\AssessmentController@report')->name('admin.main.assessment.report');
            Route::get('/report-download/{id}', 'Dinkes\Main\AssessmentController@reportDownload')->name('admin.main.assessment.report-download');
            Route::get('/report-word/{id}', 'Dinkes\Main\AssessmentController@exportWord')->name('admin.main.assessment.report-word');
            Route::patch('/report/store/{id}', 'Dinkes\Main\AssessmentController@StoreReport')->name('admin.main.assessment.report.store');
            Route::get('/create', 'Dinkes\Main\AssessmentController@CreateAssessment')->name('admin.main.assessment.create');
            Route::post('/store', 'Dinkes\Main\AssessmentController@StoreAssessment')->name('admin.main.assessment.store');
            Route::post('/generate-all', 'Dinkes\Main\AssessmentController@GenerateAllAssessment')->name('admin.main.assessment.generate_all');
            Route::get('/{id}', 'Dinkes\Main\AssessmentController@EditAssessment')->name('admin.main.assessment.edit');
            Route::patch('/update/{id}', 'Dinkes\Main\AssessmentController@UpdateAssessment')->name('admin.main.assessment.update');
            Route::get('/delete/{id}', 'Dinkes\Main\AssessmentController@DeleteAssessment')->name('admin.main.assessment.delete');
            Route::get('/status/{id}', 'Dinkes\Main\AssessmentController@openStatusAssessment')->name('admin.main.assessment.status');
            Route::post('/import-excel/{id}', 'Dinkes\Main\AssessmentController@importExcel')->name('admin.main.assessment.import-excel');
        });

        Route::prefix('sub_assessment')->group(function () {
            Route::get('/{id}', 'Dinkes\Main\SubAssessmentController@index')->name('admin.main.sub_assessment.index');
        });

        // Perizinan
        Route::prefix('perizinan')->group(function () {
            Route::get('/', 'Dinkes\Main\PerizinanController@index')->name('admin.main.perizinan.index');
            Route::get('/identity/edit', 'Dinkes\Main\PerizinanController@editIdentity')->name('admin.main.perizinan.identity.edit');
            Route::post('/identity', 'Dinkes\Main\PerizinanController@storeIdentity')->name('admin.main.perizinan.identity.store');
            Route::get('/self-assessment/{identityId}', 'Dinkes\Main\PerizinanController@selfAssessment')->name('admin.main.perizinan.self-assessment');
            Route::get('/self-assessment/{identityId}/instrumen-2', 'Dinkes\Main\PerizinanController@selfAssessmentInstrument2')->name('admin.main.perizinan.self-assessment.instrumen2.view');
            Route::post('/self-assessment/{identityId}/instrumen-1', 'Dinkes\Main\PerizinanController@storeInstrument1')->name('admin.main.perizinan.self-assessment.instrumen1.store');
            Route::post('/self-assessment/{identityId}/instrumen-2', 'Dinkes\Main\PerizinanController@storeInstrument2')->name('admin.main.perizinan.self-assessment.instrumen2.store');
            Route::get('/self-assessment/{identityId}/instrumen-3', 'Dinkes\Main\PerizinanController@selfAssessmentInstrument3')->name('admin.main.perizinan.self-assessment.instrumen3.view');
            Route::post('/self-assessment/{identityId}/instrumen-3', 'Dinkes\Main\PerizinanController@storeInstrument3')->name('admin.main.perizinan.self-assessment.instrumen3.store');
            Route::get('/self-assessment/{identityId}/instrumen-4', 'Dinkes\Main\PerizinanController@selfAssessmentInstrument4')->name('admin.main.perizinan.self-assessment.instrumen4.view');
            Route::post('/self-assessment/{identityId}/instrumen-4', 'Dinkes\Main\PerizinanController@storeInstrument4')->name('admin.main.perizinan.self-assessment.instrumen4.store');
            Route::get('/self-assessment/{identityId}/instrumen-5', 'Dinkes\Main\PerizinanController@selfAssessmentInstrument5')->name('admin.main.perizinan.self-assessment.instrumen5.view');
            Route::post('/self-assessment/{identityId}/instrumen-5', 'Dinkes\Main\PerizinanController@storeInstrument5')->name('admin.main.perizinan.self-assessment.instrumen5.store');
            Route::get('/self-assessment/{identityId}/instrumen-6', 'Dinkes\Main\PerizinanController@selfAssessmentInstrument6')->name('admin.main.perizinan.self-assessment.instrumen6.view');
            Route::post('/self-assessment/{identityId}/instrumen-6', 'Dinkes\Main\PerizinanController@storeInstrument6')->name('admin.main.perizinan.self-assessment.instrumen6.store');
            Route::get('/self-assessment/{identityId}/kelengkapan-dokumen', 'Dinkes\Main\PerizinanController@kelengkapanDokumenView')->name('admin.main.perizinan.kelengkapan.view');
            Route::post('/self-assessment/{identityId}/kelengkapan-dokumen', 'Dinkes\Main\PerizinanController@kelengkapanDokumenStore')->name('admin.main.perizinan.kelengkapan.store');
            Route::get('/self-assessment/{identityId}/kelengkapan-dokumen/download/{docNum}', 'Dinkes\Main\PerizinanController@kelengkapanDokumenDownload')->name('admin.main.perizinan.kelengkapan.download');
            Route::get('/self-assessment/{identityId}/kelengkapan-dokumen/lihat/{docNum}', 'Dinkes\Main\PerizinanController@kelengkapanDokumenInline')->name('admin.main.perizinan.kelengkapan.inline');
            Route::get('/kab/identitas/{identityId}', 'Dinkes\Main\PerizinanController@kabDetail')->name('admin.main.perizinan.kab.detail');
            Route::post('/kab/identitas/{identityId}/tandai-lengkap', 'Dinkes\Main\PerizinanController@kabKelengkapanTandaiLengkap')->name('admin.main.perizinan.kab.tandai-lengkap');
            Route::post('/kab/identitas/{identityId}/kembalikan', 'Dinkes\Main\PerizinanController@kabKelengkapanKembalikan')->name('admin.main.perizinan.kab.kembalikan');
            Route::post('/kab/identitas/{identityId}/checklist-dokumen', 'Dinkes\Main\PerizinanController@kabKelengkapanChecklistStore')->name('admin.main.perizinan.kab.checklist.store');
            Route::post('/kab/identitas/{identityId}/surat-permohonan', 'Dinkes\Main\PerizinanController@kabSuratPermohonanStore')->name('admin.main.perizinan.kab.surat.store');
            Route::get('/kab/identitas/{identityId}/surat-permohonan/download', 'Dinkes\Main\PerizinanController@kabSuratPermohonanDownload')->name('admin.main.perizinan.kab.surat.download');
            Route::get('/kab/identitas/{identityId}/surat-permohonan/lihat', 'Dinkes\Main\PerizinanController@kabSuratPermohonanInline')->name('admin.main.perizinan.kab.surat.inline');
            Route::post('/kab/surat-prov-notif-ack', 'Dinkes\Main\PerizinanController@kabSuratProvNotifAck')->name('admin.main.perizinan.kab.surat-prov-notif-ack');
            Route::get('/prov/surat-permohonan/{identityId}', 'Dinkes\Main\PerizinanController@provSuratPermohonanDetail')->name('admin.main.perizinan.prov.surat.detail');
            Route::post('/prov/surat-permohonan/{identityId}/approve', 'Dinkes\Main\PerizinanController@provSuratPermohonanApprove')->name('admin.main.perizinan.prov.surat.approve');
            
            Route::get('/prov/identitas/{identityId}/validasi-instrumen', 'Dinkes\Main\PerizinanController@provValidationIndex')->name('admin.main.perizinan.prov.validate.index');
            Route::get('/prov/identitas/{identityId}/validasi-instrumen/{instrumenNo}', 'Dinkes\Main\PerizinanController@provValidationView')->name('admin.main.perizinan.prov.validate.view');
            Route::post('/prov/identitas/{identityId}/validasi-instrumen/{instrumenNo}', 'Dinkes\Main\PerizinanController@provValidationStore')->name('admin.main.perizinan.prov.validate.store');
            Route::post('/prov/identitas/{identityId}/validasi-instrumen/{instrumenNo}/ajax-store', 'Dinkes\Main\PerizinanController@provValidationStoreAjax')->name('admin.main.perizinan.prov.validate.store.ajax');
            Route::get('/prov/identitas/{identityId}/validasi-instrumen/{instrumenNo}/poll', 'Dinkes\Main\PerizinanController@provValidationPoll')->name('admin.main.perizinan.prov.validate.poll');
            Route::post('/prov/identitas/{identityId}/validasi-assessors', 'Dinkes\Main\PerizinanController@provValidationAssessorsStore')->name('admin.main.perizinan.prov.validate.assessors.store');

            Route::get('/prov/identitas/{identityId}/rtl', 'Dinkes\Main\PerizinanController@provRtlView')->name('admin.main.perizinan.prov.rtl.view');
            Route::post('/prov/identitas/{identityId}/rtl', 'Dinkes\Main\PerizinanController@provRtlStore')->name('admin.main.perizinan.prov.rtl.store');

            Route::get('/prov/identitas/{identityId}/ba-preview', 'Dinkes\Main\PerizinanController@provBaPreviewView')->name('admin.main.perizinan.prov.ba-preview.view');
            Route::get('/prov/identitas/{identityId}/ba-manual', 'Dinkes\Main\PerizinanController@provBaManualView')->name('admin.main.perizinan.prov.ba-manual.view');
            Route::get('/prov/identitas/{identityId}/ba-pdf', 'Dinkes\Main\PerizinanController@provBaPdf')->name('admin.main.perizinan.prov.ba-pdf');
            Route::post('/prov/identitas/{identityId}/ba-approve', 'Dinkes\Main\PerizinanController@provBaApprove')->name('admin.main.perizinan.prov.ba-approve');
            Route::post('/prov/identitas/{identityId}/ba-publish', 'Dinkes\Main\PerizinanController@provBaPublish')->name('admin.main.perizinan.prov.ba-publish');
            Route::post('/prov/identitas/{identityId}/ba-method', 'Dinkes\Main\PerizinanController@provBaMethodStore')->name('admin.main.perizinan.prov.ba-method.store');
            Route::post('/prov/identitas/{identityId}/ba-manual-upload', 'Dinkes\Main\PerizinanController@provBaManualUpload')->name('admin.main.perizinan.prov.ba-manual.upload');
            Route::post('/prov/identitas/{identityId}/ba-manual-delete', 'Dinkes\Main\PerizinanController@provBaManualDelete')->name('admin.main.perizinan.prov.ba-manual.delete');
            Route::get('/prov/identitas/{identityId}/ba-manual-download', 'Dinkes\Main\PerizinanController@provBaManualDownloadFile')->name('admin.main.perizinan.prov.ba-manual.download');

            // RTL Perbaikan
            Route::get('/rtl-perbaikan/{identityId}', 'Dinkes\Main\PerizinanController@rtlPerbaikanView')->name('admin.main.perizinan.rtl-perbaikan.view');
            Route::post('/rtl-perbaikan/{identityId}/upload', 'Dinkes\Main\PerizinanController@rtlPerbaikanUpload')->name('admin.main.perizinan.rtl-perbaikan.upload');
            Route::delete('/rtl-perbaikan/{identityId}/upload/{uploadId}', 'Dinkes\Main\PerizinanController@rtlPerbaikanDelete')->name('admin.main.perizinan.rtl-perbaikan.delete');
            Route::post('/rtl-perbaikan/{identityId}/accept/{uploadId}', 'Dinkes\Main\PerizinanController@rtlPerbaikanAccept')->name('admin.main.perizinan.rtl-perbaikan.accept');
            Route::get('/rtl-perbaikan/{identityId}/download/{uploadId}', 'Dinkes\Main\PerizinanController@rtlPerbaikanDownload')->name('admin.main.perizinan.rtl-perbaikan.download');
            Route::get('/rtl-perbaikan/{identityId}/view-file/{uploadId}', 'Dinkes\Main\PerizinanController@rtlPerbaikanViewFile')->name('admin.main.perizinan.rtl-perbaikan.view-file');

            // Monitoring RTL
            Route::get('/prov/monitoring-rtl', 'Dinkes\Main\PerizinanController@provRtlMonitoringIndex')->name('admin.main.perizinan.prov.monitoring-rtl.index');
            Route::get('/prov/monitoring-rtl/{identityId}', 'Dinkes\Main\PerizinanController@provRtlMonitoringDetail')->name('admin.main.perizinan.prov.monitoring-rtl.detail');

            Route::get('/generate-all-report', 'Dinkes\Main\PerizinanController@generateAllReport')->name('admin.main.perizinan.generate');
            Route::get('/report/{id}', 'Dinkes\Main\PerizinanController@report')->name('admin.main.perizinan.report');
            Route::get('/report-download/{id}', 'Dinkes\Main\PerizinanController@reportDownload')->name('admin.main.perizinan.report-download');
            Route::patch('/report/store/{id}', 'Dinkes\Main\PerizinanController@StoreReport')->name('admin.main.perizinan.report.store');
            Route::get('/create', 'Dinkes\Main\PerizinanController@CreateAssessment')->name('admin.main.perizinan.create');
            Route::post('/store', 'Dinkes\Main\PerizinanController@StoreAssessment')->name('admin.main.perizinan.store');
            Route::get('/{id}', 'Dinkes\Main\PerizinanController@EditAssessment')->name('admin.main.perizinan.edit');
            Route::patch('/update/{id}', 'Dinkes\Main\PerizinanController@UpdateAssessment')->name('admin.main.perizinan.update');
            Route::get('/delete/{id}', 'Dinkes\Main\PerizinanController@DeleteAssessment')->name('admin.main.perizinan.delete');
            Route::get('/status/{id}', 'Dinkes\Main\PerizinanController@openStatusAssessment')->name('admin.main.perizinan.status');
        });

        // Perfomance assessments
        Route::prefix('performance')->group(function () {
            Route::get('/{id}', 'Dinkes\Main\PerformanceController@index')->name('admin.main.performance.index');
            Route::post('/store', 'Dinkes\Main\PerformanceController@StorePerformance')->name('admin.main.performance.store');
            Route::patch('/update/{id}', 'Dinkes\Main\PerformanceController@UpdatePerformance')->name('admin.main.performance.update');
            Route::get('/delete/{id}/{part_id}', 'Dinkes\Main\PerformanceController@DeletePerformance')->name('admin.main.performance.delete');
            Route::get('/download/{id}', 'Dinkes\Main\PerformanceController@download')->name('admin.main.performance.download');
            Route::get('/preview/{id}', 'Dinkes\Main\PerformanceController@preview')->name('admin.main.performance.preview');
            Route::patch('/validation/{id}', 'Dinkes\Main\PerformanceController@validation')->name('admin.main.performance.validation');
            Route::get('/validation/{id}', function ($id) {
                try {
                    $perfId = \Illuminate\Support\Facades\Crypt::decryptString($id);
                    $perf = \App\Dinkes\Performance::find($perfId);
                    if ($perf && $perf->sa_id) {
                        return redirect()->route('admin.main.performance.index', \Illuminate\Support\Facades\Crypt::encryptString($perf->sa_id));
                    }
                } catch (\Throwable $e) {
                }
                return redirect()->route('admin.main.assessment.index');
            });
            Route::get('/export/{id}', 'Dinkes\Main\PerformanceController@export')->name('admin.main.performance.export');
            Route::post('/non-active', 'Dinkes\Main\PerformanceController@nonActive')->name('admin.main.performance.non_active');
        });

        // Management assessments
        Route::prefix('management')->group(function () {
            Route::get('/{id}', 'Dinkes\Main\ManagementController@index')->name('admin.main.management.index');
            Route::post('/store', 'Dinkes\Main\ManagementController@StoreManagement')->name('admin.main.management.store');
            Route::get('/delete/{id}', 'Dinkes\Main\ManagementController@DeleteManagement')->name('admin.main.management.delete');
            Route::get('/download/{id}', 'Dinkes\Main\ManagementController@download')->name('admin.main.management.download');
            Route::get('/preview/{id}', 'Dinkes\Main\ManagementController@preview')->name('admin.main.management.preview');
            Route::patch('/validation/{id}', 'Dinkes\Main\ManagementController@validation')->name('admin.main.management.validation');
            Route::get('/validation/{id}', function ($id) {
                try {
                    $mgmtId = \Illuminate\Support\Facades\Crypt::decryptString($id);
                    $mgmt = \App\Dinkes\Management::find($mgmtId);
                    if ($mgmt && $mgmt->sa_id) {
                        return redirect()->route('admin.main.management.index', \Illuminate\Support\Facades\Crypt::encryptString($mgmt->sa_id));
                    }
                } catch (\Throwable $e) {
                }
                return redirect()->route('admin.main.assessment.index');
            });
            Route::get('/export/{id}', 'Dinkes\Main\ManagementController@export')->name('admin.main.management.export');
            Route::post('/non-active', 'Dinkes\Main\ManagementController@nonActive')->name('admin.main.management.non_active');
        });

        Route::prefix('report')->group(function () {
            Route::get('/', 'Dinkes\Main\ReportController@index')->name('admin.main.report.all');
            Route::get('/validated', 'Dinkes\Main\ReportController@validated')->name('admin.main.report.validated');
            Route::get('/convert', 'Dinkes\Main\ReportController@convertScore')->name('admin.main.report.convert');
            Route::get('/convert-custom', 'Dinkes\Main\ReportController@convertScoreCustom')->name('admin.main.report.convert-custom');
            Route::get('/convert-cirebon', 'Dinkes\Main\ReportController@kabCirebonAllValid')->name('admin.main.report.convert-cirebon');
            Route::get('/status-open', 'Dinkes\Main\ReportController@statusOpen')->name('admin.main.report.status-open');
            Route::get('/rekapitulasi', 'Dinkes\Main\ReportController@rekapitulasi')->name('admin.main.report.rekapitulasi');
        });

        // Recommendation System — save rekomendasi verifikator (Path C)
        Route::prefix('recommendation')->group(function () {
            Route::post('/save', 'Dinkes\Main\RecommendationController@save')->name('admin.main.recommendation.save');
        });

        Route::prefix('dashboard')->group(function () {
            Route::get('/', 'Dinkes\Main\DashboardController@index')->name('admin.main.dashboard.all');
            Route::get('/dinkes', 'Dinkes\Main\DashboardController@indexDinkes')->name('admin.main.dashboard.dinkes');
            Route::get('/prov', 'Dinkes\Main\DashboardController@indexProv')->name('admin.main.dashboard.prov');
            Route::get('/generate-performance', 'Dinkes\Main\DashboardController@generatePerformanceDinkesKabKota')->name('admin.main.dashboard.generate-performance');
            Route::get('/generate-management', 'Dinkes\Main\DashboardController@generateManagementDinkesKabKota')->name('admin.main.dashboard.generate-management');
            Route::get('/generate-new-performance', 'Dinkes\Main\DashboardController@generateNewPerformanceDinkesKabKota')->name('admin.main.dashboard.generate-new-performance');
            Route::get('/generate-new-management', 'Dinkes\Main\DashboardController@generateNewManagementDinkesKabKota')->name('admin.main.dashboard.generate-new-management');
            Route::get('/puskesmas/export', 'Dinkes\Main\DashboardController@exportDashboardPuskesmas')->name('admin.dashboard.puskesmas.export');
            Route::get('/dinkes/export', 'Dinkes\Main\DashboardController@exportDashboardDinkes')->name('admin.dashboard.dinkes.export');
            Route::get('/prov/export', 'Dinkes\Main\DashboardController@exportDashboardProv')->name('admin.dashboard.prov.export');
            Route::get('/consolidated/export', 'Dinkes\Main\DashboardController@exportDashboardConsolidated')->name('admin.dashboard.consolidated.export');
            Route::get('/online-users', 'Dinkes\Main\DashboardController@onlineUsers')->name('admin.main.dashboard.online-users');
        });
    });

    Route::get('/csrf-token', function () {
        return response()->json(['token' => csrf_token()]);
    })->name('admin.csrf.token');
});

Route::get('login/{provider}', 'Auth\LoginController@redirectToProvider')->where(
    'provider',
    'google|github|facebook|twitter'
);
Route::get('login/{provider}/callback', 'Auth\LoginController@handleProviderCallback')->where(
    'provider',
    'google|github|facebook|twitter'
);


// ==== Path C Recommendation Routes (v11) ====
require __DIR__.'/recommendation_routes.php';

