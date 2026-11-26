<?php

namespace App\Services\Security\GuestBook\Visitor;

use App\Models\Security\GuestBook\SCRVisitor;
use App\Models\Site;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;

class GetSCRVisitorService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'updated_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'desc';

        $model = SCRVisitor::orderBy($dto['sort_by'], $dto['sort_type']);

        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        if (isset($dto['search_param']) and $dto['search_param'] != null) {
            $model->where('guest_name','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('phone_number','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('company','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('meeting_with','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('purpose','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('appointment','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('visitor_card_number','ILIKE','%'.$dto['search_param'].'%');
        }

        if (isset($dto['site_uuid'])) {
            $model->whereHas('visitorCard.site', function ($q) use ($dto) {
                $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
                $q->where('site_id', $site_id);
            });
        }

        if (isset($dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $model->whereHas('visitorCard.site', function ($q) use ($dto) {
                $q->whereIn('site_id', $dto['site_id_in']);
            });
        }

        if (isset($dto['visitor_status']) and $dto['visitor_status'] != '') {
            $model->where('status', $dto['visitor_status']);
        }

        if (isset($dto['visitor_date_range'])) {
            $date = explode(' to ', $dto['visitor_date_range']);

            if (!isset($date[1])) {
                $model->where(function ($q) use ($dto,$date) {
                    $date1 = Carbon::parse($date[0])->format('Y-m-d');
                    $q->whereDate('visit_date',  $date1);
                });
            }else  {
                $model->where(function ($q) use ($dto,$date) {
                    $date1 = Carbon::parse($date[0])->format('Y-m-d');
                    $q->whereDate('visit_date','>=',  $date1);
                });
                $model->where(function ($q) use ($dto,$date) {
                    $date2 = Carbon::parse($date[1])->format('Y-m-d');
                    $q->whereDate('visit_date','<=',  $date2);
                });
            }
        }

        if (isset($dto['visitor_uuid']) and $dto['visitor_uuid'] != '') {
            $model->where('uuid', $dto['visitor_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = 'Visitor successfully fetched.';
        $this->results['data'] = $data;
    }
}
