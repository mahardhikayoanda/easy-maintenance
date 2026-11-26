<div class="row">
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Security</label>
            <select type="text" class="form-control" id="security-filter" >
                @if (isset($security)) {!! each_option($security, 'name', null) !!} @endif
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
