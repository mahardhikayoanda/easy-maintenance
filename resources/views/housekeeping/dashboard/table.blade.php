<div class="card">
    <div class="card-header">
        <h3 class="card-title">Housekeeping Statistics</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12 col-md-3">
                <div class="form-group">
                    @php
                        $months = App\Helpers\DateTime::getArrayOfMonths();
                    @endphp
                    <label>Month</label>
                    <select type="text" class="form-control statistic-table-group-filter" id="month-filter">
                        @foreach ($months as $index => $month)
                            <option value="{{ $index }}" @if ($index == (int) now()->format('m')) selected @endif>
                                {{ $month }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label>Category</label>
                    <select type="text" class="form-control statistic-table-group-filter" id="category-filter">
                        <option value="Kehadiran" selected>Kehadiran</option>
                        <option value="Perawatan">Perawatan</option>
                        <option value="Komplain">Komplain</option>
                    </select>
                </div>
            </div>
        </div>
        <hr>
        <table id="datatable-dashboard" class="table table-md table-hover dt-responsive nowrap" width="100%">
            <thead>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>
