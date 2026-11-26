<div class="row">
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Jenis Maintenance</label>
            <select type="text" class="form-control group-filter" id="maintenance-type-filter" >
                @if (isset($maintenance_type_filter)) {!! each_option($maintenance_type_filter, 'name', null) !!} @endif
            </select>
        </div>
    </div>

    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Tanggal</label>
            <input type="text" class="group-filter flatpickr-daterange form-controlr" placeholder="Pilih jarak tanggal" id="maintenance-date-filter" value="{{ Carbon\Carbon::now()->firstOfMonth()->timestamp }} to {{ Carbon\Carbon::now()->lastOfMonth()->timestamp }}">
        </div>
    </div>
</div>

<hr>
