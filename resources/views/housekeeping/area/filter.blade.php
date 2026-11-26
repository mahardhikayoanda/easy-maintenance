<div class="row">
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Area Location</label>
            <select type="text" class="form-control group-filter" id="area-location-filter">
                @if (isset($area_location_filter))
                    {!! each_option($area_location_filter, 'name', null) !!}
                @endif
            </select>
        </div>
    </div>
</div>
