
<div class="row">
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Role</label>
            <select type="text" class="form-control" id="role-filter" >
                @if (isset($role)) {!! each_option($role, 'name', null) !!} @endif
            </select>
        </div>
    </div>
</div>

<hr>
