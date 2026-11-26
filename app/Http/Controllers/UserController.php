<?php

namespace App\Http\Controllers;

use App\Helpers\DateTime;
use App\Helpers\Generate;
use App\Http\Requests\User\GetUserRequest;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\Role;
use App\Models\Security\MasterData\Area;
use App\Models\Site;
use App\Models\TechnicianIsInChargeOfSite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index()
    {
        if (have_permission('user_view')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/user','name'=>'User']
            ];

            $role = app('GetRole')->execute([]);

            return view('user.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'role' => $role['data'],
            ]);
        }
        return view('errors.403');
    }

    /**
    * Show the form for creating a new resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function create()
    {
        if (have_permission('user_create')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/user','name'=>'User'],
                ['link' => '/user/create','name'=>'Create']
            ];
            $asset_categories = app('GetAssetCategory')->execute([]);
            
            $security_area_locations = app('GetSCRAreaLocationService')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);
            $housekeeping_area_locations = app('GetHSKAreaLocationService')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            return view('user.create', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'roles' => Role::listActiveRole(),
                'asset_categories' => $asset_categories['data'],
                'security_area_locations' => $security_area_locations['data'],
                'housekeeping_area_locations' => $housekeeping_area_locations['data']
            ]);
        }
        return view('errors.403');
    }

    /**
    * Store a newly created resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
    public function store(StoreUserRequest $request)
    {
        DB::beginTransaction();
        try {

            if ($request->hasFile('image')) {
                $file_storage = app('StoreFileStorage')->execute([
                    'file' => $request->file('image'),
                    'location' => 'image/'. now()->format('Y-m-d'),
                    'filesystem' => 'public',
                    'compress' => false
                ], true);
            }

            $input_dto = [
                'photo_uuid' => $file_storage['data']['uuid'] ?? null,
                'name' => $request->name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'role_uuid' => $request->role,
                'password' => $request->new_password,
                'position' => $request->position,
                'asset_category_uuids' => $request->asset_category_uuid,
                'area_location_security_uuids' => $request->area_location_security_uuid,
                'area_location_housekeeping_uuids' => $request->area_location_housekeeping_uuid
            ];

            app('StoreUser')->execute($input_dto, true);

            $alert = 'success';
            $message = 'User berhasil dibuat';
            DB::commit();
            return redirect()->back()->with($alert,$message);
        }catch (\Exception $ex) {
            DB::rollback();
            $alert = 'danger';
            $message = $ex->getMessage();
            return redirect()->back()->withInput()->with($alert,$message);
        }

    }
    /**
    * Show the form for editing the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
    public function getTechnician(Request $request, $uuid=null)
    {
        $technician = app('GetAvailableTechnician')->execute([
            'site_uuid' => $request->site_uuid,
            'site_asset_uuid' => $request->site_asset_uuid,
            'absent_datetime' => $request->absent_datetime
        ]);
        return $technician;
    }

    /**
    * Show the form for editing the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
    public function getSecurity(Request $request, $uuid=null)
    {
        $security = app('GetAvailableSecurityService')->execute([
            'site_uuid' => $request->site_uuid,
            'absent_datetime' => $request->absent_datetime,
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            // 'area_uuid' => $request->area_uuid,
            'area_location_uuid' => $request->area_location_uuid
        ]);
        return $security;
    }

    public function getHousekeeping(Request $request, $uuid=null)
    {
        $housekeeping = app('GetAvailableHousekeepingService')->execute([
            'site_uuid' => $request->site_uuid,
            'site_asset_uuid' => $request->site_asset_uuid,
            'absent_datetime' => $request->absent_datetime,
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            // 'area_uuid' => $request->area_uuid,
            'area_location_uuid' => $request->area_location_uuid
        ]);
        return $housekeeping;
    }

    /**
    * Show the form for editing the specified resource.
    *
    * @param  string  $uuid 
    * @return \Illuminate\Http\Response
    */
    public function edit( $uuid)
    {

        if (have_permission('user_edit')) {
            $user = app('GetUser')->execute([
                'user_uuid' => $uuid
            ]);

            if (empty($user['data']))
            return view('errors.404');

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/user','name'=>'User'],
                ['link' => '/user/edit','name'=>'Edit']
            ];
            $asset_categories = app('GetAssetCategory')->execute([]);

            $security_area_locations = app('GetSCRAreaLocationService')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);
            $housekeeping_area_locations = app('GetHSKAreaLocationService')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            return view('user.edit', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'roles' => Role::listActiveRole(),
                'user' => $user['data'],
                'asset_categories' => $asset_categories['data'],
                'security_area_locations' => $security_area_locations['data'],
                'housekeeping_area_locations' => $housekeeping_area_locations['data']
            ]);
        }
        return view('errors.403');
    }

    /**
    * Update the specified resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @param  string  $uuid
    * @return \Illuminate\Http\Response
    */
    public function update(UpdateUserRequest $request, $uuid)
    {
        DB::beginTransaction();
        try {
            if ($request->hasFile('image')) {
                $file_storage = app('StoreFileStorage')->execute([
                    'file' => $request->file('image'),
                    'location' => 'image/'. now()->format('Y-m-d'),
                    'filesystem' => 'public',
                    'compress' => false
                ],true);
            }
            $input_dto = [
                'user_uuid' => $uuid,
                'photo_uuid' => $file_storage['data']['uuid'] ?? null,
                'name' => $request->name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'role_uuid' => $request->role,
                'password' => $request->new_password,
                'position' => $request->position,
                'asset_category_uuids' => $request->asset_category_uuid,
                'area_location_security_uuids' => $request->area_location_security_uuid,
                'area_location_housekeeping_uuids' => $request->area_location_housekeeping_uuid
            ];

            app('UpdateUser')->execute($input_dto,true);

            $alert = 'success';
            $message = 'User berhasil diupdate';
            DB::commit();
            return redirect()->back()->with($alert,$message);
        }catch (\Exception $ex) {
            DB::rollback();
            $alert = 'danger';
            $message = $ex->getMessage();
            return redirect()->back()->withInput()->with($alert,$message);
        }
    }

    /**
    * Remove the specified resource from storage.
    *
    * @param  string  $uuid
    * @return \Illuminate\Http\Response
    */
    public function destroy($uuid)
    {
        if (have_permission('user_delete')) {
            DB::beginTransaction();
            try {
                $input_dto = [
                    'user_uuid' => $uuid
                ];

                app('DeleteUser')->execute($input_dto,true);
                DB::commit();

                $message = 'User berhasil dihapus';
                return response()->json([
                    'success' => false,
                    'message' => $message
                ],200);

            }catch (\Exception $ex) {
                DB::rollback();
                $message = $ex->getMessage();
                return response()->json([
                    'success' => false,
                    'message' => $message
                ],500);
            }
        }
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ],401);
    }

    /**
    * Display a listing of the resource in datatable formats.
    *
    * @return \Illuminate\Http\Response
    */
    public function grid(GetUserRequest $request)
    {
        if (have_permission('user_view')) {
            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'search_param' => $request->search['value']
            ]);

            $user = app('GetUser')->execute($request->all());
            return datatables($user['data'])->skipPaging()
            ->with(["recordsTotal"    => $user['pagination']['total_data'],
            "recordsFiltered" => $user['pagination']['total_data'],
            ])
            ->rawColumns(['action','profile_picture'])
            ->addColumn('profile_picture', function ($row) {
                return (isset($row->photo)) ?
                "<img src='".$row->photo->generateUrl()->url."' width='100px' />"
                :
                "<img src='img/no_picture.png' width='100px' />";
            })
            ->addColumn('action', function ($row) {
                if (isset($row->userRole) and !in_array($row->userRole->role_id, [1])) {
                    $action = [];
                    (have_permission('user_edit')) ? array_push($action, "<a href='".route('user.edit', [$row->uuid])."' class='edit dropdown-item'>Edit</a>") : null;
                    (have_permission('user_delete')) ? array_push($action, "<button value='$row->uuid' class='delete dropdown-item' >Delete</button>") : null;
                    return generate_action_button($action);
                }
            })
            ->toJson();
        }
        return view('errors.403');
    }

    public function getSecurityAreasByLocation(Request $request, $area_location_uuid)
    {
        $security_areas = app('GetSCRAreaService')->execute([
            'area_location_uuid' => $area_location_uuid
        ]);

        return $security_areas;
    }

    public function getHousekeepingAreasByLocation(Request $request, $area_location_uuid)
    {
        $housekeeping_areas = app('GetHSKAreaService')->execute([
            'area_location_uuid' => $area_location_uuid
        ]);

        return $housekeeping_areas;
    }
}
