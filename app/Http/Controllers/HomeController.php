<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
    * Show the application dashboard.
    *
    * @return \Illuminate\Contracts\Support\Renderable
    */
    public function index()
    {
        $site = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);
        $asset_category = app('GetAssetCategory')->execute([]);

        return view('home', [
            'site_filter' => $site['data'],
            'asset_category' => $asset_category['data']
        ]);
    }
}
