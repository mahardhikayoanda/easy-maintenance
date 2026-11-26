<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" /><link rel="stylesheet" rel="stylesheet" href="{{ asset('vendor/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-theme/0.1.0-beta.10/select2-bootstrap.min.css" integrity="sha512-kq3FES+RuuGoBW3a9R2ELYKRywUEQv0wvPTItv3DSGqjpbNtGWVdvT8qwdKkqvPzT93jp8tSF4+oN4IeTEIlQA==" crossorigin="anonymous" referrerpolicy="no-referrer" />


    <title>
        Complaint Form
    </title>
    <style>
        .dz-image img{
            width: 130px !important;
            height:130px !important;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class='row pl-3 pr-3 pt-3'>
            <div class="col-12 ">
                @if(session('danger'))
                <div class="alert alert-danger">
                    {{ session('danger') }}
                </div>
                @endif
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card mt-5">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <h5><img src='{{ asset("img/maxima-logo.png") }}' width='50px'> E-Maintenance
                                    Application</h5>
                            </div>
                            <div class="col-12 col-lg-6">
                                @if($area->site->photo!=null)
                                @php($image_url =
                                $area->site->photo->location."/".$area->site->photo->name.".".$area->site->photo->extension)
                                <img src="/storage/{{$image_url}}" width='50px'>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-body">

                        <form action="{{ route('complaint-form.submit',[$area->uuid]) }}" method="post" enctype="multipart/form-data" id="complaint-form">
                            @method('POST')
                            @csrf
                            <input type="hidden" name="lat">
                            <input type="hidden" name="lng">
                            <h5 class="card-title">Complaint Form</h5>
                            <p class="card-text local-time"><i class="fa-solid fa-circle-notch fa-spin"></i> Getting your local time....</p>
                            <p class="card-text detail-address"><i class="fa-solid fa-circle-notch fa-spin"></i> Getting your location...</p>
                            <div class="row p-2">

                                <div class="col-12">
                                    <div class="form-group">
                                        <label>Support Category</label>
                                        <select class="form-control" id="support-category" name="support_category">
                                            <option value="">--Please Select Category--</option>
                                            @foreach ($support_categories as $support_category)
                                            <option value="{{ $support_category }}" @if ( (old('support_category') and
                                                old('support_category'))) selected @endif>{{ ucfirst($support_category) }}
                                            </option>
                                            @endforeach
                                        </select>
                                        @error('support_category') <span class="text-danger">{{$message}}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-12" id="site-asset-group">
                                    <div class="form-group">
                                        <label>Aset</label>
                                        <select class="form-control" id="site-asset-uuid" name="site_asset_uuid" id="site-asset-uuid">
                                            <option value="">--Please Select Site--</option>
                                            @foreach ($area->siteAsset as $asset)
                                            <option value="{{ $asset->uuid }}" @if ( (old('site_asset_uuid') and
                                                old('site_asset_uuid')==$asset->uuid)) selected @endif>{{ $asset->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                        @error('site_asset_uuid') <span class="text-danger">{{$message}}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-12" id="area-location-group">
                                    <div class="form-group">
                                        <label>Area Location</label>
                                        <select class="form-control" name="area_location_uuid" id="area-location-uuid">
                                            <option value="">--Please Select Area Location--</option>
                                        </select>
                                        @error('area_location_uuid') <span class="text-danger">{{$message}}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-12" id="area-group" style="display: none;">
                                    <div class="form-group">
                                        <label>Area</label>
                                        <select class="form-control" name="area_uuid" id="area-uuid" disabled>
                                            <option value="">-- Select Area Location First --</option>
                                        </select>
                                        @error('area_uuid') <span class="text-danger">{{$message}}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label>Nama</label>
                                        <input type="text" class="form-control @error('applicant_name') is-invalid @enderror"
                                            placeholder="Masukan nama anda" name="applicant_name" value="{{old('applicant_name')}}">
                                        @error('applicant_name') <span class="text-danger">{{$message}}</span> @enderror
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label>Nomor Hp</label>
                                        <input type="text" class="form-control @error('applicant_phone_number') is-invalid @enderror"
                                            placeholder="Masukan nomor hp anda" name="applicant_phone_number"
                                            value="{{old('applicant_phone_number')}}">
                                        @error('applicant_phone_number') <span class="text-danger">{{$message}}</span> @enderror
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label>Problem Detail</label>
                                        <textarea class="form-control @error('problem_detail') is-invalid @enderror"
                                            placeholder="Masukan nama detil masalah"
                                            name="problem_detail">{{ old('problem_detail') }}</textarea>
                                        @error('problem_detail') <span class="text-danger">{{$message}}</span> @enderror
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label>Special Request</label>
                                        <textarea class="form-control @error('special_request') is-invalid @enderror"
                                            placeholder="Masukan nama request khusus"
                                            name="special_request">{{ old('special_request') }}</textarea>
                                        @error('special_request') <span class="text-danger">{{$message}}</span> @enderror
                                    </div>
                                </div>
                                <hr>
                                <div class="col-12">
                                    <div class="mb-1 d-flex flex-column">
                                        <input type="hidden" id="current-complaint-image"
                                            value='{{ json_encode(old("complaint_image") ?? []) }}'>
                                        <label class="form-label">Foto Complaint</label>
                                        <small class="text-danger">(Harap masukan gambar berukuran maksimal 10 mb)</small>
                                        <div class="dropzone" id="my-dropzone">
                                            <div class="dz-preview dz-file-preview">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <button type="submit" class="btn btn-primary float-right mb-1">Send Complaint</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.10.1/jquery-ui.min.js"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/page/page-complaint-form.js?v=1') }}"></script>
</body>

</html>
