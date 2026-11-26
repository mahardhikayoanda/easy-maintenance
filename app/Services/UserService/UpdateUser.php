<?php
namespace App\Services\UserService;

use App\Helpers\Generate;
use App\Models\FileStorage;
use App\Models\Housekeeping\MasterData\AreaHousekeeping;
use App\Models\Housekeeping\MasterData\AreaLocationHousekeeping;
use App\Models\Security\MasterData\AreaLocationSecurity;
use App\Models\TechnicianAssetCategory;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateUser extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        $user = User::find($dto['user_id']);

        if (isset($dto['photo_id'])) {
            if ($user->photo_id != null) {
                FileStorage::find($user->photo_id)->update(['is_used'=>false]);
            }
            FileStorage::find($dto['photo_id'])->update(['is_used'=>true]);
        }

        $user->photo_id = $dto['photo_id'] ?? $user->photo_id;
        $user->name = $dto['name'] ?? $user->name;
        $user->email = $dto['email'] ?? $user->email;
        $user->phone_number = $dto['phone_number'] ?? $user->phone_number;
        $user->password = $dto['password'] ?? $user->password;
        $user->position = $dto['position'] ?? $user->position;

        $this->prepareAuditUpdate($user);
        $user->save();

        if (isset($dto['role_uuid'])) {
            app('RemoveUserRole')->execute([
                'user_uuid' => $user->uuid,
                'role_uuid' => $user->userRole->role->uuid
            ], true);

            app('AddUserRole')->execute([
                'user_uuid' => $user->uuid,
                'role_uuid' => $dto['role_uuid']
            ], true);
        }

        TechnicianAssetCategory::where('technician_id', $user->id)->delete();

        if (isset($dto['asset_category_uuids'])) {
            foreach ($dto['asset_category_uuids'] as $asset_category_uuid) {
                $asset_category = app('GetAssetCategory')->execute([
                    'asset_category_uuid' => $asset_category_uuid
                ])['data'];

                if ($asset_category != null)
                    TechnicianAssetCategory::create([
                        "technician_id" => $user->id,
                        "asset_category_id" => $asset_category->id
                    ]);
            }
        }

        AreaLocationSecurity::where('security_id', $user->id)->delete();

        if (isset($dto['area_location_security_uuids'])) {
            foreach ($dto['area_location_security_uuids'] as $area_location_uuid) {
                $area_location = app('GetSCRAreaLocationService')->execute(['area_location_uuid' => $area_location_uuid])['data'];
                if ($area_location != null) {
                    AreaLocationSecurity::create([
                        'security_id' => $user->id,
                        'area_location_id' => $area_location->id
                    ]);
                }
            }
        }

        AreaLocationHousekeeping::where('housekeeping_id', $user->id)->delete();

        if (isset($dto['area_location_housekeeping_uuids'])) {
            foreach ($dto['area_location_housekeeping_uuids'] as $area_location_uuid) {
                $area_location = app('GetHSKAreaLocationService')->execute(['area_location_uuid' => $area_location_uuid])['data'];
                if ($area_location != null) {
                    AreaLocationHousekeeping::create([
                        'housekeeping_id' => $user->id,
                        'area_location_id' => $area_location->id
                    ]);
                }
            }
        }

        $this->results['data'] = $user;
        $this->results['message'] = "User information successfully updated";
    }

    public function prepare ($dto) {
        $dto['user_id'] = $this->findIdByUuid(User::query(), $dto['user_uuid']);
        if (isset($dto['photo_uuid'])) {
            $dto['photo_id'] = $this->findIdByUuid(FileStorage::query(), $dto['photo_uuid']);
        }
        if (isset($dto['password'])) {
            $dto['password'] = bcrypt($dto['password']);
        }
        $dto['phone_number'] = Generate::phoneNumberFormatToInteger($dto['phone_number']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'user_uuid' => ['required', 'uuid', new ExistsUuid('users')],
            'photo_uuid' => ['nullable', 'uuid' , new ExistsUuid('file_storages')],
            'phone_number' => ['nullable' , new UniqueData('users','phone_number',$dto['user_uuid'])],
            'email' => ['nullable', 'email' , new UniqueData('users','email',$dto['user_uuid'])],
            'password' => ['nullable', 'confirmed'],
            'position' => ['nullable', 'position'],
            // 'area_security_uuids' => ['nullable', 'array'],
            // 'area_security_uuids.*' => ['uuid', new ExistsUuid('areas')],
            
            // 'area_housekeeping_uuids' => ['nullable', 'array'],
            // 'area_housekeeping_uuids.*' => ['uuid', new ExistsUuid('areas')]
        ];
    }

}
