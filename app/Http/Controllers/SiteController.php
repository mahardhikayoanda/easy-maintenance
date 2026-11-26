<?php

namespace App\Http\Controllers;

use App\Http\Requests\Site\StoreSiteRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiteController extends Controller
{
    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index()
    {
        if (have_permission('site_view')) {

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/site','name'=>'Site ']
            ];
            $site_category_filter = app('GetSiteCategory')->execute([]);
            return view('site.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'site_category_filter' => $site_category_filter['data']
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
        if (have_permission('site_create')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/site','name'=>'Site '],
                ['link' => '/site/create','name'=>'Create']
            ];
            $site_category = app('GetSiteCategory')->execute([]);
            return view('site.create', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'site_category' => $site_category['data']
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
    public function store(StoreSiteRequest $request)
    {
        if (have_permission('site_create')) {

            if ($request->hasFile('image')) {
                $file_storage = app('StoreFileStorage')->execute([
                    'file' => $request->file('image'),
                    'location' => 'image/'. now()->format('Y-m-d'),
                    'filesystem' => 'public',
                    'compress' => false
                ], true);
            }

            $result = app('StoreSite')->execute([
                'photo_uuid' => $file_storage['data']['uuid'] ?? null,
                'site_category_uuid' => $request->site_category_uuid,
                'name' => $request->name,
                'code' => $request->code,
                'address' => $request->address,
                'description' => $request->description,
                'is_report_nullable' => $request->is_report_nullable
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
    * Show the form for editing the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
    public function edit($uuid)
    {
        if (have_permission('site_edit')) {
            $site = app('GetSite')->execute([
                'site_uuid' => $uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            ]);

            if (empty($site['data']))
            return view('errors.404');

            $site_category = app('GetSiteCategory')->execute([]);

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/site','name'=>'Site '],
                ['link' => '/site/edit','name'=>'Edit']
            ];
            return view('site.edit', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'site_category' => $site_category['data'],
                'site' => $site['data']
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
        if (have_permission('site_edit')) {

            $site = app('GetSite')->execute([
                'site_uuid' => $uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            ]);

            if (empty($site['data']))
            return view('errors.404');

            if ($request->hasFile('image')) {
                $file_storage = app('StoreFileStorage')->execute([
                    'file' => $request->file('image'),
                    'location' => 'image/'. now()->format('Y-m-d'),
                    'filesystem' => 'public',
                    'compress' => false
                ], true);
            }

            $result = app('UpdateSite')->execute([
                'site_uuid' => $uuid,
                'photo_uuid' => $file_storage['data']['uuid'] ?? null,
                'site_category_uuid' => $request->site_category_uuid,
                'name' => $request->name,
                'code' => $request->code,
                'address' => $request->address,
                'description' => $request->description,
                'is_report_nullable' => $request->is_report_nullable,
                'is_auto_approve' => $request->is_auto_approve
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
    * Remove the specified resource from storage.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
    public function destroy($uuid)
    {
        if (have_permission('site_delete')) {
            DB::beginTransaction();
            try {
                $input_dto = [
                    'site_uuid' => $uuid
                ];
                app('DeleteSite')->execute($input_dto,true);
                DB::commit();
                $message = 'Kategori site berhasil dihapus';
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
        return view('errors.403');
    }

    /**
    * Display a listing of the resource in datatable formats.
    *
    * @return \Illuminate\Http\Response
    */
    public function grid(Request $request)
    {
        if (have_permission('site_view')) {

            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'search_param' => $request->search['value']
            ]);

            $site = app('GetSite')->execute($request->all());

            return datatables($site['data'])->skipPaging()
            ->with([
                "recordsTotal"    => $site['pagination']['total_data'],
                "recordsFiltered" => $site['pagination']['total_data'],
            ],
            )
            ->rawColumns(['action','profile_picture'])
            ->addColumn('profile_picture', function ($row) {
                return (isset($row->photo)) ?
                "<img src='".$row->photo->generateUrl()->url."' width='100px' />"
                :
                "<img src='img/no_picture.png' width='100px' />";
            })
            ->addColumn('action', function ($row) {
                $action = [];
                (have_permission('site_edit')) ? array_push($action, "<a href='".route('site.edit', [$row->uuid])."' class='edit dropdown-item'>Edit</a>") : null;
                (have_permission('site_delete')) ? array_push($action, " <button value='$row->uuid' class='delete dropdown-item' >Delete</button>") : null;
                return generate_action_button($action);
            })->toJson();
        }
        return response()->json([
            'success' => false
        ],403);
    }


}
