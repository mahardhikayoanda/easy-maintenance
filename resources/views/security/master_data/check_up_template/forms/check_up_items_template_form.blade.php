<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex flex-column">
                <h3 class="card-title">Item Pengecekan Template <span class="text-danger">*</span></h3>
                <span id="check_up_items_error" class="text-danger d-none">Minimal satu item pengecekan harus
                    dipilih</span>
            </div>
            <div class="card-tools">
                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addItemModal">
                    <i class="fas fa-plus"></i> Tambah Item
                </button>
            </div>
        </div>
        <br>
        <div class="table-responsive">
            <table class="table table-striped w-100" id="checkUpItemsTable">
                <thead></thead>
                <tbody id="checkUpItemsTableBody"></tbody>
            </table>
            <div id="emptyState" style="display: none;">
                <div class="text-center py-4">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada item pengecekan yang ditambahkan</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        const INITIAL_CHECK_UP_ITEMS = {!! isset($check_up_template) ? json_encode($check_up_template->checkUpTemplateItems) : '[]' !!};
    </script>
@endpush
