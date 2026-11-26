{{-- create modal delete by date range --}}
<div class="modal fade" id="delete-by-date-range-modal" tabindex="-1" aria-labelledby="delete-by-date-range-modal-label"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="delete-by-date-range-modal-label">Delete by date range</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="delete-by-date-range-form">
                    <div class="form-group">
                        <label for="delete-site-filter">Site</label>
                        <select class="form-control form-select" id="delete-site-filter" name="delete-site-filter"
                            style="width: 100%">
                            <option value="">Select Site</option>
                            @foreach ($site_filter as $site)
                                <option value="{{ $site->uuid }}">{{ $site->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="upkeep-schedule-date-range">Upkeep Schedule Date Range</label>
                        <input type="text" class="form-control flatpickr-daterange"
                            id="upkeep-schedule-delete-date-range" name="upkeep-schedule-date-range">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-info" id="preview-delete-count">Preview Count</button>
                <button type="button" class="btn btn-danger" id="delete-by-date-range-confirm">Delete</button>
            </div>
        </div>
    </div>
</div>
