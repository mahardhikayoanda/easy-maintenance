<div class="row">
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Kategori Site</label>
            <select type="text" class="form-control" id="site-category-filter" >
                @if (isset($site_category_filter)) {!! each_option($site_category_filter, 'name', null) !!} @endif
            </select>
        </div>
    </div>
</div>

<hr>
