<?php

use Illuminate\Support\Facades\Route;

Route::prefix('incident-report')->group(function () {
    Route::get('{scr_incident_report_uuid}/detail', [App\Http\Controllers\Api\Security\Incident\SCRIncidentReportController::class, 'getIncidentReportDetail']);
    Route::post('', [App\Http\Controllers\Api\Security\Incident\SCRIncidentReportController::class, 'createIncidentReport']);
    Route::put('{scr_incident_report_uuid}/approve', [App\Http\Controllers\Api\Security\Incident\SCRIncidentReportController::class, 'approveIncidentReport']);
    Route::get('', [App\Http\Controllers\Api\Security\Incident\SCRIncidentReportController::class, 'getIncidentReport']);
});