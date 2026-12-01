@extends('layouts.app')

@section('judul', 'Form Reservasi Baru')

@section('isi')

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('reservasi.store') }}">
                @csrf
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Tamu</label>
                        <select name="tamu_id" class="form-select" required>
                            <option value="">-- Pilih tamu --</option>
<<<<<<< HEAD
=======
<<<<<<< HEAD
>>>>>>> cb6ef6d5bdcf3db55cfd5efe260427139a0e7d2f
                            @foreach ($tamus as $tamu)
                                <option value="{{ $tamu->id }}" {{ old('tamu_id') == $tamu->id ? 'selected' : '' }}>
                                    {{ $tamu->nama }}
                                </option>
                            @endforeach
<<<<<<< HEAD
=======
=======

                            @foreach ($tamus as $tamu)

                                @foreach ($tamu as $tamu)

                                    <option value="{{ $tamu->id }}" {{ old('tamu_id') == $tamu->id ? 'selected' : '' }}>
                                        {{ $tamu->nama }}
                                    </option>
                                @endforeach
>>>>>>> 37c5c731a773671ffbbd6fd34fb9f9c6b8e9c8cc
>>>>>>> cb6ef6d5bdcf3db55cfd5efe260427139a0e7d2f
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kamar</label>
                        {{-- $kamars sudah difilter di controller: hanya kamar berstatus "tersedia" --}}
                        <select name="kamar_id" id="kamar" class="form-select" required>
                            <option value="">-- Pilih kamar --</option>
<<<<<<< HEAD
                            @foreach ($kamars as $kamar)
                                <option value="{{ $kamar->id }}"
                                    data-harga="{{ $kamar->tipeKamar->harga_per_malam }}"
=======
<<<<<<< HEAD
                            @foreach ($kamars as $kamar)
                                <option value="{{ $kamar->id }}" data-harga="{{ $kamar->tipeKamar->harga_per_malam }}"
>>>>>>> cb6ef6d5bdcf3db55cfd5efe260427139a0e7d2f
                                    {{ old('kamar_id') == $kamar->id ? 'selected' : '' }}>
                                    {{ $kamar->nomor_kamar }} - {{ $kamar->tipeKamar->nama_tipe }}
                                    (Rp {{ number_format($kamar->tipeKamar->harga_per_malam, 0, ',', '.') }}/malam)
                                </option>
                            @endforeach
<<<<<<< HEAD
=======
=======

                            @foreach ($kamars as $kamar)

                                @foreach ($kamar as $kamar)

                                    <option value="{{ $kamar->id }}"
                                        data-harga="{{ $kamar->tipeKamar->harga_per_malam }}"
                                        {{ old('kamar_id') == $kamar->id ? 'selected' : '' }}>
                                        {{ $kamar->nomor_kamar }} - {{ $kamar->tipeKamar->nama_tipe }}
                                        (Rp {{ number_format($kamar->tipeKamar->harga_per_malam, 0, ',', '.') }}/malam)
                                    </option>
                                @endforeach
>>>>>>> 37c5c731a773671ffbbd6fd34fb9f9c6b8e9c8cc
>>>>>>> cb6ef6d5bdcf3db55cfd5efe260427139a0e7d2f
                        </select>
                        <div class="form-text">Hanya menampilkan kamar dengan status <b>tersedia</b>.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Check-in</label>
                        <input type="date" name="tanggal_checkin" id="checkin" class="form-control"
                            value="{{ old('tanggal_checkin') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Check-out</label>
                        <input type="date" name="tanggal_checkout" id="checkout" class="form-control"
                            value="{{ old('tanggal_checkout') }}" required>
                    </div>

<<<<<<< HEAD
                    <div class="col-md-6">
                        <label class="form-label">Total Bayar (dihitung otomatis)</label>
                        <input type="text" id="total" class="form-control bg-light" value="Rp 0" readonly>
                        <input type="hidden" name="total_bayar" id="total_bayar_nilai" value="{{ old('total_bayar', 0) }}">
                    </div>

=======
                   <div class="col-md-6">
    <label class="form-label">Total Bayar (dihitung otomatis)</label>
    <input type="text" id="total" class="form-control bg-light" value="Rp 0" readonly>
    <input type="hidden" name="total_bayar" id="total_bayar_nilai" value="{{ old('total_bayar', 0) }}">
</div>
>>>>>>> cb6ef6d5bdcf3db55cfd5efe260427139a0e7d2f
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="booking">booking</option>
                            <option value="checkin">checkin</option>
                            <option value="selesai">selesai</option>
                            <option value="batal">batal</option>
                        </select>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary mt-4">Simpan Reservasi</button>
                <a href="{{ route('reservasi.index') }}" class="btn btn-outline-secondary mt-4">Batal</a>
            </form>
        </div>
    </div>

    {{-- Script kecil untuk menghitung total bayar = jumlah malam x harga kamar --}}
<<<<<<< HEAD
    <script>
        function hitungTotal() {
            var kamar    = document.getElementById('kamar').selectedOptions[0];
            var harga    = kamar ? Number(kamar.dataset.harga || 0) : 0;
            var checkin  = new Date(document.getElementById('checkin').value);
            var checkout = new Date(document.getElementById('checkout').value);
            var malam    = (checkout - checkin) / 86400000;
            var total    = (harga > 0 && malam > 0) ? Math.round(harga * malam) : 0;

            document.getElementById('total').value = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('total_bayar_nilai').value = total;
        }

        document.getElementById('kamar').addEventListener('change', hitungTotal);
        document.getElementById('checkin').addEventListener('change', hitungTotal);
        document.getElementById('checkout').addEventListener('change', hitungTotal);

        // Hitung otomatis saat halaman dibuka / setelah reload validasi
        hitungTotal();
    </script>

@endsection
=======
<<<<<<< HEAD
<script>
    function hitungTotal() {
        var kamar    = document.getElementById('kamar').selectedOptions[0];
        var harga    = kamar ? Number(kamar.dataset.harga || 0) : 0;
        var checkin  = new Date(document.getElementById('checkin').value);
        var checkout = new Date(document.getElementById('checkout').value);
        var malam    = (checkout - checkin) / 86400000;
        var total    = (harga > 0 && malam > 0) ? Math.round(harga * malam) : 0;

        document.getElementById('total').value = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('total_bayar_nilai').value = total;
    }

    document.getElementById('kamar').addEventListener('change', hitungTotal);
    document.getElementById('checkin').addEventListener('change', hitungTotal);
    document.getElementById('checkout').addEventListener('change', hitungTotal);

    // Hitung otomatis saat halaman dibuka / setelah reload validasi
    hitungTotal();
</script>
=======
    <script>
        function hitungTotal() {
            var kamar = document.getElementById('kamar').selectedOptions[0];
            var harga = kamar ? kamar.dataset.harga : 0;
            var checkin = new Date(document.getElementById('checkin').value);
            var checkout = new Date(document.getElementById('checkout').value);
            var malam = (checkout - checkin) / 86400000;
            var total = (harga && malam > 0) ? harga * malam : 0;
            document.getElementById('total').value = 'Rp ' + total.toLocaleString('id-ID');
        }
        document.getElementById('kamar').addEventListener('change', hitungTotal);
        document.getElementById('checkin').addEventListener('change', hitungTotal);
        document.getElementById('checkout').addEventListener('change', hitungTotal);
    </script>
>>>>>>> 37c5c731a773671ffbbd6fd34fb9f9c6b8e9c8cc

@endsection
>>>>>>> cb6ef6d5bdcf3db55cfd5efe260427139a0e7d2f
