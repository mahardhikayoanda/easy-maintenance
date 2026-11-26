<div class="row">
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Housekeeping</label>
            <select type="text" class="form-control" id="housekeeping-filter" >
                @if (isset($housekeeping)) {!! each_option($housekeeping, 'name', null) !!} @endif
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
