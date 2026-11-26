<?php
namespace App\Services\UserService;

use App\Helpers\Generate;
use App\Models\FileStorage;
use App\Models\TechnicianAssetCategory;
use App\Models\User;
use App\Models\Security\MasterData\AreaLocation as SecurityAreaLocation;
use App\Models\Housekeeping\MasterData\AreaLocation as HousekeepingAreaLocation;
use App\Models\Housekeeping\MasterData\AreaLocationHousekeeping;
use App\Models\Security\MasterData\AreaLocationSecurity;
use App\Models\Role;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreUser extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        $user = new User;

        if (isset($dto['photo_id'])) {
            FileStorage::find($dto['photo_id'])->update(['is_used'=>true]);
        }

        $user->photo_id = $dto['photo_id'] ?? null;
        $user->name = $dto['name'];
        $user->email = $dto['email'];
        $user->phone_number = $dto['phone_number'];
        $user->password = $dto['password'];
        $user->position = $dto['position'] ?? null;

        $this->prepareAuditActive($user);
        $this->prepareAuditInsert($user);
        $user->save();

        app('AddUserRole')->execute([
            'user_uuid' => $user->uuid,
            'role_uuid' => $dto['role_uuid']
        ], true);

        $role = Role::where('uuid', $dto['role_uuid'])->first();

        if ($role && $role->id == 2 && !empty($dto['asset_category_uuids'])) {
            foreach ($dto['asset_category_uuids'] as $asset_category_uuid) {
                $asset_category = app('GetAssetCategory')->execute([
                    'asset_category_uuid' => $asset_category_uuid
                ])['data'];

                if ($asset_category != null) {
                    TechnicianAssetCategory::create([
                        "technician_id" => $user->id,
                        "asset_category_id" => $asset_category->id
                    ]);
                }
            }
        }
        else if ($role && $role->id == 7 && !empty($dto['area_location_security_uuids'])) {
            foreach ($dto['area_location_security_uuids'] as $area_location_uuid) {
                $area_location_id = $this->findIdByUuid(SecurityAreaLocation::query(), $area_location_uuid);
                if ($area_location_id && !AreaLocationSecurity::where('security_id', $user->id)->where('area_location_id', $area_location_id)->exists()) {
                    AreaLocationSecurity::create([
                        'security_id' => $user->id,
                        'area_location_id' => $area_location_id,
                    ]);
                }
            }
        }
        else if ($role && $role->id == 8 && !empty($dto['area_location_housekeeping_uuids'])) {
            foreach ($dto['area_location_housekeeping_uuids'] as $area_uuid) {
                $area_location_id = $this->findIdByUuid(HousekeepingAreaLocation::query(), $area_uuid);
                if ($area_location_id && !AreaLocationHousekeeping::where('housekeeping_id', $user->id)->where('area_location_id', $area_location_id)->exists()) {
                    AreaLocationHousekeeping::create([
                        'housekeeping_id' => $user->id,
                        'area_location_id' => $area_location_id,
                    ]);
                }
            }
        }

        $this->results['data'] = $user;
        $this->results['message'] = "User information successfully store";
    }

    public function prepare ($dto) {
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
            'photo_uuid' => ['nullable', 'uuid' , new ExistsUuid('file_storages')],
            'role_uuid' => ['required', 'uuid' , new ExistsUuid('roles')],
            'phone_number' => ['required' , new UniqueData('users','phone_number',$dto['user_uuid'])],
            'email' => ['required', 'email' , new UniqueData('users','email',$dto['user_uuid'])],
            'password' => ['required', 'confirmed'],
            'position' => ['nullable'],
        ];
    }

}
