@extends('layouts.app')

@section('title', 'Pilih Kursi')

@section('content')
    @php
        $departureDate = optional($flight->departure_date)->format('d M Y') ?? '-';
        $departureTime = \Illuminate\Support\Str::substr((string) $flight->departure_time, 0, 5);
        $arrivalTime = \Illuminate\Support\Str::substr((string) $flight->arrival_time, 0, 5);
        $seatClassLabel = \Illuminate\Support\Str::of((string) $seatClass)->replace('_', ' ')->title();
    @endphp

    <div class="mx-auto max-w-4xl space-y-8">
        <header class="space-y-2">
            <p class="text-sm font-medium text-sky-400">Pemesanan</p>
            <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">Pilih Kursi Penerbangan</h1>
            <p class="text-sm text-slate-400">Pilih {{ $passengerCount }} kursi untuk kelas {{ $seatClassLabel }} Anda.</p>
        </header>

        @if ($errors->any())
            <div class="rounded-xl border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2 rounded-2xl border border-white/10 bg-slate-900/60 p-6 shadow-xl shadow-black/30 backdrop-blur-sm">
                <div class="flex justify-center gap-6 mb-8 text-sm">
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded bg-slate-800 border border-white/20"></span>
                        <span class="text-slate-300">Tersedia</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded bg-rose-500/30 border border-rose-500/50"></span>
                        <span class="text-slate-300">Terisi</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded bg-sky-500 border border-sky-600"></span>
                        <span class="text-slate-300">Dipilih</span>
                    </div>
                </div>

                <form id="seat-form" method="GET" action="{{ route('bookings.create', ['flightSchedule' => $flight->id]) }}" class="space-y-8">
                    <input type="hidden" name="seat_class" value="{{ $seatClass }}">
                    <input type="hidden" name="passenger_count" value="{{ $passengerCount }}">
                    <input type="hidden" name="back_to_results" value="{{ $backToResultsUrl }}">
                    <input type="hidden" name="back_to_detail" value="{{ $backToDetailUrl }}">
                    @foreach (($timeFilters['departure_slots'] ?? []) as $slot)
                        <input type="hidden" name="departure_slots[]" value="{{ $slot }}">
                    @endforeach
                    @foreach (($timeFilters['arrival_slots'] ?? []) as $slot)
                        <input type="hidden" name="arrival_slots[]" value="{{ $slot }}">
                    @endforeach

                    <div class="max-w-md mx-auto bg-slate-950/40 rounded-2xl p-6 border border-white/5">
                        <div class="text-center text-xs text-slate-500 uppercase tracking-widest mb-6">Bagian Depan Pesawat</div>
                        <div class="grid grid-cols-4 gap-3 justify-items-center">
                            @foreach ($allSeats as $index => $seatCode)
                                @php
                                    $isOccupied = in_array($seatCode, $occupiedSeats);
                                @endphp

                                <label class="relative flex items-center justify-center w-12 h-12 rounded-xl border transition cursor-pointer select-none
                                    @if ($isOccupied)
                                        bg-rose-500/10 border-rose-500/20 text-rose-300/40 cursor-not-allowed
                                    @else
                                        bg-slate-900/60 border-white/10 hover:border-sky-500/50 text-slate-200
                                    @endif"
                                    data-seat="{{ $seatCode }}"
                                >
                                    @if (!$isOccupied)
                                        <input type="checkbox" name="seats[]" value="{{ $seatCode }}" class="sr-only seat-checkbox">
                                    @endif
                                    <span class="text-sm font-semibold">{{ $seatCode }}</span>
                                </label>

                                @if (($index + 1) % 2 == 0 && ($index + 1) % 4 != 0)
                                    <div class="flex items-center justify-center text-xs font-bold text-slate-600 self-center">Gang</div>
                                @endif
                            @endforeach
                        </div>
                        <div class="text-center text-xs text-slate-500 uppercase tracking-widest mt-8">Bagian Belakang Pesawat</div>
                    </div>

                    <div class="flex flex-col gap-3 pt-6 sm:flex-row sm:items-center sm:justify-between border-t border-white/10">
                        <a href="{{ $backToDetailUrl }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-medium text-slate-200 transition hover:border-sky-500/40 hover:bg-sky-500/10 hover:text-white">
                            Kembali
                        </a>
                        <button type="submit" id="submit-btn" disabled class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-sky-500 to-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-500/20 transition hover:from-sky-400 hover:to-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed">
                            Lanjutkan Isi Data
                        </button>
                    </div>
                </form>
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-5 shadow-xl shadow-black/20 backdrop-blur-sm">
                    <h2 class="text-sm font-semibold text-white uppercase tracking-wider mb-4 text-sky-400">Ringkasan Penerbangan</h2>
                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="text-slate-500 uppercase text-xs block">Nomor Penerbangan</span>
                            <span class="font-bold text-white">{{ $flight->flight_number }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 uppercase text-xs block">Rute</span>
                            <span class="font-medium text-slate-200">{{ $flight->origin }} → {{ $flight->destination }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 uppercase text-xs block">Tanggal Keberangkatan</span>
                            <span class="font-medium text-slate-200">{{ $departureDate }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 uppercase text-xs block">Waktu</span>
                            <span class="font-medium text-slate-200">{{ $departureTime }} - {{ $arrivalTime }}</span>
                        </div>
                        <div class="border-t border-white/5 pt-3">
                            <span class="text-slate-500 uppercase text-xs block">Jumlah Kursi Dipilih</span>
                            <span id="selected-count" class="font-bold text-sky-400">0</span> / {{ $passengerCount }}
                        </div>
                        <div>
                            <span class="text-slate-500 uppercase text-xs block">Kursi Terpilih</span>
                            <span id="selected-list" class="font-bold text-white">-</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            (function () {
                const maxCount = {{ $passengerCount }};
                const checkboxes = document.querySelectorAll('.seat-checkbox');
                const submitBtn = document.getElementById('submit-btn');
                const selectedCountEl = document.getElementById('selected-count');
                const selectedListEl = document.getElementById('selected-list');

                function updateSelection() {
                    const checkedCheckboxes = Array.from(checkboxes).filter(cb => cb.checked);
                    const count = checkedCheckboxes.length;

                    selectedCountEl.textContent = count;

                    if (count > 0) {
                        selectedListEl.textContent = checkedCheckboxes.map(cb => cb.value).join(', ');
                    } else {
                        selectedListEl.textContent = '-';
                    }

                    checkboxes.forEach(cb => {
                        if (!cb.checked) {
                            cb.disabled = count >= maxCount;
                            const label = cb.closest('label');
                            if (cb.disabled) {
                                label.classList.add('opacity-50');
                            } else {
                                label.classList.remove('opacity-50');
                            }
                        }
                    });

                    checkboxes.forEach(cb => {
                        const label = cb.closest('label');
                        if (cb.checked) {
                            label.classList.remove('bg-slate-900/60', 'border-white/10');
                            label.classList.add('bg-sky-500', 'border-sky-600');
                        } else {
                            label.classList.remove('bg-sky-500', 'border-sky-600');
                            label.classList.add('bg-slate-900/60', 'border-white/10');
                        }
                    });

                    submitBtn.disabled = count !== maxCount;
                }

                checkboxes.forEach(cb => {
                    cb.addEventListener('change', updateSelection);
                });

                updateSelection();
            })();
        </script>
    @endpush
@endsection
