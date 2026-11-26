<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiteCategoryController extends Controller
{
    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index()
    {
        if (have_permission('kategori_site_view')) {

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/site-category','name'=>'Site Category']
            ];

            return view('site_category.index', [
                'breadcrumb' => breadcrumb($breadcrumb)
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
        if (have_permission('kategori_site_create')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/site-category','name'=>'Site Category'],
                ['link' => '/site-category/create','name'=>'Create']
            ];
            return view('site_category.create', [
                'breadcrumb' => breadcrumb($breadcrumb),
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
    public function store(Request $request)
    {
        if (have_permission('kategori_site_create')) {
            $result = app('StoreSiteCategory')->execute([
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description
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
    public function get(Request $request, $uuid=null)
    {
        if (have_permission('kategori_site_view')) {

            $site_category = app('GetSiteCategory')->execute([
                'site_category_uuid' => $uuid,
                'search_param' => $request->search_param['term'] ?? null
            ]);
            return $site_category['data'];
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
        if (have_permission('kategori_site_edit')) {
            $site_category = app('GetSiteCategory')->execute([
                'site_category_uuid' => $uuid
            ]);

            if (empty($site_category['data']))
            return view('errors.404');

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/site-category','name'=>'Site Category'],
                ['link' => '/site-category/edit','name'=>'Edit']
            ];
            return view('site_category.edit', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'site_category' => $site_category['data']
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
        if (have_permission('kategori_site_edit')) {
            $result = app('UpdateSiteCategory')->execute([
                'site_category_uuid' => $uuid,
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description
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
        if (have_permission('kategori_site_delete')) {
            DB::beginTransaction();
            try {
                $input_dto = [
                    'site_category_uuid' => $uuid
                ];
                app('DeleteSiteCategory')->execute($input_dto,true);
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

        if (have_permission('kategori_site_view')) {
            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'search_param' => $request->search['value']
            ]);

            $site_category = app('GetSiteCategory')->execute($request->all());

            return datatables($site_category['data'])->skipPaging()
            ->with(["recordsTotal"    => $site_category['pagination']['total_data'],
            "recordsFiltered" => $site_category['pagination']['total_data'],
            ])
            ->rawColumns(['action'])
            ->addColumn('action', function ($row) {
                $action = [];
                (have_permission('kategori_site_edit')) ? array_push($action, "<a href='".route('site-category.edit',[$row->uuid])."' class='edit dropdown-item'>Edit</a>") : null;
                (have_permission('kategori_site_delete')) ? array_push($action,"<button value='$row->uuid' class='delete dropdown-item' >Delete</button>") : null;
                return generate_action_button($action);
            })
            ->toJson();
        }

        return response()->json([
            'success' => false
        ],403);
    }
}
