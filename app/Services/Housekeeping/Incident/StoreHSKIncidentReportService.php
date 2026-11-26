<?php
namespace App\Services\Housekeeping\Incident;

use App\Jobs\SendWA;
use App\Models\FileStorage;
use App\Models\Housekeeping\Incident\HSKIncidentReport;
use App\Models\Housekeeping\Incident\HSKIncidentReportImage;
use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreHSKIncidentReportService extends DefaultService implements ServiceInterface {

    public function process ($dto) {

        $dto = $this->prepare($dto);

        $incident_report = new HSKIncidentReport;

        $incident_report->housekeeper_id = $dto['housekeeper_id'];
        $incident_report->manager_id = $dto['manager_id'] ?? null;
        $incident_report->hsk_md_area_id = $dto['hsk_md_area_id'];
        $incident_report->hsk_md_area_location_id = $dto['hsk_md_area_location_id'];

        $incident_report->datetime = $dto['datetime'];
        $incident_report->incident = $dto['incident'];
        $incident_report->caused = $dto['caused'];
        $incident_report->source_of_problem = $dto['source_of_problem'];
        $incident_report->follow_up = $dto['follow_up'];
        $incident_report->remark = $dto['remark'];

        $this->prepareAuditActive($incident_report);
        $this->prepareAuditInsert($incident_report);

        $incident_report->save();

        foreach ($dto['incident_report_images'] as $image_uuid) {
            $image_id = $this->findIdByUuid(FileStorage::query(), $image_uuid);

            FileStorage::find($image_id)->update([
                'is_used' => true
            ]);

            $incident_report_image = new HSKIncidentReportImage;

            $incident_report_image->hsk_incident_report_id = $incident_report->id;
            $incident_report_image->photo_id = $image_id;

            $this->prepareAuditActive($incident_report_image);
            $this->prepareAuditInsert($incident_report_image);
            $incident_report_image->save();

        }

        // $this->sendNotification($dto);

        $this->results['message'] = 'Incident Report Successfully Stored';
        $this->results['data'] = $incident_report;
    }

    public function sendNotification ($dto) {
        $area = Area::find($dto['hsk_md_area_id']);
        $list_site_admin = app('ListSiteAdmin')->execute([
            'site_uuid' => $area->site->uuid
        ])['data'];

        foreach ($list_site_admin as $row) {
            $can_receive_notification = app('CheckIfUserCanReceiveNotification')->execute([
                'user_uuid' => $row->admin->uuid,
                'site_uuid' => $area->site->uuid
            ])['data'];

            if (isset($row->admin) and $can_receive_notification) {
                SendWA::dispatch([
                    'phone_number' => $row->admin->phone_number,
                    'message' => "Laporan Kejadian Baru, ".$area->name.", ".carbon_parse((int) $dto['datetime'])->addHours(7)->format('d/m/Y H:i:s').".
                    Segera Periksa."
                ]);

            }
        }

        $list_site_manager = app('GetHSKSiteManagerService')->execute([
            'site_uuid' => $area->site->uuid
        ])['data'];

        foreach ($list_site_manager as $row) {
            $can_receive_notification = app('CheckIfUserCanReceiveNotification')->execute([
                'user_uuid' => $row->manager->uuid,
                'site_uuid' => $area->site->uuid
            ])['data'];

            if (isset($row->manager) and $can_receive_notification) {
                SendWA::dispatch([
                    'phone_number' => $row->manager->phone_number,
                    'message' => "Laporan Kejadian Baru, ".$area->name.", ".carbon_parse((int) $dto['datetime'])->addHours(7)->format('d/m/Y H:i:s').".
                    Segera Periksa."
                ]);

            }
        }

    }

    public function rules ($dto) {
        return [
            'housekeeper_uuid' => ['required', 'uuid', new ExistsUuid(new User)],
            'hsk_md_area_uuid' => ['required', 'uuid', new ExistsUuid(new Area)],
            'hsk_md_area_location_uuid' => ['required', 'uuid', new ExistsUuid(new AreaLocation)],

            'datetime' => ['required','numeric'],
            'incident' => ['nullable'],
            'caused' => ['nullable'],
            'source_of_problem' => ['nullable'],
            'follow_up' => ['nullable'],
            'remark' => ['nullable'],

            'incident_report_images' => ['required','array'],
            'incident_report_images.*' => ['required', 'uuid', new ExistsUuid(new FileStorage)],
        ];
    }

    public function prepare ($dto) {
        $dto['housekeeper_id'] = $this->findIdByUuid(User::query(), $dto['housekeeper_uuid']);
        $dto['hsk_md_area_id'] = $this->findIdByUuid(Area::query(), $dto['hsk_md_area_uuid']);
        $dto['hsk_md_area_location_id'] = $this->findIdByUuid(AreaLocation::query(), $dto['hsk_md_area_location_uuid']);

        return $dto;
    }

}
