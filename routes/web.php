<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

use App\Livewire\Reports\PatientFilter;
use App\Http\Controllers\PatientsPdfController;
use App\Livewire\Dashboard\Index as DashboardIndex;

use App\Livewire\DentalSurgeries\Index as DentalSurgeriesIndex;
use App\Livewire\DentalSurgeries\Create as DentalSurgeriesCreate;
use App\Livewire\DentalSurgeries\Show as DentalSurgeriesShow;
use App\Livewire\DentalSurgeries\Update as DentalSurgeriesUpdate;

use App\Livewire\Users\Index as UsersIndex;
use App\Livewire\Users\Create as UsersCreate;
use App\Livewire\Users\Update as UsersUpdate;
use App\Livewire\Users\Show as UsersShow;

use App\Livewire\Roles\Index as RolesIndex;
use App\Livewire\Roles\Create as RolesCreate;
use App\Livewire\Roles\Update as RolesUpdate;
use App\Livewire\Roles\Show as RolesShow;

use App\Livewire\Patients\Index as PatientsIndex;
use App\Livewire\Patients\Create as PatientsCreate;
use App\Livewire\Patients\Update as PatientsUpdate;
use App\Livewire\Patients\Show as PatientsShow;
use App\Http\Controllers\PatientPdfController;

use App\Livewire\Triages\Index as TriagesIndex;
use App\Livewire\Triages\Create as TriagesCreate;
use App\Livewire\Triages\Update as TriagesUpdate;
use App\Livewire\Triages\Show as TriagesShow;

use App\Livewire\ClinicalDatas\Index as ClinicalDatasIndex;
use App\Livewire\ClinicalDatas\Create as ClinicalDatasCreate;
use App\Livewire\ClinicalDatas\Update as ClinicalDatasUpdate;
use App\Livewire\ClinicalDatas\Show as ClinicalDatasShow;

use App\Livewire\FamilyHistories\Index as FamilyHistoriesIndex;
use App\Livewire\FamilyHistories\Create as FamilyHistoriesCreate;
use App\Livewire\FamilyHistories\Update as FamilyHistoriesUpdate;
use App\Livewire\FamilyHistories\Show as FamilyHistoriesShow;

// Personal Histories I
use App\Livewire\PersonalHistoriesI\Index as PersonalHistories1Index;
use App\Livewire\PersonalHistoriesI\Create as PersonalHistories1Create;
use App\Livewire\PersonalHistoriesI\Update as PersonalHistories1Update;
use App\Livewire\PersonalHistoriesI\Show as PersonalHistories1Show;

// Personal Histories II
use App\Livewire\PersonalHistoriesII\Index as PersonalHistories2Index;
use App\Livewire\PersonalHistoriesII\Create as PersonalHistories2Create;
use App\Livewire\PersonalHistoriesII\Update as PersonalHistories2Update;
use App\Livewire\PersonalHistoriesII\Show as PersonalHistories2Show;

// Personal Histories III
use App\Livewire\PersonalHistoriesIII\Index as PersonalHistories3Index;
use App\Livewire\PersonalHistoriesIII\Create as PersonalHistories3Create;
use App\Livewire\PersonalHistoriesIII\Update as PersonalHistories3Update;
use App\Livewire\PersonalHistoriesIII\Show as PersonalHistories3Show;

// Personal Histories IV
use App\Livewire\PersonalHistoriesIV\Index as PersonalHistories4Index;
use App\Livewire\PersonalHistoriesIV\Create as PersonalHistories4Create;
use App\Livewire\PersonalHistoriesIV\Update as PersonalHistories4Update;
use App\Livewire\PersonalHistoriesIV\Show as PersonalHistories4Show;

// Personal Histories V
use App\Livewire\PersonalHistoriesV\Index as PersonalHistories5Index;
use App\Livewire\PersonalHistoriesV\Create as PersonalHistories5Create;
use App\Livewire\PersonalHistoriesV\Update as PersonalHistories5Update;
use App\Livewire\PersonalHistoriesV\Show as PersonalHistories5Show;

// ClinicalFinding
use App\Livewire\ClinicalFindings\Index as ClinicalFindingsIndex;
use App\Livewire\ClinicalFindings\Create as ClinicalFindingsCreate;
use App\Livewire\ClinicalFindings\Update as ClinicalFindingsUpdate;
use App\Livewire\ClinicalFindings\Show as ClinicalFindingsShow;

// Tissues
use App\Livewire\Tissues\Index as TissuesIndex;
use App\Livewire\Tissues\Create as TissuesCreate;
use App\Livewire\Tissues\Update as TissuesUpdate;
use App\Livewire\Tissues\Show as TissuesShow;

// Gum and Etiological Factors
use App\Livewire\GumEtiologicalFactors\Index as GumEtiologicalFactorsIndex;
use App\Livewire\GumEtiologicalFactors\Create as GumEtiologicalFactorsCreate;
use App\Livewire\GumEtiologicalFactors\Update as GumEtiologicalFactorsUpdate;
use App\Livewire\GumEtiologicalFactors\Show as GumEtiologicalFactorsShow;

// MandibularDisorders routes
use App\Livewire\MandibularDisorders\Index as MandibularDisordersIndex;
use App\Livewire\MandibularDisorders\Create as MandibularDisordersCreate;
use App\Livewire\MandibularDisorders\Update as MandibularDisordersUpdate;
use App\Livewire\MandibularDisorders\Show as MandibularDisordersShow;

// OcclusalExaminations routes
use App\Livewire\OcclusalExaminations\Index as OcclusalExaminationsIndex;
use App\Livewire\OcclusalExaminations\Create as OcclusalExaminationsCreate;
use App\Livewire\OcclusalExaminations\Update as OcclusalExaminationsUpdate;
use App\Livewire\OcclusalExaminations\Show as OcclusalExaminationsShow;

// OtherRecords routes
use App\Livewire\OtherRecords\Index as OtherRecordsIndex;
use App\Livewire\OtherRecords\Create as OtherRecordsCreate;
use App\Livewire\OtherRecords\Update as OtherRecordsUpdate;
use App\Livewire\OtherRecords\Show as OtherRecordsShow;


// Evaluations routes
use App\Livewire\Evaluations\Index as EvaluationsIndex;
use App\Livewire\Evaluations\Create as EvaluationsCreate;
use App\Livewire\Evaluations\Update as EvaluationsUpdate;
use App\Livewire\Evaluations\Show as EvaluationsShow;

// Evolutions routes
use App\Livewire\Evolutions\Index as EvolutionsIndex;
use App\Livewire\Evolutions\Create as EvolutionsCreate;
use App\Livewire\Evolutions\Update as EvolutionsUpdate;
use App\Livewire\Evolutions\Show as EvolutionsShow;

// RxImages routes
use App\Livewire\RxImages\Index as RxImagesIndex;
use App\Livewire\RxImages\Create as RxImagesCreate;
use App\Livewire\RxImages\Update as RxImagesUpdate;
use App\Livewire\RxImages\Show as RxImagesShow;

// Reports routes
use App\Livewire\Reports\PatientReport;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('dashboard', DashboardIndex::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    // Users routes
    Route::get('/users', UsersIndex::class)->name('users.index')->middleware('can:show users');
    Route::get('/users/create', UsersCreate::class)->name('users.create')->middleware('can:create users');
    Route::get('/users/{user}/edit', UsersUpdate::class)->name('users.edit')->middleware('can:edit users');
    Route::get('/users/{user}', UsersShow::class)->name('users.show')->middleware('can:show users');

    // Roles routes
    Route::get('/roles', RolesIndex::class)->name('roles.index')->middleware('can:show roles');
    Route::get('/roles/create', RolesCreate::class)->name('roles.create')->middleware('can:create roles');
    Route::get('/roles/{role}/edit', RolesUpdate::class)->name('roles.edit')->middleware('can:edit roles');
    Route::get('/roles/{role}', RolesShow::class)->name('roles.show')->middleware('can:show roles');

    // Patients routes
    Route::get('/patients', PatientsIndex::class)->name('patients.index');
    Route::get('/patients/create', PatientsCreate::class)->name('patients.create');
    Route::get('/patients/{patient}/update', PatientsUpdate::class)->name('patients.update');
    Route::get('/patients/{patient}', PatientsShow::class)->name('patients.show');
    Route::get('/patients/{patient}/pdf', PatientPdfController::class)
        ->name('patients.pdf');

    // Triages routes
    Route::get('/triages', TriagesIndex::class)->name('triages.index');
    Route::get('/triages/create', TriagesCreate::class)->name('triages.create');
    Route::get('/triages/{triage}/update', TriagesUpdate::class)->name('triages.update');
    Route::get('/triages/{triage}', TriagesShow::class)->name('triages.show');
    
    // Clinical-datas routes
    Route::get('/clinical-datas', ClinicalDatasIndex::class)->name('clinical-datas.index');
    Route::get('/clinical-datas/create', ClinicalDatasCreate::class)->name('clinical-datas.create');
    Route::get('/clinical-datas/{clinicalData}/update', ClinicalDatasUpdate::class)->name('clinical-datas.update');
    Route::get('/clinical-datas/{clinicalData}', ClinicalDatasShow::class)->name('clinical-datas.show');

    // FamilyHistories routes
    Route::get('/family-histories', FamilyHistoriesIndex::class)->name('family-histories.index');
    Route::get('/family-histories/create', FamilyHistoriesCreate::class)->name('family-histories.create');
    Route::get('/family-histories/{familyHistory}/update', FamilyHistoriesUpdate::class)->name('family-histories.update');
    Route::get('/family-histories/{familyHistory}', FamilyHistoriesShow::class)->name('family-histories.show');

    // Personal Histories I routes
    Route::get('/personal-histories-i', PersonalHistories1Index::class)->name('personal-histories-i.index');
    Route::get('/personal-histories-i/create', PersonalHistories1Create::class)->name('personal-histories-i.create');
    Route::get('/personal-histories-i/{personalHistoryI}/update', PersonalHistories1Update::class)->name('personal-histories-i.update');
    Route::get('/personal-histories-i/{personalHistoryI}', PersonalHistories1Show::class)->name('personal-histories-i.show');

    // Personal Histories II routes
    Route::get('/personal-histories-ii', PersonalHistories2Index::class)->name('personal-histories-ii.index');
    Route::get('/personal-histories-ii/create', PersonalHistories2Create::class)->name('personal-histories-ii.create');
    Route::get('/personal-histories-ii/{personalHistoryII}/update', PersonalHistories2Update::class)->name('personal-histories-ii.update');
    Route::get('/personal-histories-ii/{personalHistoryII}', PersonalHistories2Show::class)->name('personal-histories-ii.show');

    // Personal Histories III routes
    Route::get('/personal-histories-iii', PersonalHistories3Index::class)->name('personal-histories-iii.index');
    Route::get('/personal-histories-iii/create', PersonalHistories3Create::class)->name('personal-histories-iii.create');
    Route::get('/personal-histories-iii/{personalHistoryIII}/update', PersonalHistories3Update::class)->name('personal-histories-iii.update');
    Route::get('/personal-histories-iii/{personalHistoryIII}', PersonalHistories3Show::class)->name('personal-histories-iii.show');

    // Personal Histories IV routes
    Route::get('/personal-histories-iv', PersonalHistories4Index::class)->name('personal-histories-iv.index');
    Route::get('/personal-histories-iv/create', PersonalHistories4Create::class)->name('personal-histories-iv.create');
    Route::get('/personal-histories-iv/{personalHistoryIV}/update', PersonalHistories4Update::class)->name('personal-histories-iv.update');
    Route::get('/personal-histories-iv/{personalHistoryIV}', PersonalHistories4Show::class)->name('personal-histories-iv.show');

    // Personal Histories V routes
    Route::get('/personal-histories-v', PersonalHistories5Index::class)->name('personal-histories-v.index');
    Route::get('/personal-histories-v/create', PersonalHistories5Create::class)->name('personal-histories-v.create');
    Route::get('/personal-histories-v/{personalHistoryV}/update', PersonalHistories5Update::class)->name('personal-histories-v.update');
    Route::get('/personal-histories-v/{personalHistoryV}', PersonalHistories5Show::class)->name('personal-histories-v.show');

    // Clinical Findings routes
    Route::get('/clinical-findings', ClinicalFindingsIndex::class)->name('clinical-findings.index');
    Route::get('/clinical-findings/create', ClinicalFindingsCreate::class)->name('clinical-findings.create');
    Route::get('/clinical-findings/{clinicalFinding}/update', ClinicalFindingsUpdate::class)->name('clinical-findings.update');
    Route::get('/clinical-findings/{clinicalFinding}', ClinicalFindingsShow::class)->name('clinical-findings.show');

    // Tissues routes
    Route::get('/tissues', TissuesIndex::class)->name('tissues.index');
    Route::get('/tissues/create', TissuesCreate::class)->name('tissues.create');
    Route::get('/tissues/{tissue}/update', TissuesUpdate::class)->name('tissues.update');
    Route::get('/tissues/{tissue}', TissuesShow::class)->name('tissues.show');

    //Gum and Etiological Factors
    Route::get('/gum-etiological-factors', GumEtiologicalFactorsIndex::class)->name('gum-etiological-factors.index');
    Route::get('/gum-etiological-factors/create', GumEtiologicalFactorsCreate::class)->name('gum-etiological-factors.create');
    Route::get('/gum-etiological-factors/{gumEtiologicalFactor}/update', GumEtiologicalFactorsUpdate::class)->name('gum-etiological-factors.update');
    Route::get('/gum-etiological-factors/{gumEtiologicalFactor}', GumEtiologicalFactorsShow::class)->name('gum-etiological-factors.show');

    // MandibularDisorders routes
    Route::get('/mandibular-disorders', MandibularDisordersIndex::class)->name('mandibular-disorders.index');
    Route::get('/mandibular-disorders/create', MandibularDisordersCreate::class)->name('mandibular-disorders.create');
    Route::get('/mandibular-disorders/{mandibularDisorder}/update', MandibularDisordersUpdate::class)->name('mandibular-disorders.update');
    Route::get('/mandibular-disorders/{mandibularDisorder}', MandibularDisordersShow::class)->name('mandibular-disorders.show');

    // OcclusalExaminations routes
    Route::get('/occlusal-examinations', OcclusalExaminationsIndex::class)->name('occlusal-examinations.index');
    Route::get('/occlusal-examinations/create', OcclusalExaminationsCreate::class)->name('occlusal-examinations.create');
    Route::get('/occlusal-examinations/{occlusalExamination}/update', OcclusalExaminationsUpdate::class)->name('occlusal-examinations.update');
    Route::get('/occlusal-examinations/{occlusalExamination}', OcclusalExaminationsShow::class)->name('occlusal-examinations.show');

    // OtherRecords routes
    Route::get('/other-records', OtherRecordsIndex::class)->name('other-records.index');
    Route::get('/other-records/create', OtherRecordsCreate::class)->name('other-records.create');
    Route::get('/other-records/{otherRecord}/update', OtherRecordsUpdate::class)->name('other-records.update');
    Route::get('/other-records/{otherRecord}', OtherRecordsShow::class)->name('other-records.show');

// DentalSurgeries routes
    Route::get('/dental-surgeries', DentalSurgeriesIndex::class)->name('dental-surgeries.index');
    Route::get('/dental-surgeries/create', DentalSurgeriesCreate::class)->name('dental-surgeries.create');
    Route::get('/dental-surgeries/{dentalSurgery}', DentalSurgeriesShow::class)->name('dental-surgeries.show');
    Route::get('/dental-surgeries/{dentalSurgery}/update', DentalSurgeriesUpdate::class)->name('dental-surgeries.update');

    // Evaluations routes
    Route::get('/evaluations', EvaluationsIndex::class)->name('evaluations.index');
    Route::get('/evaluations/create/{dental_surgery_id?}', EvaluationsCreate::class)->name('evaluations.create');
    Route::get('/evaluations/{evaluation}/update/{evalNumber?}', EvaluationsUpdate::class)->name('evaluations.update');
    Route::get('/evaluations/{evaluation}', EvaluationsShow::class)->name('evaluations.show');

    // Evolutions routes
    Route::get('/evolutions', EvolutionsIndex::class)->name('evolutions.index');
    Route::get('/evolutions/create', EvolutionsCreate::class)->name('evolutions.create');
    Route::get('/evolutions/{evolution}/update', EvolutionsUpdate::class)->name('evolutions.update');
    Route::get('/evolutions/{evolution}', EvolutionsShow::class)->name('evolutions.show');

    // RxImages routes
    Route::get('/rx-images', RxImagesIndex::class)->name('rx-images.index');
    Route::get('/rx-images/create', RxImagesCreate::class)->name('rx-images.create');
    Route::get('/rx-images/{rxImage}', RxImagesShow::class)->name('rx-images.show');
    Route::get('/rx-images/{rxImage}/update', RxImagesUpdate::class)->name('rx-images.update');

    // Periodontograms routes
    Route::get('/periodontograms', \App\Livewire\Periodontograms\Index::class)->name('periodontograms.index');
    Route::get('/periodontograms/create', \App\Livewire\Periodontograms\Create::class)->name('periodontograms.create');
    Route::get('/periodontograms/{periodontogram_id}', \App\Livewire\Periodontograms\Show::class)->name('periodontograms.show');
    Route::get('/periodontograms/{periodontogram_id}/update', \App\Livewire\Periodontograms\Update::class)->name('periodontograms.update');

    // PlaqueControls routes
    Route::get('/plaque-controls', \App\Livewire\PlaqueControls\Index::class)->name('plaque-controls.index');
    Route::get('/plaque-controls/create', \App\Livewire\PlaqueControls\Create::class)->name('plaque-controls.create');
    Route::get('/plaque-controls/{plaqueControlId}', \App\Livewire\PlaqueControls\Show::class)->name('plaque-controls.show');
    Route::get('/plaque-controls/{plaqueControlId}/update', \App\Livewire\PlaqueControls\Update::class)->name('plaque-controls.update');

// Reports routes
Route::get('/reports', \App\Livewire\Reports\ReportIndex::class)->name('reports.index');
Route::get('/reports/patients', PatientReport::class)->name('reports.patients');

Route::get('/reports/patients-filter', PatientFilter::class)->name('reports.patients-filter');
Route::get('/reports/patients-generate', [PatientsPdfController::class, 'generatePdf'])->name('reports.patients-generate');

// Periodontal Report routes
Route::get('/reports/periodontal', \App\Livewire\Reports\PeriodontalReportIndex::class)->name('reports.periodontal.index');
Route::get('/reports/periodontal/{patient}', \App\Livewire\Reports\PeriodontalReportShow::class)->name('reports.periodontal.show');
Route::get('/reports/periodontal/{patient}/pdf', [\App\Http\Controllers\PeriodontalPdfController::class, 'generatePdf'])->name('reports.periodontal.pdf');
    
});

require __DIR__.'/auth.php';