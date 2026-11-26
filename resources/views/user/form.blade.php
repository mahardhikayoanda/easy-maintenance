<div class="row p-2">
    <div class="col-12 col-md-4 float-right">
        <label for="upload-image">Foto Profil</label>
        <input type="file" id="upload-image" name='image' class="form-control @error('image') is-invalid @enderror"/>
        @error('image')<span class="text-danger">{{$message}}</span> @enderror
        <img id="preview-image" src="{{ (isset($user) and isset($user->photo)) ? $user->photo->generateUrl()->url : asset('img/no_picture.png') }}" alt="your image" width="100%" />
    </div>
    <div class="col-12 col-md-8">
        <div class="form-group">
            <label>Nama</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap" name="name" value="{{$user->name ?? old('name')}}">
            @error('name') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Alamat Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Masukkan Email" name="email" value="{{$user->email ?? old('email')}}">
            @error('email') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>No Handphone</label>
            <input type="text" class="form-control @error('phone_number') is-invalid @enderror" placeholder="No Handphone" name="phone_number" value="{{$user->phone_number ?? old('phone_number')}}">
            @error('phone_number') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Jabatan</label>
            <input type="text" class="form-control @error('position') is-invalid @enderror" placeholder="Jabatan" name="position" value="{{$user->position ?? old('position')}}">
            @error('position') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>New Password</label>
            <input type="password" class="form-control @error('new_password') is-invalid @enderror" placeholder="New Password" name="new_password" autocomplete="new-password">
            @error('new_password') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Retype New Password</label>
            <input type="password" class="form-control @error('new_password_confirmation') is-invalid @enderror" placeholder="Retype New Password" name="new_password_confirmation" autocomplete="new-password">
            @error('new_password_confirmation') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        @if (!isset($user) || $user->userRole->role->id != 1)
            <div class="form-group">
            <label>Role</label>
            <select class="select2 form-control @error('role') is-invalid @enderror" id="role" name="role">
                <option value="">-- Pilih Role --</option>
                @php
                    $selected_role = $user->userRole->role->uuid ?? old('role');
                @endphp
                @foreach ($roles as $role)
                    <option 
                        value="{{ $role->uuid }}" 
                        data-id="{{ $role->id }}" 
                        {{ $selected_role == $role->uuid ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>
            @error('role') <span class="text-danger">{{$message}}</span> @enderror
        @endif

        <div class="form-group" id="asset-category-form" style="display: none;">
            <label>Asset Category</label>
            <select class="form-control select2 @error('asset_category_uuid') is-invalid @enderror" name="asset_category_uuid[]" multiple="multiple" style="width:100%">
                @foreach ($asset_categories as $row)
                    <option value="{{ $row->uuid }}" @if( (isset($user) && in_array($row->uuid, $user->assetCategory->pluck('uuid')->toArray())) || (old('asset_category_uuid') && in_array($row->uuid, old('asset_category_uuid'))) ) selected @endif>{{ $row->name }}</option>
                @endforeach
            </select>
            @error('asset_category_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        {{-- Security --}}
        {{-- @php
            $selected_location_uuid = null;

            if (isset($user) && $user->securityArea->isNotEmpty()) {
                $first_scr_area = $user->securityArea->first();

                if ($first_scr_area && $first_scr_area->area && $first_scr_area->area->areaLocation) {
                    $selected_location_uuid = $first_scr_area->area->areaLocation->uuid;
                }
            }
        @endphp
        <div class="form-group" id="area-location-security-form" style="display: none;">
            <label>Area Location Security</label>
            <select class="form-control select2 @error('area_location_security_uuid') is-invalid @enderror" name="area_location_security_uuid" id="area-location-security-select" style="width:100%">
                <option value="">-- Pilih Lokasi Area --</option>
                @foreach ($area_location_security as $location_security)
                    <option 
                        value="{{ $location_security->uuid }}"
                        @if($selected_location_uuid == $location_security->uuid) selected @endif
                    >
                        {{ $location_security->name }}
                    </option>
                @endforeach
            </select>
            @error('area_location_security_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div> --}}

        @php
            $selected_area_location_security_uuids = [];

            if (isset($user) && $user->exists && $user->areaLocationSecurity && $user->userRole->role_id == 7) {
                $selected_area_location_security_uuids = $user->areaLocationSecurity->pluck('areaLocation.uuid')->toArray();
            }
        @endphp

        <div class="form-group" id="area-location-security-form" style="display: none;">
            <label>Area Location Security</label>
            <select id="area-location-security-select" class="form-control select2 @error('area_location_security_uuid') is-invalid @enderror" name="area_location_security_uuid[]" multiple="multiple" style="width:100%">
                @foreach ($security_area_locations as $row)
                    <option 
                        value="{{ $row->uuid }}"
                        @if(in_array($row->uuid, $selected_area_location_security_uuids)) selected @endif
                    >
                        {{ $row->name }} - ({{ $row->site->name }})
                    </option>
                @endforeach
            </select>
            @error('area_location_security_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        {{-- Housekeeping --}}
        {{-- @php
            $selected_hk_location_uuid = null;
            $selected_hk_area_uuids = [];

            if (isset($user) && $user->housekeepingArea->isNotEmpty()) {
                
                $first_hk_area = $user->housekeepingArea->first();

                if ($first_hk_area && $first_hk_area->area && $first_hk_area->area->areaLocation) {
                    $selected_hk_location_uuid = $first_hk_area->area->areaLocation->uuid;
                }

                $selected_hk_area_uuids = $user->housekeepingArea->pluck('area.uuid')->toArray();
            }
        @endphp --}}
        @php
            $selected_hk_area_location_uuids = [];
            if (isset($user) && $user->exists && $user->areaLocationHousekeeping && $user->userRole->role_id == 8) {
                $selected_hk_area_location_uuids = $user->areaLocationHousekeeping->pluck('areaLocation.uuid')->toArray();
            }
        @endphp
        {{-- <div class="form-group" id="area-location-housekeeping-form" style="display: none;">
            <label>Area Location Housekeeping</label>
            <select class="form-control select2 @error('area_location_housekeeping_uuid') is-invalid @enderror" name="area_location_housekeeping_uuid" id="area-location-housekeeping-select" style="width:100%">
                <option value="">-- Pilih Lokasi Area --</option>
                @foreach ($area_location_housekeeping as $location_housekeeping)
                    <option 
                        value="{{ $location_housekeeping->uuid }}"
                        @if($selected_hk_location_uuid == $location_housekeeping->uuid) selected @endif
                    >
                        {{ $location_housekeeping->name }}
                    </option>
                @endforeach
            </select>
            @error('area_location_housekeeping_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div> --}}

        <div class="form-group" id="area-location-housekeeping-form" style="display: none;">
            <label>Area Location Housekeeping</label>
            <select id="area-location-housekeeping-select" class="form-control select2 @error('area_location_housekeeping_uuid') is-invalid @enderror" name="area_location_housekeeping_uuid[]" multiple="multiple" style="width:100%">
                @foreach ($housekeeping_area_locations as $row)
                    <option 
                        value="{{ $row->uuid }}"
                        @if(in_array($row->uuid, $selected_hk_area_location_uuids)) selected @endif
                    >
                        {{ $row->name }} - ({{ $row->site->name }})
                    </option>
                @endforeach
            </select>
            @error('area_location_housekeeping_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>
    </div>
</div>

