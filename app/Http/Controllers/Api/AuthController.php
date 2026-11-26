<?php

namespace App\Http\Controllers\Api;

use App\Enums\Attendance\AttendanceType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\GetTechnicianPerformanceRequest;
use App\Http\Requests\Api\Auth\UpdatePasswordRequest;
use App\Http\Requests\Api\Auth\UpdateProfileRequest;
use App\Models\Attendance;
use App\Models\Security\Attendance\Attendance as SecurityAttendance;
use App\Models\Housekeeping\Attendance\Attendance as HousekeepingAttendance;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function doLogin (Request $req) {
        $dto = [
            'email' => $req->email,
            'password' => $req->password,
        ];

        $do_login  = app('DoLogin')->execute($dto);

        return response()->json([
            'success' => ( isset($do_login['error']) ? false : true ),
            'message' => $do_login['message'],
            'data' => $do_login['data'],
        ])->setStatusCode(( isset($do_login['error']) ? 401 : 200 ));
    }

    public function doLogout () {
        $do_logout  = app('DoLogout')->execute([]);

        return response()->json([
            'success' => ( isset($do_login['error']) ? false : true ),
            'message' => $do_logout['message'],
            'data' => $do_logout['data'],
        ]);
    }

    public function getUserSessionInformation () {
        $user = Auth::user();
        if ($user->userRole->role_id == 2) {
            $attendance = Attendance::where('deleted_at',null)
                ->where('user_id', $user->id)
                ->where('absent_in','!=',null)
                ->whereRaw('to_timestamp(absent_schedule)::date = ?::date', [now()->addHours(7)->format('Y-m-d')])
                ->orderBy('id','desc')->first();
        } else if ($user->userRole->role_id == 7) {
            $attendance = SecurityAttendance::where('deleted_at',null)
                ->where('security_id', $user->id)
                ->whereRaw('to_timestamp(created_at)::date = ?::date', [now()->addHours(7)->format('Y-m-d')])
                ->orderBy('id','desc')->first();
        } else if ($user->userRole->role_id == 8) {
            $attendance = HousekeepingAttendance::where('deleted_at',null)
                ->where('housekeeping_id', $user->id)
                ->whereRaw('to_timestamp(created_at)::date = ?::date', [now()->addHours(7)->format('Y-m-d')])
                ->orderBy('id','desc')->first();
        } else {
            $attendance = $user->attendance->where('type', AttendanceType::CHECK_IN)
                ->whereBetween('created_at', [
                    now()->startOfDay(),
                    now()->endOfDay()
                ])
                ->first();

            $attendance = $attendance ? [
                'uuid' => $attendance->uuid,
                'latitude' => $attendance->latitude,
                'longitude' => $attendance->longitude,
                'check_in' => $attendance->created_at->format('Y-m-d H:i:s'),
            ] : null;
        }

        return [
            'uuid' => $user->uuid,
            'name' => $user->name,
            'email' => $user->email,
            'phone_number' => $user->phone_number,
            'photo_url' => ($user->photo) ? $user->photo->generateUrl() : null,
            'role' => $user->userRole->role,
            'attendance' =>  $attendance,
        ];
    }

    public function updateProfile (UpdateProfileRequest $req) {
        $dto = $req->all();
        $dto['user_uuid'] = auth()->user()->uuid;

        $update_user  = app('UpdateUser')->execute($dto, true);

        return response()->json([
            'success' => ( isset($do_login['error']) ? false : true ),
            'message' => $update_user['message'],
            'data' => $update_user['data'],
        ], $update_user['response_code']);
    }

    public function updatePassword (UpdatePasswordRequest $req) {
        if (!Hash::check($req->old_password, auth()->user()->password))
        return response()->json([
            'success' => false,
            'message' => 'Old password is not correct',
        ],400);

        $dto = [
            'user_uuid' =>auth()->user()->uuid,
            'password' => $req->new_password
        ];

        $update_user  = app('UpdateUser')->execute($dto,true);

        return response()->json([
            'success' => ( isset($do_login['error']) ? false : true ),
            'message' => $update_user['message'],
            'data' => $update_user['data'],
        ], $update_user['response_code']);
    }

    public function getTechnicianPerformance (GetTechnicianPerformanceRequest $req) {

        $performance = app('GetTechnicianPerformance')->execute([
            'technician_uuid' => auth()->user()->uuid
        ]);
        return response()->json([
            'success' => ( isset($do_login['error']) ? false : true ),
            'message' => $performance['message'],
            'data' => $performance['data'],
        ], $performance['response_code']);
    }

    public function getMyManager (Request $req) {
        $site_ids = auth()->user()->technicianSite->pluck('id');

        $result = User::whereHas('userRole', function ($q) {
            $q->whereIn('role_id', [3,4,5]);
        })->whereHas('managerSite', function ($q) use ($site_ids) {
            $q->whereIn('site_id', $site_ids);
        })->get();

        return response()->json([
            'success' => true ,
            'message' => "Data successfully fetched",
            'data' => $result,
        ]);
    }
}
