<?php

namespace App\Services\Security\GuestBook\Visitor;

use App\Models\FileStorage;
use App\Models\Security\GuestBook\SCRVisitor;
use App\Models\Security\GuestBook\SCRVisitorCard;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateSCRVisitorService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = SCRVisitor::find($dto['visitor_id']);

        if (isset($dto['photo_in_id'])){
            if ($model->photo_in_id != null){
                FileStorage::find($model->photo_in_id)->update(['is_used' => false]);
            }
            
            FileStorage::find($dto['photo_in_id'])->update(['is_used' => true]);
        }

        if (isset($dto['photo_out_id'])){
            if ($model->photo_out_id != null){
                FileStorage::find($model->photo_out_id)->update(['is_used' => false]);
            }
            
            FileStorage::find($dto['photo_out_id'])->update(['is_used' => true]);
        }

        $model->visitor_card_id = $dto['visitor_card_id'] ?? $model->visitor_card_id;
        $model->photo_in_id = $dto['photo_in_id'] ?? $model->photo_in_id;
        $model->photo_out_id = $dto['photo_out_id'] ?? $model->photo_out_id;
        $model->guest_identity_card_id = $dto['guest_identity_card_id'] ?? $model->guest_identity_card_id;
        $model->guest_name = $dto['guest_name'] ?? $model->guest_name;
        $model->phone_number = $dto['phone_number'] ?? $model->phone_number;
        $model->company = $dto['company'] ?? $model->company;
        $model->meeting_with = $dto['meeting_with'] ?? $model->meeting_with;
        $model->division = $dto['division'] ?? $model->division;
        $model->purpose = $dto['purpose'] ?? $model->purpose;
        $model->appointment = $dto['appointment'] ?? $model->appointment;
        $model->visitor_card_number = $dto['visitor_card_number'] ?? $model->visitor_card_number;
        $model->visit_date = $dto['visit_date'] ?? $model->visit_date;
        $model->check_in_at = $dto['check_in_at'] ?? $model->check_in_at;
        $model->check_in_by = $dto['check_in_by'] ?? $model->check_in_by;
        $model->check_out_at = $dto['check_out_at'] ?? $model->check_out_at;
        $model->check_out_by = $dto['check_out_by'] ?? $model->check_out_by;
        $model->status = $dto['status'] ?? $model->status;
        $model->notes = $dto['notes'] ?? $model->notes;

        $this->validateVersion($model, $dto['version']);
        $this->prepareAuditUpdate($model);

        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Visitor successfully updated.';
    }

    public function prepare($dto)
    {
        $dto['visitor_id'] = $this->findIdByUuid(SCRVisitor::query(), $dto['visitor_uuid']);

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

    public function rules($dto)
    {
        return [
            'visitor_id' => ['nullable', 'integer', new ExistsId(new SCRVisitor)],
            'visitor_uuid' => ['nullable', new ExistsUuid(new SCRVisitor)],

            'visitor_card_id' => ['nullable', 'integer', new ExistsId(new SCRVisitorCard)],
            'visitor_card_uuid' => ['nullable', new ExistsUuid(new SCRVisitorCard)],

            'photo_in_id' => ['nullable', 'integer', new ExistsId(new FileStorage)],
            'photo_in_uuid' => ['nullable', new ExistsUuid(new FileStorage)],

            'photo_out_id' => ['nullable', 'integer', new ExistsId(new FileStorage)],
            'photo_out_uuid' => ['nullable', new ExistsUuid(new FileStorage)],

            'guest_identity_card_id' => ['nullable', 'integer', new ExistsId(new FileStorage)],
            'guest_identity_card_uuid' => ['nullable' , 'uuid', new ExistsUuid(new FileStorage)],

            'guest_name' => ['nullable'],
            'phone_number' => ['nullable'],
            'company' => ['nullable'],
            'meeting_with' => ['nullable'],
            'division' => ['nullable'],
            'purpose' => ['nullable'],
            'appointment' => ['nullable'],
            'visitor_card_number' => ['nullable'],
            'visit_date' => ['nullable'],
            'check_in_at' => ['nullable'],
            'check_in_by' => ['nullable'],
            'check_out_at' => ['nullable'],
            'check_out_by' => ['nullable'],
            'status' => ['nullable'],
            'notes' => ['nullable'],
            'timezone' => ['nullable']
        ];
    }
}