<div class="row">
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Customer Service</label>
            <select type="text" class="form-control" id="customer-service-filter" >
                @if (isset($customer_service)) {!! each_option($customer_service, 'name', null) !!} @endif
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
