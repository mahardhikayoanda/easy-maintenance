<div class="row">
    <div class="col-12 col-lg-4">
        <div class="form-group">
            <label for="status-filter">Status</label>
            <select class="form-control grou-fiilter" id="status-filter">
                <option value="">Semua</option>
                @foreach (App\Enums\MasterData\CheckUpItemStatus::cases() as $status)
                    <option value="{{ $status->value }}">{{ $status->label() }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
