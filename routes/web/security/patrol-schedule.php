<?php

use Illuminate\Support\Facades\Route;

Route::prefix('patrol-schedule')->group(function () {
  // Delete by date range
  Route::get('get-delete-count-by-date-range', [App\Http\Controllers\Web\Security\Patrol\PatrolScheduleController::class, 'getDeleteCountByDateRange'])->name('patrol-schedule.get-delete-count-by-date-range');
  Route::delete('delete-by-date-range', [App\Http\Controllers\Web\Security\Patrol\PatrolScheduleController::class, 'deleteByDateRange'])->name('patrol-schedule.delete-by-date-range');

  Route::get('download-list-patrol-pdf', [App\Http\Controllers\Web\Security\Patrol\PatrolScheduleController::class, 'downloadListPatrolPDF'])->name('patrol-schedule.download-list-patrol-pdf');
  Route::get('', [App\Http\Controllers\Web\Security\Patrol\PatrolScheduleController::class, 'index'])->name('security.patrol-schedule.index');
  Route::get('create', [App\Http\Controllers\Web\Security\Patrol\PatrolScheduleController::class, 'create'])->name('security.patrol-schedule.create');
  Route::post('', [App\Http\Controllers\Web\Security\Patrol\PatrolScheduleController::class, 'store'])->name('security.patrol-schedule.store');
  Route::get('grid', [App\Http\Controllers\Web\Security\Patrol\PatrolScheduleController::class, 'grid'])->name('security.patrol-schedule.grid');
  Route::get('{uuid}', [App\Http\Controllers\Web\Security\Patrol\PatrolScheduleController::class, 'show'])->name('security.patrol-schedule.show');
  Route::get('{uuid}/edit', [App\Http\Controllers\Web\Security\Patrol\PatrolScheduleController::class, 'edit'])->name('security.patrol-schedule.edit');
  Route::get('{uuid}/approval', [App\Http\Controllers\Web\Security\Patrol\PatrolScheduleController::class, 'approval'])->name('security.patrol-schedule.approval');
  Route::put('{uuid}/approve-reject', [App\Http\Controllers\Web\Security\Patrol\PatrolScheduleController::class, 'approveOrReject'])->name('security.patrol-schedule.approve-reject');
  Route::put('{uuid}', [App\Http\Controllers\Web\Security\Patrol\PatrolScheduleController::class, 'update'])->name('security.patrol-schedule.update');
  Route::delete('{uuid}', [App\Http\Controllers\Web\Security\Patrol\PatrolScheduleController::class, 'destroy'])->name('security.patrol-schedule.destroy');
  

  // Multiple approve and reject
  Route::get('{patrol_schedule_uuid}/patrol-area-detail/list', [App\Http\Controllers\Web\Security\Patrol\PatrolAreaDetailController::class, 'list']);
  Route::put('{patrol_schedule_uuid}/patrol-area-detail/approve-multiple', [App\Http\Controllers\Web\Security\Patrol\PatrolAreaDetailController::class, 'multipleApprovePatrolSchedule'])->name('security.patrol-area-detail.approve-multiple');
  Route::put('{patrol_schedule_uuid}/patrol-area-detail/reject-multiple', [App\Http\Controllers\Web\Security\Patrol\PatrolAreaDetailController::class, 'rejectMultiple'])->name('security.patrol-area-detail.reject-multiple');
  
  // Patrol Area Detail Routes
  Route::get('{uuid}/patrol-area-detail', [App\Http\Controllers\Web\Security\Patrol\PatrolAreaDetailController::class, 'listPatrolAreaHistory'])->name('security.patrol-area-detail.list');
  Route::get('{uuid}/patrol-area-detail/grid', [App\Http\Controllers\Web\Security\Patrol\PatrolAreaDetailController::class, 'grid'])->name('security.patrol-area-detail.grid');
  Route::get('{uuid}/patrol-area-detail/{patrol_area_uuid?}', [App\Http\Controllers\Web\Security\Patrol\PatrolAreaDetailController::class, 'index'])->name('security.patrol-area-detail');

  // Download
  Route::get('{uuid}/patrol-area-detail/{patrol_area_uuid?}/download-pdf', [App\Http\Controllers\Web\Security\Patrol\PatrolAreaDetailController::class, 'downloadPDF'])->name('patrol-schedule.download-pdf');
  Route::get('{uuid}/patrol-area-detail/{patrol_area_uuid?}/download-excel', [App\Http\Controllers\Web\Security\Patrol\PatrolAreaDetailController::class, 'downloadExcel'])->name('patrol-schedule.download-excel');
});

Route::prefix('patrol-area-detail')->group(function () {
  Route::get('{patrol_area_uuid}/activities', [App\Http\Controllers\Web\Security\Patrol\PatrolAreaDetailController::class, 'getActivities']);
});