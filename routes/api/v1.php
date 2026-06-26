<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\AnonymizationKeyController;
use App\Http\Controllers\Api\V1\AssessmentDraftController;
use App\Http\Controllers\Api\V1\AssessmentExportController;
use App\Http\Controllers\Api\V1\AssessmentInputController;
use App\Http\Controllers\Api\V1\AssessmentProfileController;
use App\Http\Controllers\Api\V1\BackgroundCheckDraftController;
use App\Http\Controllers\Api\V1\BackgroundCheckExportController;
use App\Http\Controllers\Api\V1\CaseFileController;
use App\Http\Controllers\Api\V1\ResearchRunController;
use App\Http\Controllers\Api\V1\ResearchSourceController;
use App\Http\Controllers\Api\V1\ResearchSubjectController;
use App\Http\Middleware\EnsureInternalApiAccess;
use App\Http\Middleware\EnsureInternalApiRole;
use Illuminate\Support\Facades\Route;

Route::middleware([EnsureInternalApiAccess::class, EnsureInternalApiRole::class, 'throttle:api'])->group(function (): void {
    Route::get('/cases', [CaseFileController::class, 'index']);
    Route::post('/cases', [CaseFileController::class, 'store']);
    Route::get('/cases/{caseFile}', [CaseFileController::class, 'show']);
    Route::get('/cases/{caseFile}/anonymization-key', [AnonymizationKeyController::class, 'index']);
    Route::post('/cases/{caseFile}/anonymization-key', [AnonymizationKeyController::class, 'store']);

    Route::post('/cases/{caseFile}/assessment-inputs', [AssessmentInputController::class, 'store']);
    Route::get('/cases/{caseFile}/assessment/profiles', [AssessmentProfileController::class, 'index']);
    Route::post('/cases/{caseFile}/assessment/profiles/normalize', [AssessmentProfileController::class, 'store']);
    Route::post('/cases/{caseFile}/assessment/generate', [AssessmentDraftController::class, 'store']);
    Route::get('/cases/{caseFile}/assessment/draft', [AssessmentDraftController::class, 'show']);
    Route::post('/cases/{caseFile}/assessment/exports', [AssessmentExportController::class, 'store']);
    Route::get('/cases/{caseFile}/assessment/exports/{reportExport}/download', [AssessmentExportController::class, 'download']);

    Route::get('/cases/{caseFile}/research-subject', [ResearchSubjectController::class, 'show']);
    Route::post('/cases/{caseFile}/research-subject', [ResearchSubjectController::class, 'store']);
    Route::post('/cases/{caseFile}/research/search', [ResearchRunController::class, 'store']);
    Route::get('/cases/{caseFile}/research/sources', [ResearchSourceController::class, 'index']);
    Route::post('/cases/{caseFile}/research/sources', [ResearchSourceController::class, 'store']);
    Route::post('/cases/{caseFile}/background-check/generate', [BackgroundCheckDraftController::class, 'store']);
    Route::post('/cases/{caseFile}/background-check/exports', [BackgroundCheckExportController::class, 'store']);
    Route::get('/cases/{caseFile}/background-check/exports/{backgroundCheckExport}/download', [BackgroundCheckExportController::class, 'download']);
});
