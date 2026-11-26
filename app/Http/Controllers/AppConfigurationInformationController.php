<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppConfigurationInformationController extends Controller
{
    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index()
    {
        if (have_permission('app_configuration_information_edit')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/app-config','name'=>'App Configuration Information']
            ];
            return view('app_config.index', [
                'breadcrumb' => breadcrumb($breadcrumb)
            ]);
        }
        return view('errors.403');
    }

    /**
    * Show the form for editing the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
    public function edit($uuid)
    {
        if (have_permission('app_configuration_information_edit')) {
            $app_config = app('GetAppConfigurationInformation')->execute([
                'app_configuration_information_uuid' => $uuid
            ]);

            if (empty($app_config['data']))
            return view('errors.404');

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/app-config','name'=>'App Configuration Information'],
                ['link' => '/app-config/edit','name'=>'Edit']
            ];
            return view('app_config.edit', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'app_config' => $app_config['data']
            ]);
        }
        return view('errors.403');
    }

    /**
    * Update the specified resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
    public function update(Request $request, $uuid)
    {
        if (have_permission('app_configuration_information_edit')) {
            $result = app('UpdateAppConfigurationInformation')->execute([
                'app_configuration_information_uuid' => $uuid,
                'value' => $request->value,
            ]);

            $alert = (isset($result['error'])) ? 'danger' : 'success';
            if ($result['error'] != null) {
                if ($result['response_code'] == 422) {
                    $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                    throw $error;
                } else {
                    return redirect()->back()->withInput()->with( $alert , $result['message'] );
                }
            }
            return redirect()->back()->with( $alert ,$result['message'] );
        }
        return view('errors.403');
    }

    /**
    * Display a listing of the resource in datatable formats.
    *
    * @return \Illuminate\Http\Response
    */
    public function grid(Request $request)
    {
        if (have_permission('app_configuration_information_edit')) {

            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true
            ]);

            $result = app('GetAppConfigurationInformation')->execute($request->all());
            return datatables($result['data'])->skipPaging()
            ->with(["recordsTotal"    => $result['pagination']['total_data'],
            "recordsFiltered" => $result['pagination']['total_data'],
            ])
            ->rawColumns(['action'])
            ->addColumn('action', function ($row) {
                $action = [];
                (have_permission('app_configuration_information_edit')) ? array_push($action, "<a href='".route('app-configuration-information.edit', [$row->uuid])."' class='edit dropdown-item'>Edit</a>") : null;
                return generate_action_button($action);
            })
            ->toJson();
        }

        return response()->json([
            'success' => false
        ],403);
    }
}
