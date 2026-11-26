<div class="row">
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Site</label>
            <select type="text" class="form-control group-filter" id="site-filter" name="site_uuid">
                @if (isset($site_filter))
                    {!! each_option($site_filter, 'name', null) !!}
                @endif
            </select>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Kategori Aset</label>
            <select type="text" class="form-control group-filter" id="asset-category-filter"
                name="asset_category_uuid">
                @if (isset($asset_category_filter))
                    {!! each_option($asset_category_filter, 'name', null) !!}
                @endif
            </select>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Sub Kategori Aset</label>
            <select type="text" class="form-control group-filter" id="asset-sub-category-filter"
                name="asset_sub_category_uuid">
                <option value="">--Pilih Kategori Aset--</option>
            </select>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Merk Aset</label>
            <select type="text" class="form-control group-filter" id="asset-brand-filter" name="asset_brand_uuid">
                @if (isset($asset_brand_filter))
                    {!! each_option($asset_brand_filter, 'name', null) !!}
                @endif
            </select>
        </div>
    </div>
</div>

<hr>
