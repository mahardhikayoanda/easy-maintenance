<div class="row">
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Technician</label>
            <select type="text" class="form-control" id="technician-filter" >
                @if (isset($technician)) {!! each_option($technician, 'name', null) !!} @endif
            </select>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Site</label>
            <select type="text" class="form-control" id="site-filter" >
                @if (isset($site)) {!! each_option($site, 'name', null) !!} @endif
            </select>
        </div>
    </div>
</div>

<hr>
