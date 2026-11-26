<?php

function have_permission($module_key) {
    $permission = App\Models\Permission::where('module_key', $module_key)->first();
    if ($permission != null) {
        $check_access = count(Illuminate\Support\Facades\Auth::user()->userRole->role->rolePermission->where('permission_id', $permission['id']));
        if ($check_access > 0) {
            return true;
        }
    }
    return false;
}

function permission_in ($array) {

    foreach ($array as $row) {
        if (have_permission($row)) return true;
    }
    return false;
}

function carbon_parse($date) {
    return Carbon\Carbon::parse($date);
}

function create_notification ($data) {;
    $notification = App\Models\Notification::create([
        'uuid' => App\Helpers\Generate::uuid(),
        'is_read' => false,
        'user_id' => $data['user_id'],
        'source_id' => $data['source_id'],
        'notification_type_id' => $data['notification_type_id'],
        'code' => $data['code'] ?? false,
        'is_pending' => $data['is_pending'] ?? false,
        'title' => $data['title'],
        'text' => $data['text'],
        'data' => $data['data'] ?? null,
        'url' => $data['url'] ?? 'no_url',
        'created_at' => now()->timestamp
    ]);
    return $notification;
}

function read_all_notification ($data) {
    App\Models\Notification::where('user_id', $data['user_id'])->update([
        'is_read' => 1
    ]);
}

function qr_code ($content) {
    return '<img src="data:image/png;base64, ' . base64_encode(SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')->size(500)->merge('image/logo/logo_maxima.png', .3, true)->generate($content)) .' ">';
}

function is_manager_in_table($tableName) {
    if (!Illuminate\Support\Facades\Auth::check()) {
        return false;
    }
    
    $user = Illuminate\Support\Facades\Auth::user();

    if ($user->userRole->role_id == 1) 
        return true;

    $allowedTables = [
        'manager_is_in_charge_of_sites',
        'scr_st_site_managers',
        'hsk_st_site_managers'
    ];
    
    if (empty($tableName) || !in_array($tableName, $allowedTables)) {
        return false; 
    }

    return Illuminate\Support\Facades\DB::table($tableName)
             ->where('manager_id', $user->id)
             ->exists();
}