<?php
namespace App\Services\Security\Complaint\Complaint;

use App\Models\Security\Complaint\SCRComplaint;
use App\Models\Security\MasterData\Area as SCRArea;
use App\Models\Security\MasterData\AreaLocation as SCRAreaLocation;
use App\Models\Site;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetSCRComplaintService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'datetime';
        $dto['sort_type'] = $dto['sort_type'] ?? 'asc';

        // $model = SCRComplaint::where('deleted_at',null)->with('area','areaLocation', 'manager')
        $model = SCRComplaint::where('deleted_at',null)->with(['area','areaLocation.site', 'manager', 'image'])
        ->orderBy($dto['sort_by'] ,$dto['sort_type']);

        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('complaint_number','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('applicant_name','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('applicant_phone_number','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('problem_detail','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('applicant_phone_number','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $model->whereHas('area.areaLocation.site', function ($q) use ($dto) {
                $q->whereIn('site_id', $dto['site_id_in']);
            });
        }

        if (isset($dto['site_uuid'])) {
            $model->whereHas('area.areaLocation.site', function ($q) use ($dto) {
                $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
                $q->where('site_id', $site_id);
            });
        }

        if (array_key_exists('status', $dto) && $dto['status'] !== '' && $dto['status'] !== null) {
            $status_arr = explode(',', $dto['status']);
            $model->whereIn('status', $status_arr);
        }

        if (array_key_exists('source', $dto) && $dto['source'] !== '' && $dto['source'] !== null) {
            $model->where('source', (int) $dto['source']);
        }

        if (isset($dto['manager_uuid'])) {
            $manager_id = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
            $model->where('manager_id', $manager_id);
        }

        if (isset($dto['area_uuid'])) {
            $area_id = $this->findIdByUuid(SCRArea::class, $dto['area_uuid']);
            $model->where('area_id', $area_id);
        }

        if (isset($dto['area_location_uuid'])) {
            $area_location_id = $this->findIdByUuid(SCRAreaLocation::class, $dto['area_location_uuid']);
            $model->where('area_location_id', $area_location_id);
        }

        if (isset($dto['complaint_date_range'])) {
            $date = explode(' to ', $dto['complaint_date_range']);

            if (!isset($date[1])) {
                    $model->where(function ($q) use ($dto,$date) {
                        $date1 = $date[0];
                        $q->where(function($q) use ($date1) {
                            $q->where('datetime',">=",  $date1)->where('datetime','<', $date1+86400);
                        });
                    });


            }else  {
                $model->where(function ($q) use ($dto,$date) {
                    $date1 = $date[0];
                    $q->where('datetime','>=',  $date1);
                });
                $model->where(function ($q) use ($dto,$date) {
                    $date2 = $date[1];
                    $q->where('datetime','<',  $date2+86400);
                });
            }
        }

        if (isset($dto['complaint_uuid']) and $dto['complaint_uuid'] != '') {
            $model->where( 'uuid', $dto['complaint_uuid'] );
            $data = $model->first();
        } else {

            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = "Security Complaint successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
