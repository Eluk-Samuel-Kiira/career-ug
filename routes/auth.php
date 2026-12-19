<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Home\{ DashboardController };
use App\Http\Controllers\Jobs\{ JobsController };
use App\Http\Controllers\Auth\{ AuthController };


// Protected Routes - Both roles go to same dashboard, role determines content
Route::middleware(['auth.web'])->group(function () {
    // Dashboard - Single dashboard for both roles
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/application/send', [AuthController::class, 'sendApplication'])->name('application.send');
    
    // Role-specific routes (optional - if you need separate pages)
    Route::get('/employer/dashboard', [DashboardController::class, 'employerDashboard'])->name('employer.dashboard');
    Route::get('/seeker/dashboard', [DashboardController::class, 'seekerDashboard'])->name('seeker.dashboard');

    
});

use App\Http\Controllers\Home\{ ProfileController, CvController, AlertPreferenceController };

Route::middleware(['auth.web'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'uploadAvatar'])->name('profile.avatar');
});

Route::middleware(['auth.web'])->group(function () {
    Route::get('/profile/cv', [CvController::class, 'edit'])->name('cv.edit');
    Route::post('/profile/cv/upload', [CvController::class, 'upload'])->name('cv.upload');
    Route::get('/profile/cv/download-pdf', [CvController::class, 'downloadPdf'])
        ->name('cv.download-pdf');

    Route::post('/cv/delete', [CvController::class, 'delete'])->name('cv.delete');
});


Route::middleware(['auth.web'])->prefix('cv')->name('cv.')->group(function () {
    Route::get('/download', [\App\Http\Controllers\Home\CvDownloadController::class, 'download'])->name('download');

    // Academic documents
    Route::post('/academic-documents/upload',    [\App\Http\Controllers\Home\AcademicDocumentsController::class, 'upload'])->name('academic.upload');
    Route::delete('/academic-documents',         [\App\Http\Controllers\Home\AcademicDocumentsController::class, 'destroy'])->name('academic.destroy');
    Route::get('/academic-documents/download',   [\App\Http\Controllers\Home\AcademicDocumentsController::class, 'download'])->name('academic.download');
});

Route::middleware(['auth.web'])->group(function () {
    // Alert Preferences
    Route::get('/alert-preferences', [AlertPreferenceController::class, 'edit'])->name('alert.preferences');
    Route::post('/alert-preferences/update', [AlertPreferenceController::class, 'update'])->name('alert.preferences.update');

});

use App\Http\Controllers\Home\CvReviewController;

Route::middleware(['auth.web'])->prefix('cv-review')->group(function () {
    Route::get('/',               [CvReviewController::class, 'index'])->name('cv-review.index');
    Route::get('/new',            [CvReviewController::class, 'create'])->name('cv-review.create');
    Route::get('/my',             [CvReviewController::class, 'myRequests'])->name('cv-review.my');
    Route::get('/search-jobs',   [CvReviewController::class, 'searchJobs'])->name('cv-review.search-jobs');
    Route::post('/',              [CvReviewController::class, 'store'])->name('cv-review.store');

    // ── Rewrite sub-routes (must come BEFORE /{uuid}) ──
    Route::post('/{uuid}/kick', [CvReviewController::class, 'kick'])->name('kick'); 
    Route::get('/{uuid}/status',                     [CvReviewController::class, 'status'])->name('cv-review.status');
    Route::post('/{uuid}/run-ai-review',             [CvReviewController::class, 'runAiReview'])->name('cv-review.run-ai-review');  // ← ADD
    Route::get('/{uuid}/rewrite',                    [CvReviewController::class, 'showRewrite'])->name('cv-review.rewrite.show');
    Route::post('/{uuid}/rewrite/regenerate',        [CvReviewController::class, 'regenerateRewrite'])->name('cv-review.rewrite.regenerate');
    Route::post('/{uuid}/rewrite/save',              [CvReviewController::class, 'saveRewrite'])->name('cv-review.rewrite.save');
    Route::post('/{uuid}/rewrite/reset',             [CvReviewController::class, 'resetRewrite'])->name('cv-review.rewrite.reset');
    Route::post('/{uuid}/rewrite/promote-original',  [CvReviewController::class, 'promoteRewriteOriginal'])->name('cv-review.rewrite.promote-original');
    Route::post('/{uuid}/rewrite/complete',          [CvReviewController::class, 'completeRewrite'])->name('cv-review.rewrite.complete');
    Route::get('/{uuid}/rewrite/download',           [CvReviewController::class, 'downloadRewrite'])->name('cv-review.rewrite.download');

    // ── Wildcard LAST ──
    Route::get('/{uuid}',         [CvReviewController::class, 'show'])->name('cv-review.show');
    Route::post('/{uuid}/answers',[CvReviewController::class, 'submitAnswers'])->name('cv-review.answers');
    Route::post('/{uuid}/pay',    [CvReviewController::class, 'pay'])->name('cv-review.pay');
    Route::post('/{uuid}/revision', [CvReviewController::class, 'requestRevision'])->name('cv-review.revision');
    Route::delete('/{uuid}',      [CvReviewController::class, 'destroy'])->name('cv-review.destroy');
});



use App\Http\Controllers\Employer\{ AtsController, EmployerProfileController, ComplianceController, JobSubmissionController };

Route::middleware(['auth.web'])->prefix('employer')->name('employer.')->group(function () {
    Route::get('/profile',           [EmployerProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile',          [EmployerProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/logo',     [EmployerProfileController::class, 'uploadLogo'])->name('profile.logo.upload');
    Route::delete('/profile/logo',   [EmployerProfileController::class, 'deleteLogo'])->name('profile.logo.delete');
});



Route::middleware(['auth.web'])->prefix('employer')->name('employer.')->group(function () {

    Route::get('/compliance',              [ComplianceController::class, 'index'])->name('compliance.index');
    Route::post('/compliance/{type}',      [ComplianceController::class, 'upload'])->name('compliance.upload');
    Route::delete('/compliance/{type}',    [ComplianceController::class, 'destroy'])->name('compliance.destroy');
    Route::post('/compliance/submit',      [ComplianceController::class, 'submit'])->name('compliance.submit');
});



Route::middleware(['auth.web'])->prefix('employer')->name('employer.')->group(function () {

    // Job Submissions
    Route::get('/jobs',                 [JobSubmissionController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/new',             [JobSubmissionController::class, 'create'])->name('jobs.create');
    Route::post('/jobs',                [JobSubmissionController::class, 'store'])->name('jobs.store');
    Route::get('/jobs/{uuid}',          [JobSubmissionController::class, 'show'])->name('jobs.show');
    Route::post('/jobs/{uuid}/payment', [JobSubmissionController::class, 'recordPayment'])->name('jobs.payment');
    Route::post('/jobs/{uuid}/cancel',  [JobSubmissionController::class, 'cancel'])->name('jobs.cancel');
    Route::delete('/jobs/{uuid}',       [JobSubmissionController::class, 'destroy'])->name('jobs.destroy');
});


Route::middleware(['auth.web'])->prefix('employer')->name('employer.')->group(function () {

    Route::post('/jobs/{slug}/applicants/screen', [AtsController::class, 'screen'])->name('ats.screen');
    Route::get('/jobs/ats/batches/{uuid}',        [AtsController::class, 'batchStatus'])->name('ats.batch-status');
    Route::get('/jobs/{slug}/applicants',         [AtsController::class, 'index'])->name('ats.index');
    Route::get('/jobs/{slug}/applicants/data',    [AtsController::class, 'data'])->name('ats.data');
    Route::get('/jobs/{slug}/applicants/export',  [AtsController::class, 'export'])->name('ats.export');
    Route::post('/jobs/{slug}/applicants/bulk',   [AtsController::class, 'bulk'])->name('ats.bulk');
    Route::get('/jobs/{slug}/applicants/{id}',    [AtsController::class, 'show'])->name('ats.show');
    Route::put('/jobs/{slug}/applicants/{id}',    [AtsController::class, 'update'])->name('ats.update');
    Route::get('/jobs/{slug}/applicants/{id}/cv', [AtsController::class, 'downloadCv'])->name('ats.download-cv');
});


use App\Http\Controllers\Employer\{ AnalyticsController, HiringController };

Route::middleware(['auth.web'])->prefix('employer')->name('employer.')->group(function () {

    Route::get('/analytics',      [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/analytics/data', [AnalyticsController::class, 'data'])->name('analytics.data');
});


Route::middleware(['auth.web'])->prefix('employer')->name('employer.')->group(function () {

    Route::prefix('cv-filter')->name('cv-filter.')->group(function () {
        Route::get('/',           [\App\Http\Controllers\Employer\CvFilterController::class, 'index'])->name('index');
        Route::get('/data',       [\App\Http\Controllers\Employer\CvFilterController::class, 'data'])->name('data');
        Route::get('/{id}',       [\App\Http\Controllers\Employer\CvFilterController::class, 'show'])->name('show');
        Route::get('/{id}/cv',    [\App\Http\Controllers\Employer\CvFilterController::class, 'viewCv'])->name('cv');
    });
});


Route::middleware(['auth.web'])->prefix('letters')->name('letters.')->group(function () {
    // ── List / create ─────────────────────────────────────────
    Route::get('/',               [\App\Http\Controllers\Seeker\LetterController::class, 'index'])->name('index');
    Route::get('/create',         [\App\Http\Controllers\Seeker\LetterController::class, 'create'])->name('create');
    Route::post('/',              [\App\Http\Controllers\Seeker\LetterController::class, 'store'])->name('store');
    Route::get('/search-jobs',    [\App\Http\Controllers\Seeker\LetterController::class, 'searchJobs'])->name('search-jobs');

    // ── Specific {uuid} sub-routes (BEFORE the wildcard) ──────
    Route::get('/{uuid}/status',     [\App\Http\Controllers\Seeker\LetterController::class, 'status'])->name('status');
    Route::get('/{uuid}/download',   [\App\Http\Controllers\Seeker\LetterController::class, 'download'])->name('download');
    Route::post('/{uuid}/pay',       [\App\Http\Controllers\Seeker\LetterController::class, 'pay'])->name('pay');
    Route::post('/{uuid}/update',    [\App\Http\Controllers\Seeker\LetterController::class, 'updateInputs'])->name('update');
    Route::post('/{uuid}/regenerate',[\App\Http\Controllers\Seeker\LetterController::class, 'regenerate'])->name('regenerate');
    Route::post('/{uuid}/save-edited',  [\App\Http\Controllers\Seeker\LetterController::class, 'saveEdited'])->name('save-edited');
    Route::post('/{uuid}/reset-edited', [\App\Http\Controllers\Seeker\LetterController::class, 'resetEdited'])->name('reset-edited');

    // ── Wildcard LAST ─────────────────────────────────────────
    Route::get('/{uuid}',         [\App\Http\Controllers\Seeker\LetterController::class, 'show'])->name('show');
    Route::delete('/{uuid}',      [\App\Http\Controllers\Seeker\LetterController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth.web'])->prefix('employer/hiring')->name('employer.hiring.')->group(function () {
    Route::get('/',              [HiringController::class, 'index'])->name('index');
    Route::get('/create',        [HiringController::class, 'create'])->name('create');
    Route::get('/my-job-posts',  [HiringController::class, 'myJobPosts'])->name('my-job-posts'); 
    Route::post('/',             [HiringController::class, 'store'])->name('store');
    Route::get('/{uuid}',        [HiringController::class, 'show'])->name('show');
    Route::get('/{uuid}/status', [HiringController::class, 'status'])->name('status');
    Route::get('/{uuid}/results',[HiringController::class, 'results'])->name('results');
    Route::get('/{uuid}/export', [HiringController::class, 'export'])->name('export');
    Route::delete('/{uuid}',     [HiringController::class, 'destroy'])->name('destroy');
});


Route::middleware(['auth.web'])->prefix('auto-apply')->name('auto-apply.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Seeker\AutoApplyController::class, 'index'])->name('index');
});

Route::middleware(['auth.web'])->prefix('subscription')->name('subscription.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Seeker\SubscriptionController::class, 'index'])->name('index');
    Route::get('/stats', [\App\Http\Controllers\Seeker\SubscriptionController::class, 'stats'])->name('stats');
});

Route::middleware(['auth.web'])->prefix('alerts/log')->name('alert.log.')->group(function () {
    Route::get('/',     [\App\Http\Controllers\Seeker\AlertLogController::class, 'index'])->name('index');
    Route::get('/data', [\App\Http\Controllers\Seeker\AlertLogController::class, 'data'])->name('data');
});

Route::middleware(['auth.web'])->prefix('auto-apply')->name('auto-apply.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Seeker\AutoApplyController::class, 'index'])->name('index');
    Route::post('/subscribe', [\App\Http\Controllers\Seeker\AutoApplyController::class, 'subscribe'])->name('subscribe');
    Route::post('/check-status', [\App\Http\Controllers\Seeker\AutoApplyController::class, 'checkStatus'])->name('check-status');
});



use App\Http\Controllers\Home\MyJobsController;

Route::middleware(['auth.web'])->prefix('my-jobs')->name('my-jobs.')->group(function () {
    Route::get('/',           [MyJobsController::class, 'index'])->name('index');         // redirects to category
    Route::get('/category',   [MyJobsController::class, 'byCategory'])->name('category');
    Route::get('/skills',     [MyJobsController::class, 'bySkills'])->name('skills');
    Route::get('/data',       [MyJobsController::class, 'data'])->name('data');
});
