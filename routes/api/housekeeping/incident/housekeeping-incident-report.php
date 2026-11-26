<?php

use Illuminate\Support\Facades\Route;

Route::prefix('incident-report')->group(function () {
    Route::get('{hsk_incident_report_uuid}/detail', [App\Http\Controllers\Api\Housekeeping\Incident\HSKIncidentReportController::class, 'getIncidentReportDetail']);
    Route::post('', [App\Http\Controllers\Api\Housekeeping\Incident\HSKIncidentReportController::class, 'createIncidentReport']);
    Route::put('{hsk_incident_report_uuid}/approve', [App\Http\Controllers\Api\Housekeeping\Incident\HSKIncidentReportController::class, 'approveIncidentReport']);
    Route::get('', [App\Http\Controllers\Api\Housekeeping\Incident\HSKIncidentReportController::class, 'getIncidentReport']);
});