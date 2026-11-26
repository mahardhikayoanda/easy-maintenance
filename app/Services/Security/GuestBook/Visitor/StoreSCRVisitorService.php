<?php
namespace App\Services\Security\GuestBook\Visitor;

use App\Models\FileStorage;
use App\Models\Security\GuestBook\SCRVisitor;
use App\Models\Security\GuestBook\SCRVisitorCard;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreSCRVisitorService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        if (isset($dto['photo_in_id']) and $dto['photo_in_id'] != ''){
            FileStorage::find($dto['photo_in_id'])->update(['is_used' => true]);
        }

        if (isset($dto['photo_out_id']) and $dto['photo_out_id'] != ''){
            FileStorage::find($dto['photo_out_id'])->update(['is_used' => true]);
        }

        $model = new SCRVisitor;

        $model->visitor_card_id = $dto['visitor_card_id'];
        $model->photo_in_id = $dto['photo_in_id'] ?? null;
        $model->photo_out_id = $dto['photo_out_id'] ?? null;
        $model->guest_identity_card_id = $dto['guest_identity_card_id'];
        $model->guest_name = $dto['guest_name'];
        $model->phone_number = $dto['phone_number'];
        $model->company = $dto['company'];
        $model->meeting_with = $dto['meeting_with'];
        $model->division = $dto['division'];
        $model->purpose = $dto['purpose'];
        $model->appointment = $dto['appointment'];
        $model->visitor_card_number = $dto['visitor_card_number'];
        $model->visit_date = $dto['visit_date'];
        $model->check_in_at = $dto['check_in_at'];
        $model->check_in_by = $dto['check_in_by'];
        $model->check_out_at = $dto['check_out_at'] ?? null;
        $model->check_out_by = $dto['check_out_by'] ?? null;
        $model->status = $dto['status'];
        $model->notes = $dto['notes'] ?? null;
        $model->status = $dto['status'];
        $model->timezone = $dto['timezone'];

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['message'] = "Visitor successfully stored";
        $this->results['data'] = $model;
    }

    public function prepare ($dto) {
        if (isset($dto['visitor_card_uuid'])) {
            $dto['visitor_card_id'] = $this->findIdByUuid(SCRVisitorCard::query(), $dto['visitor_card_uuid']);
        }

        if (isset($dto['photo_in_uuid'])) {
            $dto['photo_in_id'] = $this->findIdByUuid(FileStorage::query(), $dto['photo_in_uuid']);
        }

        if (isset($dto['photo_out_uuid'])) {
            $dto['photo_out_id'] = $this->findIdByUuid(FileStorage::query(), $dto['photo_out_uuid']);
        }

        if (isset($dto['guest_identity_card_uuid'])) {
            $dto['guest_identity_card_id'] = $this->findIdByUuid(FileStorage::query(), $dto['guest_identity_card_uuid']);
        }

        return $dto;
    }

    public function rules ($dto) {
        return [
            'visitor_card_id' => ['nullable', 'integer', new ExistsId(new SCRVisitorCard)],
            'visitor_card_uuid' => ['required_without:visitor_card_id', new ExistsUuid(new SCRVisitorCard)],

            'photo_in_id' => ['nullable', 'integer', new ExistsId(new FileStorage)],
            'photo_in_uuid' => ['nullable', new ExistsUuid(new FileStorage)],

            'photo_out_id' => ['nullable', 'integer', new ExistsId(new FileStorage)],
            'photo_out_uuid' => ['nullable', new ExistsUuid(new FileStorage)],

            'guest_identity_card_id' => ['nullable', 'integer', new ExistsId(new FileStorage)],
            'guest_identity_card_uuid' => ['required_without:guest_identity_card_id' , 'uuid', new ExistsUuid(new FileStorage)],

            'guest_name' => ['required'],
            'phone_number' => ['required'],
            'company' => ['required'],
            'meeting_with' => ['required'],
            'division' => ['required'],
            'purpose' => ['required'],
            'appointment' => ['required'],
            'visitor_card_number' => ['required'],
            'visit_date' => ['required'],
            'check_in_at' => ['required'],
            'check_in_by' => ['required'],
            'check_out_at' => ['nullable'],
            'check_out_by' => ['nullable'],
            'status' => ['nullable'],
            'notes' => ['nullable'],
            'timezone' => ['nullable']
        ];
    }

}
