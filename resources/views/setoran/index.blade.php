@extends('layouts.app')

@section('judul', 'Pencatatan Setoran Bank Sampah RW 07')

@section('konten')
    @if ($galatDatabase)
        <div class="kotak-status status-galat" role="alert">
            <strong>Gagal memuat data pembukuan:</strong> {{ $galatDatabase }}
        </div>
    @endif

    @if (session('status_sukses'))
        <div class="kotak-status status-sukses" role="status">
            <strong>Berhasil:</strong> {{ session('status_sukses') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="kotak-status status-galat" role="alert">
            <strong>Periksa kembali isian formulir setoran:</strong>
            <ul>
                @foreach ($errors->all() as $pesanGalat)
                    <li>{{ $pesanGalat }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section aria-label="Ringkasan transaksi ditampilkan" class="pita-ringkasan">
        <div class="kotak-angka">
            <span class="label-angka">Transaksi Tercatat (Filter Aktif)</span>
            <span class="nilai-angka">{{ number_format($ringkasan['jumlah_transaksi'], 0, ',', '.') }} setoran</span>
        </div>
        <div class="kotak-angka">
            <span class="label-angka">Total Berat Bersih Tersortir</span>
            <span class="nilai-angka">{{ number_format($ringkasan['total_berat_bersih'], 2, ',', '.') }} kg</span>
        </div>
        <div class="kotak-angka">
            <span class="label-angka">Total Nilai Kredit Tabungan</span>
            <span class="nilai-angka">Rp {{ number_format($ringkasan['total_kredit'], 0, ',', '.') }}</span>
        </div>
    </section>

    <div class="tata-letak-dua-kolom">
        <section id="form-timbangan" class="panel-buku" aria-labelledby="judul-form-setoran">
            <h2 id="judul-form-setoran">Catat Setoran Timbangan Baru</h2>
            <p class="sub-identitas" style="margin-bottom: 1rem;">
                Pilih nomor buku nasabah dan kode material untuk menghitung berat bersih otomatis.
            </p>

            <form method="POST" action="{{ route('setoran.simpan') }}" id="formulir-setoran">
                @csrf
                <div class="kelompok-input">
                    <label for="nasabah_id">Buku Tabungan Nasabah</label>
                    <select id="nasabah_id" name="nasabah_id" class="kontrol-form" required @disabled($daftarNasabah->isEmpty())>
                        <option value="">Pilih warga pemilik buku tabungan</option>
                        @foreach ($daftarNasabah as $warga)
                            <option value="{{ $warga->id }}" @selected(old('nasabah_id') == $warga->id)>
                                {{ $warga->nomor_buku }} : {{ $warga->nama_lengkap }} ({{ $warga->lingkungan_rt }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="kelompok-input">
                    <label for="kategori_sampah_id">Kode dan Jenis Material</label>
                    <select id="kategori_sampah_id" name="kategori_sampah_id" class="kontrol-form" required @disabled($daftarKategori->isEmpty())>
                        <option value="">Pilih kategori sampah terpilah</option>
                        @foreach ($daftarKategori as $kat)
                            <option
                                value="{{ $kat->id }}"
                                data-harga="{{ $kat->harga_dasar_kg }}"
                                data-potongan="{{ $kat->persen_potongan_sortir }}"
                                data-kode="{{ $kat->kode_jenis }}"
                                @selected(old('kategori_sampah_id') == $kat->id)
                            >
                                [{{ $kat->kode_jenis }}] {{ $kat->nama_jenis }} (Rp {{ number_format($kat->harga_dasar_kg, 0, ',', '.') }}/kg)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="kelompok-input">
                    <label for="tanggal_setor">Tanggal Penimbangan</label>
                    <input
                        type="date"
                        id="tanggal_setor"
                        name="tanggal_setor"
                        class="kontrol-form"
                        value="{{ old('tanggal_setor', date('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="kelompok-input">
                    <label for="berat_kotor_kg">Berat Timbangan Kotor (kg)</label>
                    <input
                        type="number"
                        id="berat_kotor_kg"
                        name="berat_kotor_kg"
                        class="kontrol-form"
                        step="0.05"
                        min="0.20"
                        max="500"
                        placeholder="Contoh: 3.50"
                        value="{{ old('berat_kotor_kg') }}"
                        required
                    >
                </div>

                <div id="kotak-estimasi" class="kotak-status status-sortir" aria-live="polite">
                    <strong>Estimasi kredit bersih:</strong> Pilih jenis material dan isi berat kotor untuk melihat potongan sortir.
                </div>

                <div class="kelompok-input">
                    <label for="catatan_petugas">Catatan Sortir Petugas (Opsional)</label>
                    <input
                        type="text"
                        id="catatan_petugas"
                        name="catatan_petugas"
                        class="kontrol-form"
                        maxlength="180"
                        placeholder="Contoh: Tutup botol sudah dipisah"
                        value="{{ old('catatan_petugas') }}"
                    >
                </div>

                <button
                    type="submit"
                    id="tombol-simpan"
                    class="tombol-utama"
                    @disabled($daftarNasabah->isEmpty() || $daftarKategori->isEmpty())
                >
                    Simpan Setoran Timbangan
                </button>

                <div id="indikator-kirim" class="status-memuat" role="status" aria-live="polite">
                    Menyimpan data timbangan dan memperbarui saldo buku tabungan warga...
                </div>
            </form>
        </section>

        <section id="riwayat-setoran" class="panel-buku" aria-labelledby="judul-riwayat">
            <h2 id="judul-riwayat">Riwayat Mutasi Setoran Warga</h2>

            <form method="GET" action="{{ route('setoran.index') }}" class="baris-filter">
                <div>
                    <label for="filter_rt" style="display:block; font-weight:600; margin-bottom:0.3rem;">Filter Lingkungan RT</label>
                    <input
                        type="text"
                        id="filter_rt"
                        name="rt"
                        class="kontrol-form"
                        placeholder="Contoh: RT 03 / RW 07"
                        value="{{ request('rt') }}"
                    >
                </div>
                <div>
                    <label for="filter_kode" style="display:block; font-weight:600; margin-bottom:0.3rem;">Kelompok Kode</label>
                    <select id="filter_kode" name="kode_awalan" class="kontrol-form">
                        <option value="">Semua Kelompok (ORG/PLK/KRT/LGM)</option>
                        <option value="PLK" @selected(request('kode_awalan') === 'PLK')>PLK : Plastik Daur Ulang</option>
                        <option value="KRT" @selected(request('kode_awalan') === 'KRT')>KRT : Kertas dan Karton</option>
                        <option value="LGM" @selected(request('kode_awalan') === 'LGM')>LGM : Logam dan Kaleng</option>
                        <option value="ORG" @selected(request('kode_awalan') === 'ORG')>ORG : Organik Kompos</option>
                    </select>
                </div>
                <div style="display:flex; gap:0.5rem;">
                    <button type="submit" class="tombol-sekunder">Terapkan Filter</button>
                    @if (request()->filled('rt') || request()->filled('kode_awalan'))
                        <a href="{{ route('setoran.index') }}" class="tombol-sekunder">Reset</a>
                    @endif
                </div>
            </form>

            @if ($riwayatSetoran->isEmpty())
                <div class="kotak-status status-sortir" role="status">
                    <strong>Belum ada transaksi setoran yang cocok.</strong>
                    @if (request()->filled('rt') || request()->filled('kode_awalan'))
                        Ubah filter lingkungan RT atau kelompok kode material, lalu tekan Terapkan Filter.
                    @else
                        Gunakan formulir Catat Setoran Timbangan Baru di samping untuk memasukkan penimbangan pertama warga.
                    @endif
                </div>
            @else
                <div class="wadah-tabel">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Tanggal</th>
                                <th scope="col">Nasabah</th>
                                <th scope="col">Material</th>
                                <th scope="col" class="angka-kanan">Kotor (kg)</th>
                                <th scope="col" class="angka-kanan">Bersih (kg)</th>
                                <th scope="col" class="angka-kanan">Kredit (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($riwayatSetoran as $baris)
                                <tr>
                                    <td>{{ $baris->tanggal_setor->format('d/m/Y') }}</td>
                                    <td>
                                        <strong>{{ $baris->nasabah->nama_lengkap }}</strong><br>
                                        <span>{{ $baris->nasabah->nomor_buku }} ({{ $baris->nasabah->lingkungan_rt }})</span>
                                    </td>
                                    <td>
                                        <span class="kode-label">{{ $baris->kategori->kode_jenis }}</span><br>
                                        <span>{{ $baris->kategori->nama_jenis }}</span>
                                    </td>
                                    <td class="angka-kanan">{{ number_format($baris->berat_kotor_kg, 2, ',', '.') }}</td>
                                    <td class="angka-kanan">{{ number_format($baris->berat_bersih_kg, 2, ',', '.') }}</td>
                                    <td class="angka-kanan"><strong>{{ number_format($baris->nilai_kredit, 0, ',', '.') }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>

    <section id="daftar-tarif" class="panel-buku" style="margin-top: 1.5rem;" aria-labelledby="judul-tarif">
        <h2 id="judul-tarif">Daftar Kode Material dan Potongan Sortir</h2>
        @if ($daftarKategori->isEmpty())
            <p>Data tarif kategori sampah belum dimuat. Jalankan seeder KategoriSampahSeeder terlebih dahulu.</p>
        @else
            <div class="wadah-tabel">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Kode Jenis</th>
                            <th scope="col">Nama Material</th>
                            <th scope="col">Kelompok</th>
                            <th scope="col" class="angka-kanan">Harga Dasar / kg</th>
                            <th scope="col" class="angka-kanan">Potongan Sortir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarKategori as $item)
                            <tr>
                                <td><span class="kode-label">{{ $item->kode_jenis }}</span></td>
                                <td>{{ $item->nama_jenis }}</td>
                                <td>{{ $item->kelompok_material }}</td>
                                <td class="angka-kanan">Rp {{ number_format($item->harga_dasar_kg, 0, ',', '.') }}</td>
                                <td class="angka-kanan">{{ number_format($item->persen_potongan_sortir, 1, ',', '.') }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <script>
        (function () {
            const pilihanKategori = document.getElementById('kategori_sampah_id');
            const inputBerat = document.getElementById('berat_kotor_kg');
            const kotakEstimasi = document.getElementById('kotak-estimasi');
            const formulir = document.getElementById('formulir-setoran');
            const tombolSimpan = document.getElementById('tombol-simpan');
            const indikatorKirim = document.getElementById('indikator-kirim');

            function perbaruiEstimasi() {
                if (!pilihanKategori || !inputBerat || !kotakEstimasi) return;
                const opsi = pilihanKategori.options[pilihanKategori.selectedIndex];
                const beratKotor = parseFloat(inputBerat.value);

                if (!opsi || !opsi.value || isNaN(beratKotor) || beratKotor <= 0) {
                    kotakEstimasi.className = 'kotak-status status-sortir';
                    kotakEstimasi.innerHTML = '<strong>Estimasi kredit bersih:</strong> Pilih jenis material dan isi berat kotor minimal 0,20 kg untuk melihat potongan sortir.';
                    return;
                }

                if (beratKotor < 0.2 || beratKotor > 500) {
                    kotakEstimasi.className = 'kotak-status status-galat';
                    kotakEstimasi.innerHTML = '<strong>Berat di luar batas penimbangan:</strong> Masukkan angka antara 0,20 kg sampai 500 kg.';
                    return;
                }

                const harga = parseFloat(opsi.getAttribute('data-harga') || '0');
                const potongan = parseFloat(opsi.getAttribute('data-potongan') || '0');
                const kode = opsi.getAttribute('data-kode') || '';
                const beratBersih = Math.round(beratKotor * ((100 - potongan) / 100) * 100) / 100;
                const kredit = Math.round(beratBersih * harga);

                kotakEstimasi.className = 'kotak-status status-sortir';
                kotakEstimasi.innerHTML =
                    '<strong>Estimasi [' + kode + ']:</strong> Berat bersih ' +
                    beratBersih.toFixed(2).replace('.', ',') + ' kg (potongan sortir ' +
                    potongan.toFixed(1).replace('.', ',') + '%) = <strong>Rp ' +
                    kredit.toLocaleString('id-ID') + '</strong> masuk ke buku tabungan.';
            }

            if (pilihanKategori && inputBerat) {
                pilihanKategori.addEventListener('change', perbaruiEstimasi);
                inputBerat.addEventListener('input', perbaruiEstimasi);
            }

            if (formulir && tombolSimpan && indikatorKirim) {
                formulir.addEventListener('submit', function () {
                    tombolSimpan.disabled = true;
                    indikatorKirim.style.display = 'block';
                });
            }
        })();
    </script>
@endsection
