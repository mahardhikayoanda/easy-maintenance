<?php

namespace App\Http\Controllers\Web\Security\GuestBook;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Security\GuestBook\VisitorCard\CreateSCRVisitorCardRequest;
use App\Http\Requests\Web\Security\GuestBook\VisitorCard\DownloadSCRVisitorCardRequest;
use App\Http\Requests\Web\Security\GuestBook\VisitorCard\GetSCRVisitorCardRequest;
use App\Http\Requests\Web\Security\GuestBook\VisitorCard\StoreSCRVisitorCardRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SCRVisitorCardController extends Controller
{
    public function index(GetSCRVisitorCardRequest $request)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/guest-book/visitor-card','name'=>'Visitor Card']
        ];

        $site_filter = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
        ]);

        return view('security.guest_book.visitor_card.index', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'site_filter' => $site_filter['data']
        ]);
    }

    public function create (CreateSCRVisitorCardRequest $request) {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/guest-book/visitor-card','name'=>'Visitor Card'],
            ['link' => '/security/guest-book/visitor-card/create','name'=>'Create']
        ];

        $site = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
        ]);

        $card_types = ["visitor", "contractor"];

        return view('security.guest_book.visitor_card.create', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'site' => $site['data'],
            'card_types' => $card_types
        ]);
    }

    public function store(StoreSCRVisitorCardRequest $request)
    {
        $input = $request->validated();

        for ($i = $input['visitor_card_card_number_start']; $i <= $input['visitor_card_card_number_end']; $i++) {
                $data = [
                    'site_uuid' => $input['visitor_card_site_uuid'],
                    'card_type' => $input['visitor_card_type'],
                    'card_number' => str_pad($i, 3, '0', STR_PAD_LEFT),
                ];

                $result = app('StoreSCRVisitorCardService')->execute($data);
        }

        if (isset($result['error']) && $result['error'] !== null) {
            if ($result['response_code'] === 422) {
                throw ValidationException::withMessages($result['message']->toArray());
            }

            return redirect()->back()->withInput()->with('danger', $result['message']);
        }

        return redirect()->back()->with('success', $result['message']);
    }

    public function grid(GetSCRVisitorCardRequest $request)
    {
        $request->merge([
            'per_page' => $request->length,
            'page' => $request->start/$request->length + 1,
            'with_pagination' => true,
            'sort_by' => 'card_number',
            'sort_type' => 'asc',
            'with' => 'site'
        ]);
        $results = app('GetSCRVisitorCardService')->execute($request->all());

        return datatables($results['data'])
            ->skipPaging()
            ->with([
                "recordsTotal"    => $results['pagination']['total_data'],
                "recordsFiltered" => $results['pagination']['total_data'],
            ])
            ->rawColumns(['action'])
            ->editColumn('card_type', function ($row) {
                    return ucwords(str_replace("_", " ", $row->card_type));
                })
            ->addColumn('action', function ($row) {
                $action = [];
                (have_permission('security_visitor_card_download')) ? array_push($action, "<a href='".route('security.guest-book.visitor-card.download', [$row->uuid])."' class='dropdown-item btn-download-refresh' target='_blank'><i class='fa-solid fa-qrcode mr-2'></i> Download QR</a>") : '';
                return generate_action_button($action);
                // return "<div class='row'><a href='/security/guest-book/visitor-card/download/$row->uuid' target='_blank' class='btn btn-default btn-sm mr-1 btn-download-refresh'><i class='fa-solid fa-qrcode'></i></a>". generate_action_button($action)."</div>";
            })
            ->toJson();
    }

    public function downloadVisitorCard(DownloadSCRVisitorCardRequest $request)
    {
        $qr_image = app('GenerateSCRVisitorCardService')->execute([
            'visitor_card_uuid' => $request->visitor_card->uuid,
        ]);

        app('UpdateSCRVisitorCardService')->execute([
            'visitor_card_uuid' => $request->visitor_card->uuid,
            'download_count' => DB::raw('download_count + 1'),
            'version' => $request->visitor_card->version
        ]);

        if ($qr_image['response_code'] != 200) {
            return 'no qr found';
        }

        return Storage::download('/public'.  $qr_image['data']);
    }
}