@extends('layouts.app')

@section('title', 'Pesan Kamar')

@section('content')

{{-- ===== Header halaman ===== --}}
<div class="container-fluid page-header mb-5 p-0" style="background-image: url('{{ asset('assets/img/carousel-1.jpg') }}');">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="display-3 text-white mb-3 animated slideInDown">Pesan Kamar</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center text-uppercase">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Pesan Kamar</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

{{-- ===== Form pemesanan 1 kolom vertikal ===== --}}
<div class="container-xxl py-4 pb-5">
    <div class="container pb-5">
        <div class="text-center mb-5 wow fadeInUp" data-wow-delay="0.1s">
            <span class="label-archata d-block mb-2">Reservasi Kamar</span>
            <h1 class="display-5 mb-2" style="color: var(--hijau);">Lengkapi Masa Menginap Anda</h1>
            <p class="text-muted mb-0">Isi detail tamu, jadwal menginap, dan layanan tambahan dalam satu langkah mudah.</p>
        </div>

        <div class="booking-wrapper">
            @if ($errors->any())
                <div class="alert alert-danger rounded-3 mb-4">
                    <div class="fw-semibold mb-1">Mohon periksa kembali isian formulir Anda:</div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $kamarTerpilih = old('kamar', request('kamar'));
                $saldoPoinUser = auth()->check() ? (int) (auth()->user()->poin ?? 0) : 0;
            @endphp

            <form action="{{ route('booking.store') }}" method="POST" id="form-booking">
                @csrf

                {{-- 1. DATA TAMU --}}
                <div class="booking-card">
                    <div class="booking-section-header">
                        <span class="booking-step-badge">1</span>
                        <div>
                            <h2 class="booking-section-title">Data Tamu</h2>
                            <p class="booking-section-subtitle">Informasi identitas utama untuk konfirmasi reservasi</p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nama" class="booking-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('nama_tamu') is-invalid @enderror"
                                   id="nama"
                                   name="nama_tamu"
                                   value="{{ old('nama_tamu', auth()->user()->name ?? '') }}"
                                   placeholder="Masukkan nama lengkap"
                                   required>
                            @error('nama_tamu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="booking-label">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', auth()->user()->email ?? '') }}"
                                   placeholder="nama@email.com"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="no_hp" class="booking-label">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="tel"
                                   class="form-control @error('no_hp') is-invalid @enderror"
                                   id="no_hp"
                                   name="no_hp"
                                   value="{{ old('no_hp') }}"
                                   placeholder="Contoh: 081234567890"
                                   required>
                            <span class="booking-help-text">Gunakan nomor aktif yang sesuai dengan identitas saat proses check-in.</span>
                            @error('no_hp')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- 2. TANGGAL & KAMAR --}}
                <div class="booking-card">
                    <div class="booking-section-header">
                        <span class="booking-step-badge">2</span>
                        <div>
                            <h2 class="booking-section-title">Tanggal &amp; Tipe Kamar</h2>
                            <p class="booking-section-subtitle">Tentukan jadwal menginap, jumlah tamu, dan pilihan kamar</p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="checkin" class="booking-label">Tanggal Check-in <span class="text-danger">*</span></label>
                            <input type="date"
                                   class="form-control hitung-total @error('check_in') is-invalid @enderror"
                                   id="checkin"
                                   name="check_in"
                                   value="{{ old('check_in', date('Y-m-d')) }}"
                                   min="{{ date('Y-m-d') }}"
                                   required>
                            @error('check_in')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="checkout" class="booking-label">Tanggal Check-out <span class="text-danger">*</span></label>
                            <input type="date"
                                   class="form-control hitung-total @error('check_out') is-invalid @enderror"
                                   id="checkout"
                                   name="check_out"
                                   value="{{ old('check_out', date('Y-m-d', strtotime('+1 day'))) }}"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   required>
                            @error('check_out')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <div class="durasi-badge" id="durasi-box">
                                <span><i class="fa fa-moon me-2 text-primary"></i>Durasi Menginap</span>
                                <strong id="teks-durasi">1 malam</strong>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="dewasa" class="booking-label">Tamu Dewasa</label>
                            <select class="form-select" id="dewasa" name="dewasa">
                                <option value="1" {{ old('dewasa') == '1' ? 'selected' : '' }}>1 Dewasa</option>
                                <option value="2" {{ old('dewasa', '2') == '2' ? 'selected' : '' }}>2 Dewasa</option>
                                <option value="3" {{ old('dewasa') == '3' ? 'selected' : '' }}>3 Dewasa</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="anak" class="booking-label">Anak-anak</label>
                            <select class="form-select" id="anak" name="anak">
                                <option value="0" {{ old('anak', '0') == '0' ? 'selected' : '' }}>Tanpa Anak</option>
                                <option value="1" {{ old('anak') == '1' ? 'selected' : '' }}>1 Anak</option>
                                <option value="2" {{ old('anak') == '2' ? 'selected' : '' }}>2 Anak</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="kamar" class="booking-label">Tipe Kamar <span class="text-danger">*</span></label>
                            <select class="form-select hitung-total @error('kamar') is-invalid @enderror" id="kamar" name="kamar" required>
                                <option value="" disabled {{ empty($kamarTerpilih) ? 'selected' : '' }}>-- Pilih tipe kamar --</option>
                                @foreach($rooms as $room)
                                    @php
                                        $fotoRoom = ltrim($room->foto_utama ?: 'assets/img/room-1.jpg', '/');
                                        if (!\Illuminate\Support\Str::startsWith($fotoRoom, ['assets/', 'storage/'])) {
                                            $fotoRoom = 'assets/' . (\Illuminate\Support\Str::startsWith($fotoRoom, 'img/') ? $fotoRoom : 'img/' . $fotoRoom);
                                        }
                                        $dipilih = $kamarTerpilih === $room->nama || $kamarTerpilih === $room->slug;
                                    @endphp
                                    <option value="{{ $room->nama }}"
                                            data-harga="{{ $room->harga }}"
                                            data-nama="{{ $room->nama }}"
                                            data-kapasitas="{{ collect([$room->kapasitas, $room->ukuran, $room->bed])->filter()->implode(' • ') }}"
                                            data-foto="{{ asset($fotoRoom) }}"
                                            {{ $dipilih ? 'selected' : '' }}>
                                        {{ $room->nama }} — Rp {{ number_format($room->harga, 0, ',', '.') }} / malam
                                    </option>
                                @endforeach
                            </select>
                            @error('kamar')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror

                            {{-- Kartu info kecil kamar terpilih --}}
                            <div class="kamar-preview-box" id="kamar-preview">
                                <img src="" alt="Foto Kamar Terpilih" class="kamar-preview-img" id="preview-foto">
                                <div>
                                    <h3 class="kamar-preview-title" id="preview-nama"></h3>
                                    <p class="kamar-preview-meta" id="preview-kapasitas"></p>
                                    <p class="mb-0 mt-1 fw-semibold" style="color: var(--emas);" id="preview-harga"></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="pesan" class="booking-label">Permintaan Khusus (Opsional)</label>
                            <textarea class="form-control"
                                      id="pesan"
                                      name="permintaan"
                                      rows="3"
                                      placeholder="Contoh: Kamar bebas asap rokok, lantai atas, atau check-in lebih awal">{{ old('permintaan') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- 3. LAYANAN TAMBAHAN (ANTAR JEMPUT) --}}
                <div class="booking-card">
                    <div class="booking-section-header">
                        <span class="booking-step-badge">3</span>
                        <div>
                            <h2 class="booking-section-title">Layanan Tambahan</h2>
                            <p class="booking-section-subtitle">Pilih fasilitas tambahan dan layanan penjemputan dari dan menuju bandara</p>
                        </div>
                    </div>

                    @if($addons->isNotEmpty())
                        @foreach($addons as $addon)
                            <label class="booking-option-card addon-card" for="addon-{{ $addon->id }}">
                                <div class="d-flex justify-content-between align-items-start gap-3">
                                    <div class="d-flex align-items-start gap-3">
                                        <input class="form-check-input booking-option-checkbox hitung-total addon-check"
                                               type="checkbox"
                                               id="addon-{{ $addon->id }}"
                                               name="addons[]"
                                               value="{{ $addon->id }}"
                                               data-nama="{{ $addon->nama }}"
                                               data-harga="{{ $addon->harga }}"
                                               data-satuan="{{ $addon->satuan }}"
                                               {{ in_array($addon->id, (array) old('addons', [])) ? 'checked' : '' }}>
                                        <div>
                                            <span class="booking-option-title">{{ $addon->nama }}</span>
                                            <span class="booking-option-desc">{{ $addon->deskripsi ?: 'Fasilitas tambahan Hotel Archata.' }}</span>
                                        </div>
                                    </div>
                                    <span class="booking-saldo-badge">Rp {{ number_format($addon->harga, 0, ',', '.') }} / {{ $addon->satuan === 'per malam' ? 'malam' : 'sekali' }}</span>
                                </div>
                            </label>
                        @endforeach
                    @endif

                    <label class="booking-option-card" id="card-antar-jemput" for="antar_jemput">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <input class="form-check-input booking-option-checkbox hitung-total"
                                       type="checkbox"
                                       id="antar_jemput"
                                       name="antar_jemput"
                                       value="1"
                                       {{ old('antar_jemput') ? 'checked' : '' }}>
                                <div>
                                    <span class="booking-option-title">Layanan Antar Jemput Bandara</span>
                                    <span class="booking-option-desc">Penjemputan pribadi menggunakan armada nyaman dari atau ke Bandara Sultan Syarif Kasim II Pekanbaru.</span>
                                </div>
                            </div>
                            <span class="booking-price-badge">Rp 150.000</span>
                        </div>
                    </label>

                    <div id="detail-jemput" class="detail-jemput-panel">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="arah_jemput" class="booking-label">Rute Perjalanan</label>
                                <select class="form-select" id="arah_jemput" name="arah_jemput">
                                    <option value="Jemput dari Bandara" {{ old('arah_jemput') === 'Jemput dari Bandara' ? 'selected' : '' }}>Jemput dari Bandara Sultan Syarif Kasim II</option>
                                    <option value="Antar ke Bandara" {{ old('arah_jemput') === 'Antar ke Bandara' ? 'selected' : '' }}>Antar ke Bandara Sultan Syarif Kasim II</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="waktu_jemput" class="booking-label">Tanggal &amp; Jam Penjemputan</label>
                                <input type="datetime-local"
                                       class="form-control"
                                       id="waktu_jemput"
                                       name="waktu_jemput"
                                       value="{{ old('waktu_jemput') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="no_penerbangan" class="booking-label">Nomor Penerbangan (Opsional)</label>
                                <input type="text"
                                       class="form-control"
                                       id="no_penerbangan"
                                       name="no_penerbangan"
                                       value="{{ old('no_penerbangan') }}"
                                       placeholder="Contoh: GA 204">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 4. POIN REWARD --}}
                <div class="booking-card">
                    <div class="booking-section-header">
                        <span class="booking-step-badge">4</span>
                        <div>
                            <h2 class="booking-section-title">Poin Reward</h2>
                            <p class="booking-section-subtitle">Gunakan poin keanggotaan Archata Anda untuk potongan langsung</p>
                        </div>
                    </div>

                    <label class="booking-option-card" id="card-tukar-poin" for="tukar_poin">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <input class="form-check-input booking-option-checkbox hitung-total"
                                       type="checkbox"
                                       id="tukar_poin"
                                       name="tukar_poin"
                                       value="1"
                                       {{ old('tukar_poin') ? 'checked' : '' }}>
                                <div>
                                    <span class="booking-option-title">Tukar 500 Poin Reward</span>
                                    <span class="booking-option-desc">Dapatkan potongan harga langsung sebesar Rp 50.000 pada total tagihan reservasi ini.</span>
                                </div>
                            </div>
                            <span class="booking-saldo-badge">Saldo: {{ number_format($saldoPoinUser, 0, ',', '.') }} Poin</span>
                        </div>
                    </label>
                </div>

                {{-- 5. RINGKASAN PEMESANAN & TOMBOL KONFIRMASI --}}
                <div class="booking-summary-card">
                    <div class="booking-section-header">
                        <span class="booking-step-badge">5</span>
                        <div>
                            <h2 class="booking-section-title">Ringkasan Pemesanan</h2>
                            <p class="booking-section-subtitle">Periksa kembali rincian biaya sebelum melanjutkan pembayaran</p>
                        </div>
                    </div>

                    {{-- Keadaan Kosong (sebelum kamar dipilih atau tanggal tidak valid) --}}
                    <div class="summary-empty-state" id="summary-empty">
                        <i class="fa fa-calendar-check summary-empty-icon"></i>
                        <p class="mb-0 fw-medium" id="summary-empty-text">
                            Pilih tipe kamar dan tanggal menginap untuk melihat rincian harga
                        </p>
                    </div>

                    {{-- Rincian Harga (muncul setelah kamar & tanggal valid) --}}
                    <div class="summary-detail-box" id="summary-detail">
                        <div class="summary-row">
                            <span id="label-kamar">Kamar</span>
                            <span class="fw-medium" id="harga-kamar"></span>
                        </div>
                        <div id="rows-addons"></div>
                        <div class="summary-row d-none" id="row-jemput">
                            <span>Antar jemput bandara</span>
                            <span class="fw-medium" id="harga-jemput"></span>
                        </div>
                        <div class="summary-row text-success d-none" id="row-poin">
                            <span>Potongan poin reward (500 Poin)</span>
                            <span class="fw-medium" id="harga-poin"></span>
                        </div>

                        <div class="summary-total-row mb-4">
                            <span class="summary-total-label">Total Pembayaran</span>
                            <span class="summary-total-amount" id="total-bayar"></span>
                        </div>
                    </div>

                    <button class="btn btn-primary btn-booking-submit w-100" type="submit" id="btn-submit-booking" disabled>
                        Konfirmasi Pemesanan <i class="fa fa-arrow-right ms-2"></i>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        const BIAYA_JEMPUT = 150000;
        const POTONGAN_POIN = 50000;

        const selectKamar = document.getElementById('kamar');
        const inputCheckin = document.getElementById('checkin');
        const inputCheckout = document.getElementById('checkout');
        const checkJemput = document.getElementById('antar_jemput');
        const checkPoin = document.getElementById('tukar_poin');

        const durasiBox = document.getElementById('durasi-box');
        const teksDurasi = document.getElementById('teks-durasi');

        const previewBox = document.getElementById('kamar-preview');
        const previewFoto = document.getElementById('preview-foto');
        const previewNama = document.getElementById('preview-nama');
        const previewKapasitas = document.getElementById('preview-kapasitas');
        const previewHarga = document.getElementById('preview-harga');

        const cardJemput = document.getElementById('card-antar-jemput');
        const detailJemput = document.getElementById('detail-jemput');
        const cardPoin = document.getElementById('card-tukar-poin');

        const summaryEmpty = document.getElementById('summary-empty');
        const summaryEmptyText = document.getElementById('summary-empty-text');
        const summaryDetail = document.getElementById('summary-detail');
        const btnSubmit = document.getElementById('btn-submit-booking');

        function formatRupiah(angka) {
            return 'Rp ' + Math.max(0, angka).toLocaleString('id-ID');
        }

        function hitungMalam() {
            if (!inputCheckin.value || !inputCheckout.value) {
                return 0;
            }
            const tglMasuk = new Date(inputCheckin.value + 'T00:00:00');
            const tglKeluar = new Date(inputCheckout.value + 'T00:00:00');
            const selisihHari = Math.round((tglKeluar - tglMasuk) / (1000 * 60 * 60 * 24));
            return isNaN(selisihHari) ? 0 : selisihHari;
        }

        function perbaruiTampilan() {
            const optionTerpilih = selectKamar.options[selectKamar.selectedIndex];
            const kodeKamar = selectKamar.value;
            const hargaPerMalam = optionTerpilih ? parseInt(optionTerpilih.getAttribute('data-harga') || '0', 10) : 0;

            // Pratinjau kamar terpilih
            if (kodeKamar && hargaPerMalam > 0) {
                previewFoto.src = optionTerpilih.getAttribute('data-foto') || '';
                previewNama.textContent = optionTerpilih.getAttribute('data-nama') || kodeKamar;
                previewKapasitas.textContent = optionTerpilih.getAttribute('data-kapasitas') || '';
                previewHarga.textContent = formatRupiah(hargaPerMalam) + ' / malam';
                previewBox.classList.add('is-visible');
            } else {
                previewBox.classList.remove('is-visible');
            }

            // Status visual opsi tambahan
            const pakaiJemput = checkJemput.checked;
            const pakaiPoin = checkPoin.checked;
            cardJemput.classList.toggle('is-checked', pakaiJemput);
            detailJemput.classList.toggle('is-visible', pakaiJemput);
            cardPoin.classList.toggle('is-checked', pakaiPoin);

            // Validasi tanggal
            const jumlahMalam = hitungMalam();
            const tanggalValid = jumlahMalam >= 1;

            if (!inputCheckin.value || !inputCheckout.value) {
                durasiBox.classList.remove('is-invalid-date');
                teksDurasi.textContent = 'Pilih tanggal check-in dan check-out';
            } else if (!tanggalValid) {
                durasiBox.classList.add('is-invalid-date');
                teksDurasi.textContent = 'Tanggal check-out harus setelah tanggal check-in';
            } else {
                durasiBox.classList.remove('is-invalid-date');
                teksDurasi.textContent = jumlahMalam + ' malam';
            }

            // Kondisi kosong vs rincian harga
            if (!kodeKamar || !tanggalValid) {
                summaryEmptyText.textContent = !tanggalValid && inputCheckin.value && inputCheckout.value
                    ? 'Tanggal check-out harus setelah tanggal check-in untuk menghitung biaya'
                    : 'Pilih tipe kamar dan tanggal menginap untuk melihat rincian harga';

                summaryEmpty.style.display = 'block';
                summaryDetail.classList.remove('is-visible');
                btnSubmit.disabled = true;
                return;
            }

            const subtotalKamar = hargaPerMalam * jumlahMalam;
            // Fasilitas tambahan yang dicentang
            let subtotalAddon = 0;
            const rowsAddons = document.getElementById('rows-addons');
            rowsAddons.innerHTML = '';
            document.querySelectorAll('.addon-check').forEach(function (cb) {
                cb.closest('.booking-option-card').classList.toggle('is-checked', cb.checked);
                if (!cb.checked) { return; }
                const pengali = cb.dataset.satuan === 'per malam' ? jumlahMalam : 1;
                const subtotal = parseInt(cb.dataset.harga, 10) * pengali;
                subtotalAddon += subtotal;
                const baris = document.createElement('div');
                baris.className = 'summary-row';
                const label = document.createElement('span');
                label.textContent = cb.dataset.nama + (pengali > 1 ? ' (' + pengali + ' malam)' : '');
                const nilai = document.createElement('span');
                nilai.className = 'fw-medium';
                nilai.textContent = formatRupiah(subtotal);
                baris.appendChild(label);
                baris.appendChild(nilai);
                rowsAddons.appendChild(baris);
            });

            const totalKotor = subtotalKamar + subtotalAddon + (pakaiJemput ? BIAYA_JEMPUT : 0);
            const totalAkhir = Math.max(0, totalKotor - (pakaiPoin ? POTONGAN_POIN : 0));

            document.getElementById('label-kamar').textContent =
                (optionTerpilih.getAttribute('data-nama') || 'Kamar ' + kodeKamar) + ' (' + jumlahMalam + ' malam)';
            document.getElementById('harga-kamar').textContent = formatRupiah(subtotalKamar);

            const rowJemput = document.getElementById('row-jemput');
            if (pakaiJemput) {
                rowJemput.classList.remove('d-none');
                document.getElementById('harga-jemput').textContent = formatRupiah(BIAYA_JEMPUT);
            } else {
                rowJemput.classList.add('d-none');
            }

            const rowPoin = document.getElementById('row-poin');
            if (pakaiPoin) {
                rowPoin.classList.remove('d-none');
                document.getElementById('harga-poin').textContent = '- ' + formatRupiah(POTONGAN_POIN);
            } else {
                rowPoin.classList.add('d-none');
            }

            document.getElementById('total-bayar').textContent = formatRupiah(totalAkhir);

            summaryEmpty.style.display = 'none';
            summaryDetail.classList.add('is-visible');
            btnSubmit.disabled = false;
        }

        // Perbarui batas minimal check-out saat check-in berubah
        inputCheckin.addEventListener('change', function () {
            if (inputCheckin.value) {
                const besok = new Date(inputCheckin.value + 'T00:00:00');
                besok.setDate(besok.getDate() + 1);
                const minCheckout = besok.toISOString().split('T')[0];
                inputCheckout.min = minCheckout;
            }
            perbaruiTampilan();
        });

        document.querySelectorAll('.hitung-total').forEach(function (el) {
            el.addEventListener('change', perbaruiTampilan);
        });

        window.addEventListener('DOMContentLoaded', perbaruiTampilan);
    })();
</script>

@endsection