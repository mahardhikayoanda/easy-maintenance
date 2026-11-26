<?php

use Illuminate\Support\Facades\Route;

Route::prefix('incident-report')->group(function () {
    Route::get('grid', [\App\Http\Controllers\Web\Housekeeping\Incident\HSKIncidentReportController::class, 'grid'])->name('housekeeping.incident.grid');
    Route::get('get-area-location', [\App\Http\Controllers\Web\Housekeeping\Incident\HSKIncidentReportController::class, 'getAreaLocation'])->name('housekeeping.incident.area-location');
    Route::get('get-area', [\App\Http\Controllers\Web\Housekeeping\Incident\HSKIncidentReportController::class, 'getArea'])->name('housekeeping.incident.area');
    Route::get('{hsk_incident_report_uuid}/detail', [\App\Http\Controllers\Web\Housekeeping\Incident\HSKIncidentReportController::class, 'detail'])->name('housekeeping.incident.detail');
    Route::get('{hsk_incident_report_uuid}/download-pdf', [\App\Http\Controllers\Web\Housekeeping\Incident\HSKIncidentReportController::class, 'downloadPDF']);
    Route::delete('{hsk_incident_report_uuid}', [\App\Http\Controllers\Web\Housekeeping\Incident\HSKIncidentReportController::class, 'destroy'])->name('housekeeping.incident.delete');
    Route::put('{hsk_incident_report_uuid}/approve', [\App\Http\Controllers\Web\Housekeeping\Incident\HSKIncidentReportController::class, 'approve'])->name('housekeeping.incident.approve');
    Route::get('', [\App\Http\Controllers\Web\Housekeeping\Incident\HSKIncidentReportController::class, 'index'])->name('housekeeping.incident.index');
});