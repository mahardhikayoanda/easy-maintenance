<div class="modal fade" id="reject-modal" tabindex="-1" aria-labelledby="reject-modal-label" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reject-modal-label">Reject Upkeep Areas</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="reject-form" method="post"
                    action="{{ route('housekeeping.upkeep-area-detail.reject-multiple', ['upkeep_schedule_uuid' => $upkeep_schedule_uuid]) }}">
                    @method('PUT')
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Select upkeep areas to reject:</label>
                        <div id="upkeep-areas-list">
                            <!-- Dynamic content will be loaded here -->
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="submit-reject">Reject Selected</button>
            </div>
        </div>
    </div>
</div>
