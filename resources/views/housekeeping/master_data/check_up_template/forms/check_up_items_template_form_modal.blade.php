<!-- Modal for Adding Check Up Items -->
<div class="modal fade" id="addItemModal" tabindex="-1" role="dialog" aria-labelledby="addItemModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addItemModalLabel">Tambah Item Pengecekan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="checkUpItemSelect">Pilih Item Pengecekan <span class="text-danger">*</span></label>
                    <select class="form-control select2" id="checkUpItemSelect" style="width: 100%;" multiple>
                        @if (isset($available_check_up_items))
                            @foreach ($available_check_up_items as $item)
                                <option value="{{ $item->uuid }}" data-code="{{ $item->code }}"
                                    data-conditions="{{ $item->checkUpItemConditions->map(function ($condition) {return $condition->condition;})->join(', ') }}"
                                    data-description="{{ $item->title ?: '-' }}">
                                    {{ $item->code }} - {{ $item->title }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    <small class="form-text text-muted">Anda dapat memilih lebih dari satu item</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="addSelectedItems">Tambah Item Terpilih</button>
            </div>
        </div>
    </div>
</div>
