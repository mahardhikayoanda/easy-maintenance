<?php
namespace App\Services\ReportService;

use App\Models\MaintenanceAsset;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;

class GetTechnicianPerformance extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $this->results['data'] = [
            'schedule' => [
                'baru' => $schedule_baru = $this->countSchedule($dto,1,1),
                'berjalan' => $schedule_berjalan = $this->countSchedule($dto,1,2),
                'approval' => $schedule_approval = $this->countSchedule($dto,1,3),
                'tunda' => $schedule_tunda = $this->countSchedule($dto,1,4),
                'selesai' =>$schedule_selesai =  $this->countSchedule($dto,1,5),
                'total' => $schedule_baru + $schedule_berjalan + $schedule_approval + $schedule_tunda + $schedule_selesai,
                'total_lama_pengerjaan' => $this->totalLamaPengerjaan($dto,1)
            ],
            'complaint' => [
                'baru' => $complaint_baru = $this->countSchedule($dto,2,1),
                'berjalan' => $complaint_berjalan =  $this->countSchedule($dto,2,2),
                'approval' => $complaint_approval =  $this->countSchedule($dto,2,3),
                'tunda' => $complaint_tunda =  $this->countSchedule($dto,2,4),
                'selesai' => $complaint_selesai =  $this->countSchedule($dto,2,5),
                'total' => $complaint_baru + $complaint_berjalan + $complaint_approval + $complaint_tunda + $complaint_selesai,
                'total_lama_pengerjaan' => $this->totalLamaPengerjaan($dto,2)
            ]
        ];
    }

    private function totalLamaPengerjaan ($dto,$maintenance_type_id) {
        $schedules = $this->getSchedule($dto,$maintenance_type_id,5)->get();

        $total_lama_pengerjaan = $schedules->map(function ($item) {
            return floor(Carbon::parse($item->start_at)->diffInMinutes(Carbon::parse($item->finish_at)));
        });

        return $total_lama_pengerjaan->sum();
    }

    private function getSchedule ($dto,$maintenance_type_id,$status) {
        if (in_array($status, [3,4,5])){
            $assets = MaintenanceAsset::whereHas('technicianOnAssetMaintenance', function ($q) use ($dto){
                $q->where('technician_id', $dto['technician_id']);
            });
        } else {
            $assets = MaintenanceAsset::where('deleted_at',null);
        }
        
        return $assets
        // ->where('technician_id',  $dto['technician_id'])
        ->whereHas('maintenanceSchedule', function ($q) use ($maintenance_type_id,$status, $dto) {
            $q->where('maintenance_type_id', $maintenance_type_id)
            ->where('status',$status)
            ->where('deleted_at',null);

            if (in_array($status, [1,2])){
                $q->whereHas('technicianWhoInChargeOfMaintenance', function ($i) use ($dto) {
                    $i->where('technician_id', $dto['technician_id']);
                });
            }

            if (isset($dto['maintenance_date_range'])) {
                $date = explode(' to ', $dto['maintenance_date_range']);

                if (!isset($date[1])) {
                        $q->where(function ($q) use ($dto,$date) {
                            $date1 = $date[0];
                            $q->where(function($q) use ($date1) {
                                $q->where('datetime',">=",  $date1)->where('datetime','<', $date1+86400);
                            });
                            if (isset($dto['null_datetime'])) {
                                $q->orWhere('datetime', null);
                            }
                        });


                }else  {
                    $q->where(function ($q) use ($dto,$date) {
                        $date1 = $date[0];
                        $q->where('datetime','>=',  $date1);
                        if (isset($dto['null_datetime'])) {
                            $q->orWhere('datetime', null);
                        }
                    });
                    $q->where(function ($q) use ($dto,$date) {
                        $date2 = $date[1];
                        $q->where('datetime','<',  $date2+86400);
                        if (isset($dto['null_datetime'])) {
                            $q->orWhere('datetime', null);
                        }
                    });
                }
            }

        });
    }

    private function countSchedule ($dto,$maintenance_type_id,$status) {
        $result =  $this->getSchedule($dto,$maintenance_type_id,$status);
        return $result->count();
    }

    public function prepare ($dto) {
        $dto['technician_id'] = $this->findIdByUuid(User::query(), $dto['technician_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'technician_uuid' => ['required','uuid', new ExistsUuid('users')],
        ];
    }

}
