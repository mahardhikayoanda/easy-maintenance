<?php

use Illuminate\Support\Facades\Route;

Route::prefix('incident-report')->group(function () {
    Route::get('grid', [\App\Http\Controllers\Web\Security\Incident\SCRIncidentReportController::class, 'grid'])->name('security.incident.grid');
    Route::get('get-area-location', [\App\Http\Controllers\Web\Security\Incident\SCRIncidentReportController::class, 'getAreaLocation'])->name('security.incident.area-location');
    Route::get('get-area', [\App\Http\Controllers\Web\Security\Incident\SCRIncidentReportController::class, 'getArea'])->name('security.incident.area');
    Route::get('{scr_incident_report_uuid}/detail', [\App\Http\Controllers\Web\Security\Incident\SCRIncidentReportController::class, 'detail'])->name('security.incident.detail');
    Route::get('{scr_incident_report_uuid}/download-pdf', [\App\Http\Controllers\Web\Security\Incident\SCRIncidentReportController::class, 'downloadPDF']);
    Route::delete('{scr_incident_report_uuid}', [\App\Http\Controllers\Web\Security\Incident\SCRIncidentReportController::class, 'destroy'])->name('security.incident.delete');
    Route::put('{scr_incident_report_uuid}/approve', [\App\Http\Controllers\Web\Security\Incident\SCRIncidentReportController::class, 'approve'])->name('security.incident.approve');
    Route::get('', [\App\Http\Controllers\Web\Security\Incident\SCRIncidentReportController::class, 'index'])->name('security.incident.index');
});