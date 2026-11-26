<?php

namespace App\Http\Controllers\Web\Security\GuestBook;

use App\Exports\SCRVisitorReportExport;
use App\Exports\SCRVisitorReportWithImageExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Security\GuestBook\Visitor\GetSCRVisitorDetailRequest;
use App\Http\Requests\Web\Security\GuestBook\Visitor\GetSCRVisitorReportDownloadRequest;
use App\Http\Requests\Web\Security\GuestBook\Visitor\GetSCRVisitorRequest;
use App\Http\Requests\Web\Security\GuestBook\VisitorCard\CreateSCRVisitorCardRequest;
use App\Http\Requests\Web\Security\GuestBook\VisitorCard\StoreSCRVisitorCardRequest;
use App\Http\Resources\Security\GuestBook\Visitor\GetSCRVisitorReportResource;
use App\Models\Site;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class SCRVisitorController extends Controller
{
    public function index(GetSCRVisitorRequest $request)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/guest-book/visitor','name'=>'Visitor']
        ];

        $site_filter = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
        ]);

        $visitor_status = ["check_in", "check_out"];

        return view('security.guest_book.visitor.index', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'site_filter' => $site_filter['data'],
            'visitor_status' => $visitor_status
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

        $card_types = ["visitor"];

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

    public function grid(GetSCRVisitorRequest $request)
    {
        $request->merge([
            'per_page' => $request->length,
            'page' => $request->start/$request->length + 1,
            'with_pagination' => true,
            'with' => ['createdBy', 'visitorCard.site'],
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
        ]);
        
        $results = app('GetSCRVisitorService')->execute($request->all());

        return datatables($results['data'])
            ->skipPaging()
            ->with([
                "recordsTotal"    => $results['pagination']['total_data'],
                "recordsFiltered" => $results['pagination']['total_data'],
            ])
            ->rawColumns(['action', 'guest_informations', 'visit_details', 'visit_record', 'status'])
            ->editColumn('guest_informations', function ($row) {
                return '<b>' . $row->guest_name . " ({$row->visitorCard->card_number})" . "</b><br>" . $row->phone_number . "<br>" . $row->company;
            })
            ->editColumn('visit_details', function ($row) {
                $appointment = ($row->appointment == true) ? 'Yes' : 'No';

                return '<b>' . $row->meeting_with . " - " . $row->division . "</b><br> Scheduled : " . $appointment . "<br>" . $row->purpose;
            })
            ->editColumn('visit_record', function ($row) {
                $check_in = Carbon::createFromTimestamp($row->check_in_at)->format('Y-m-d H:i');
                $check_out = isset($row->check_in_out) ? Carbon::createFromTimestamp($row->check_in_out)->format('Y-m-d H:i') : "-";
                $check_out_by = isset($row->check_in_out) ? $row->checkInBy->name : '-';
                return '<b>Check In : </b> <br>' . $check_in . "<br> (" . $row->checkInBy->name . ") <br> <br>" .  "<b> Check Out : </b>" . $check_out . "<br> (" . $check_out_by. ")";
            })
            ->editColumn('status', function ($row) {
                return ucwords(str_replace("_", " ", $row->status));
            })
            ->addColumn('action', function ($row) {
                $action = [];
                (have_permission('security_visitor_detail')) ? array_push($action, "<a href='/security/guest-book/visitor/".$row->uuid. "/detail" ."' class='edit dropdown-item'>Detail</a>") : null;
                return generate_action_button($action);
            })
            ->toJson();
    }

    public function detail(GetSCRVisitorDetailRequest $request, $visitor_uuid)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => "/security/guest-book/visitor",'name'=>'Visitor'],
            ['link' => "/security/guest-book/visitor/$visitor_uuid/detail",'name'=>'Visitor Detail']
        ];

        $visitor = app('GetSCRVisitorService')->execute([
            'visitor_uuid' => $visitor_uuid,
            'with' => ['photoIn', 'photoOut', 'guestIdentityCard', 'visitorCard.site', 'checkInBy', 'checkOutBy']
        ])['data'];

        return view('security.guest_book.visitor.detail', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'visitor' => $visitor
        ]);
    }

    public function downloadVisitorReport(GetSCRVisitorReportDownloadRequest $request)
    {
        $visitor_date_range = $request->visitor_date_range;
        
        $site_filter_name = 'Semua Site';
        if ($request->site_uuid != null) {
            $site_filter_name = Site::where('uuid', $request->site_uuid)->first()->name;
        }

        return Excel::download(new SCRVisitorReportExport($request->all()), 'Visitor - ' . $site_filter_name . ' - ' . $visitor_date_range . '.xlsx');
    }

    public function downloadVisitorReportWithImage(GetSCRVisitorReportDownloadRequest $request)
    {
        $visitor_date_range = $request->visitor_date_range;
        
        $site_filter_name = 'Semua Site';
        if ($request->site_uuid != null) {
            $site_filter_name = Site::where('uuid', $request->site_uuid)->first()->name;
        }

        return Excel::download(new SCRVisitorReportWithImageExport($request->all()), 'Visitor - ' . $site_filter_name . ' - ' . $visitor_date_range . '.xlsx');
    }
}