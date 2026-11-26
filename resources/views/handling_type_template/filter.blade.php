

<div class="row">
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Site</label>
            <select type="text" class="form-control" id="site-filter" >
                @if (isset($site_filter)) {!! each_option($site_filter, 'name', null) !!} @endif
            </select>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Kategori Aset</label>
            <select type="text" class="form-control" id="asset-category-filter" >
                @if (isset($asset_category_filter)) {!! each_option($asset_category_filter, 'name', null) !!} @endif
            </select>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Sub Kategori Aset</label>
            <select type="text" class="form-control" id="asset-sub-category-filter" >
                @if (isset($asset_sub_category_filter)) {!! each_option($asset_sub_category_filter, 'name', null) !!} @endif
            </select>
        </div>
    </div>
</div>

<hr>
