<div class="row col-12 pr-0 @if (isset($maintenance_schedule) and $maintenance_schedule->maintenance_type_id == 2 or old('maintenance_type_id') == 2) display-none @endif" id="schedule-form">
    <div class="col-12 pr-0">
        <hr />
    </div>

    <div class="row pr-0 col-12" id="maintenance-recurring-container">
        @if (isset($maintenance_schedule) and $maintenance_schedule->maintenance_type_id == 1)
            <div class="col-12 form-group pr-0">
                <label>Tanggal Maintenance</label>
                <input type="text" class="flatpickr-datetime form-control" name="datetime" id="maintenance-date"
                    value="{{ $maintenance_schedule->datetime }}">
            </div>
        @endif

        @if (!isset($maintenance_schedule))
            <div class="form-group col-12 pr-0">
                <label>Jenis Siklus</label>
                <select type="text" class="form-control @error('cycle_type') is-invalid @enderror" id="cycle-type"
                    name="cycle_type" style="width:100%"
                    value="{{ isset($maintenance_schedule) ? $maintenance_schedule->cycle_type : 'daily' }}">
                    <option selected value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly">Monthly</option>
                    <option value="yearly">Yearly</option>
                </select>
            </div>


            <!-- Daily Schedule -->
            <div class="col-12 pr-0" id="daily-schedule">
                <h5 class="text-primary my-3 mb-1">Konfigurasi Pemeliharaan Harian</h5>
                <div class="row">
                    <div class="col-4 form-group">
                        <label>Pilih Tanggal Mulai</label>
                        <input type="text"
                            class="flatpickr-datetime form-control @error('start_date') is-invalid @enderror"
                            placeholder="Masukkan Tanggal Mulai" name="daily_start_date" id="daily-start-date"
                            value="{{ isset($maintenance_schedule) ? $maintenance_schedule->daily_start_date : '' }}">
                        </input>
                    </div>
                    <div class="col-4 form-group">
                        <label>Pilih Tanggal Selesai</label>
                        <input type="text"
                            class="flatpickr-datetime form-control @error('end_date') is-invalid @enderror"
                            placeholder="Masukkan Tanggal Selesai" name="daily_end_date" id="daily-end-date"
                            value="{{ isset($maintenance_schedule) ? $maintenance_schedule->daily_end_date : '' }}"
                            disabled>
                    </div>
                    <div class="col-4 form-group">
                        <label>Pilih Waktu</label>
                        <input type="text" class="flatpickr-time form-control @error('time') is-invalid @enderror"
                            placeholder="Masukkan Waktu" name="daily_time" id="daily-time"
                            value="{{ isset($maintenance_schedule) ? $maintenance_schedule->daily_time : '' }}">
                    </div>
                </div>
            </div>

            {{-- Weekly Schedule --}}
            <div class="col-12 pr-0" id="weekly-schedule" style="display: none;">
                <h5 class="text-primary my-3 mb-1">Konfigurasi Pemeliharaan Mingguan</h5>
                <div class="row">
                    <div class="col-4 form-group">
                        <label>Pilih Tanggal Mulai</label>
                        <input type="text"
                            class="flatpickr-week form-control @error('start_date') is-invalid @enderror"
                            placeholder="Masukkan Tanggal Mulai" name="weekly_start_date" id="weekly-start-date"
                            value="{{ isset($maintenance_schedule) ? $maintenance_schedule->weekly_start_date : '' }}"
                            data-min-date="{{ date('Y-m-d') }}">
                        </input>
                    </div>
                    <div class="col-4 form-group">
                        <label>Pilih Tanggal Selesai</label>
                        <input type="text"
                            class="flatpickr-week form-control @error('end_date') is-invalid @enderror"
                            placeholder="Masukkan Tanggal Selesai" name="weekly_end_date" id="weekly-end-date"
                            value="{{ isset($maintenance_schedule) ? $maintenance_schedule->weekly_end_date : '' }}"
                            disabled>
                    </div>
                    <div class="col-4 form-group">
                        <label>Pilih Waktu</label>
                        <input type="text" class="flatpickr-time form-control @error('time') is-invalid @enderror"
                            placeholder="Masukkan Waktu" name="weekly_time" id="weekly-time"
                            value="{{ isset($maintenance_schedule) ? $maintenance_schedule->weekly_time : '' }}">
                    </div>
                </div>

                <div class="d-flex mb-2">
                    <div style="width: 3px; height: 24px;" class="bg-primary"></div>
                    <p class="font-bold mb-0 text-bold ml-2">Pilih hari untuk pemeliharaan rutin mingguan</p>
                </div>
                <div class="d-flex flex-wrap row-gap-2 mb-4" id="weekly-days"></div>
            </div>

            {{-- Monthly Schedule --}}
            <div class="col-12 pr-0" id="monthly-schedule" style="display: none;">
                <h5 class="text-primary my-3 mb-1">Konfigurasi Pemeliharaan Bulanan</h5>
                <div class="row">
                    <div class="col-4 form-group">
                        <label>Pilih Bulan Mulai</label>
                        <input type="text"
                            class="flatpickr-week form-control @error('start_date') is-invalid @enderror"
                            placeholder="Masukkan Bulan Mulai" name="monthly_start_date" id="monthly-start-date"
                            value="{{ isset($maintenance_schedule) ? $maintenance_schedule->monthly_start_date : '' }}"
                            data-min-date="{{ date('Y-m-d') }}">
                        </input>
                    </div>
                    <div class="col-4 form-group">
                        <label>Pilih Bulan Selesai</label>
                        <input type="text"
                            class="flatpickr-week form-control @error('end_date') is-invalid @enderror"
                            placeholder="Masukkan Bulan Selesai" name="monthly_end_date" id="monthly-end-date"
                            value="{{ isset($maintenance_schedule) ? $maintenance_schedule->monthly_end_date : '' }}"
                            disabled>
                    </div>
                    <div class="col-4 form-group">
                        <label>Pilih Waktu</label>
                        <input type="text" class="flatpickr-time form-control @error('time') is-invalid @enderror"
                            placeholder="Masukkan Waktu" name="monthly_time" id="monthly-time"
                            value="{{ isset($maintenance_schedule) ? $maintenance_schedule->monthly_time : '' }}">
                    </div>
                </div>

                <div class="d-flex mb-3">
                    <div style="width: 3px; height: 24px;" class="bg-primary"></div>
                    <p class="font-bold mb-0 text-bold ml-2">Pilih bulan untuk pemeliharaan rutin bulanan</p>
                </div>
                <div class="row px-0 mb-4" id="monthly-months"></div>
            </div>

            {{-- Yearly Schedule --}}
            <div class="col-12 pr-0" id="yearly-schedule" style="display: none;">
                <h5 class="text-primary my-3 mb-1">Konfigurasi Pemeliharaan Tahunan</h5>
                <div class="row">
                    <div class="col-4 form-group">
                        <label>Pilih Tahun Mulai</label>
                        <select name="yearly_start" id="yearly-select-start" class="form-control"
                            style="width: 100%;">
                            <option value="">--Pilih Tahun--</option>
                            @for ($i = date('Y') - 5; $i <= date('Y') + 10; $i++)
                                <option value="{{ $i }}"
                                    {{ isset($maintenance_schedule) && $maintenance_schedule->yearly_start_date == $i ? 'selected' : '' }}>
                                    {{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-4 form-group">
                        <label>Pilih Tahun Selesai</label>
                        <select name="yearly_end" id="yearly-select-end" class="form-control" style="width: 100%;">
                            <option value="">--Pilih Tahun--</option>
                            @for ($i = date('Y') - 5; $i <= date('Y') + 10; $i++)
                                <option value="{{ $i }}"
                                    {{ isset($maintenance_schedule) && $maintenance_schedule->yearly_end_date == $i ? 'selected' : '' }}>
                                    {{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-4 form-group">
                        <label>Pilih Waktu</label>
                        <input type="text" class="flatpickr-time form-control @error('time') is-invalid @enderror"
                            placeholder="Masukkan Waktu" name="yearly_time" id="yearly-time"
                            value="{{ isset($maintenance_schedule) ? $maintenance_schedule->yearly_time : old('yearly_time') }}">
                    </div>
                </div>

                <div class="d-flex mb-3">
                    <div style="width: 3px; height: 24px;" class="bg-primary"></div>
                    <p class="font-bold mb-0 text-bold ml-2">Pilih tahun untuk pemeliharaan rutin tahunan</p>
                </div>
                <div class="row px-0 mb-4" id="yearly-years"></div>
            </div>

            <div class="col-12 form-group pr-0">
                <label>Catatan Pemeliharaan</label>
                <textarea class="form-control" name="description" id="description" rows="3">{{ isset($maintenance_schedule) ? $maintenance_schedule->description : old('description') }}</textarea>
            </div>
        @endif
    </div>
</div>

@push('js')
    <script>
        const DAYS = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const DAYS_ENG = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    </script>
    <script src="{{ asset('js/page/page-maintenance-schedule-recurring.js') }}"></script>
    <script src="{{ asset('js/page/page-maintenance-schedule-site-assets.js') }}"></script>
@endpush
