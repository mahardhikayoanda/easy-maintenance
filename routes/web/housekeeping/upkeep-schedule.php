<?php

use Illuminate\Support\Facades\Route;

Route::prefix('upkeep-schedule')->group(function () {
  // Delete by date range
  Route::get('get-delete-count-by-date-range', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepScheduleController::class, 'getDeleteCountByDateRange'])->name('upkeep-schedule.get-delete-count-by-date-range');
  Route::delete('delete-by-date-range', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepScheduleController::class, 'deleteByDateRange'])->name('upkeep-schedule.delete-by-date-range');
  Route::get('download-list-upkeep-pdf', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepScheduleController::class, 'downloadListUpkeepPDF'])->name('upkeep-schedule.download-list-upkeep-pdf');
  Route::get('', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepScheduleController::class, 'index'])->name('housekeeping.upkeep-schedule.index');
  Route::get('create', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepScheduleController::class, 'create'])->name('housekeeping.upkeep-schedule.create');
  Route::post('', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepScheduleController::class, 'store'])->name('housekeeping.upkeep-schedule.store');
  Route::get('grid', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepScheduleController::class, 'grid'])->name('housekeeping.upkeep-schedule.grid');
  Route::get('{uuid}', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepScheduleController::class, 'show'])->name('housekeeping.upkeep-schedule.show');
  Route::get('{uuid}/edit', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepScheduleController::class, 'edit'])->name('housekeeping.upkeep-schedule.edit');
  Route::get('{uuid}/approval', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepScheduleController::class, 'approval'])->name('housekeeping.upkeep-schedule.approval');
  Route::put('{uuid}/approve-reject', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepScheduleController::class, 'approveOrReject'])->name('housekeeping.upkeep-schedule.approve-reject');
  Route::put('{uuid}', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepScheduleController::class, 'update'])->name('housekeeping.upkeep-schedule.update');
  Route::delete('{uuid}', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepScheduleController::class, 'destroy'])->name('housekeeping.upkeep-schedule.destroy');

  // Download
  Route::get('{uuid}/upkeep-area-detail/{upkeep_area_uuid?}/download-pdf', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepAreaDetailController::class, 'downloadPDF'])->name('housekeeping.upkeep-area-detail.download-pdf');
  Route::get('{uuid}/upkeep-area-detail/{upkeep_area_uuid?}/download-excel', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepAreaDetailController::class, 'downloadExcel'])->name('housekeeping.upkeep-area-detail.download-excel');
  
  // Upkeep Area Detail Routes
  Route::get('{uuid}/upkeep-area-detail', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepAreaDetailController::class, 'listUpkeepAreaHistory'])->name('housekeeping.upkeep-area-detail.list');
  Route::get('{uuid}/upkeep-area-detail/grid', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepAreaDetailController::class, 'grid'])->name('housekeeping.upkeep-area-detail.grid');
  Route::get('{upkeep_schedule_uuid}/upkeep-area-detail/list', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepAreaDetailController::class, 'list']);
  Route::put('{upkeep_schedule_uuid}/upkeep-area-detail/approve-multiple', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepAreaDetailController::class, 'multipleApproveUpkeepSchedule'])->name('housekeeping.upkeep-area-detail.approve-multiple');
  Route::put('{upkeep_schedule_uuid}/upkeep-area-detail/reject-multiple', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepAreaDetailController::class, 'rejectMultiple'])->name('housekeeping.upkeep-area-detail.reject-multiple');
  Route::get('{uuid}/upkeep-area-detail/{upkeep_area_uuid?}', [App\Http\Controllers\Web\Housekeeping\Upkeep\UpkeepAreaDetailController::class, 'index'])->name('housekeeping.upkeep-area-detail');
});

