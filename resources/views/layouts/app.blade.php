<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'SIM Bank Sampah Warga RW 07')</title>
    <style>
        :root {
            --kertas-utama: #F7F6F2;
            --kertas-kartu: #FFFFFF;
            --tinta-utama: #1B241E;
            --tinta-sekunder: #48564D;
            --garis-batas: #6E7D73;
            --garis-halus: #D5D9D2;
            --hijau-pos: #1F5C3A;
            --hijau-pos-tekan: #16442A;
            --aksen-sortir-latar: #FEF3DC;
            --aksen-sortir-teks: #6B3E07;
            --galat-latar: #FCE8E6;
            --galat-teks: #8C1D18;
            --sukses-latar: #E6F4EA;
            --sukses-teks: #14532D;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--kertas-utama);
            color: var(--tinta-utama);
            line-height: 1.55;
            font-size: 1rem;
        }

        a[href],
        button:not(:disabled),
        select:not(:disabled),
        label[for],
        input[type="checkbox"]:not(:disabled),
        input[type="radio"]:not(:disabled) {
            cursor: pointer;
        }

        button:disabled,
        input:disabled,
        select:disabled {
            cursor: not-allowed;
            opacity: 0.65;
        }

        :focus-visible {
            outline: 3px solid var(--hijau-pos);
            outline-offset: 2px;
        }

        .tautan-lompat {
            position: absolute;
            left: -9999px;
            top: 0;
            background: var(--hijau-pos);
            color: #FFFFFF;
            padding: 0.75rem 1rem;
            z-index: 100;
            text-decoration: none;
            font-weight: 600;
        }

        .tautan-lompat:focus {
            left: 1rem;
            top: 1rem;
        }

        .kepala-halaman {
            background-color: var(--kertas-kartu);
            border-bottom: 2px solid var(--hijau-pos);
            padding: 1rem 1.25rem;
        }

        .pembungkus-lebar {
            max-width: 1140px;
            margin: 0 auto;
        }

        .baris-kepala {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .identitas-pos {
            margin: 0;
            font-size: clamp(1.25rem, 2.4vw, 1.65rem);
            font-weight: 700;
            color: var(--tinta-utama);
        }

        .sub-identitas {
            margin: 0.2rem 0 0;
            color: var(--tinta-sekunder);
            font-size: 0.95rem;
        }

        .navigasi-utama ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .navigasi-utama a {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 0.5rem 0.9rem;
            color: var(--tinta-utama);
            text-decoration: none;
            font-weight: 600;
            border: 1px solid var(--garis-batas);
            border-radius: 4px;
            background-color: var(--kertas-utama);
        }

        .navigasi-utama a:hover {
            background-color: #E7ECE8;
        }

        main {
            padding: 1.5rem 1.25rem 2.5rem;
        }

        .pita-ringkasan {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.85rem;
            margin-bottom: 1.5rem;
        }

        .kotak-angka {
            background-color: var(--kertas-kartu);
            border: 1px solid var(--garis-halus);
            border-top: 3px solid var(--hijau-pos);
            border-radius: 4px;
            padding: 0.9rem 1rem;
        }

        .label-angka {
            display: block;
            font-size: 0.88rem;
            color: var(--tinta-sekunder);
        }

        .nilai-angka {
            display: block;
            font-size: 1.35rem;
            font-weight: 700;
            margin-top: 0.2rem;
            font-variant-numeric: tabular-nums;
        }

        .tata-letak-dua-kolom {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            align-items: start;
        }

        .panel-buku {
            background-color: var(--kertas-kartu);
            border: 1px solid var(--garis-halus);
            border-radius: 6px;
            padding: 1.25rem;
        }

        .panel-buku h2 {
            margin-top: 0;
            margin-bottom: 0.5rem;
            font-size: 1.18rem;
        }

        .kelompok-input {
            margin-bottom: 1rem;
        }

        .kelompok-input label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.35rem;
            color: var(--tinta-utama);
        }

        .kontrol-form {
            width: 100%;
            min-height: 44px;
            padding: 0.55rem 0.75rem;
            font-size: 1rem;
            font-family: inherit;
            color: var(--tinta-utama);
            background-color: #FFFFFF;
            border: 1.5px solid var(--garis-batas);
            border-radius: 4px;
        }

        .tombol-utama {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0.65rem 1.2rem;
            font-size: 1rem;
            font-weight: 600;
            color: #FFFFFF;
            background-color: var(--hijau-pos);
            border: 1.5px solid var(--hijau-pos);
            border-radius: 4px;
        }

        .tombol-utama:hover:not(:disabled) {
            background-color: var(--hijau-pos-tekan);
        }

        .tombol-sekunder {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0.6rem 1rem;
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--tinta-utama);
            background-color: var(--kertas-utama);
            border: 1.5px solid var(--garis-batas);
            border-radius: 4px;
            text-decoration: none;
        }

        .tombol-sekunder:hover {
            background-color: #E7ECE8;
        }

        .kotak-status {
            padding: 0.9rem 1rem;
            border-radius: 4px;
            margin-bottom: 1.25rem;
            border: 1.5px solid;
        }

        .status-galat {
            background-color: var(--galat-latar);
            color: var(--galat-teks);
            border-color: var(--galat-teks);
        }

        .status-sukses {
            background-color: var(--sukses-latar);
            color: var(--sukses-teks);
            border-color: var(--sukses-teks);
        }

        .status-sortir {
            background-color: var(--aksen-sortir-latar);
            color: var(--aksen-sortir-teks);
            border-color: var(--aksen-sortir-teks);
        }

        .status-memuat {
            display: none;
            padding: 0.75rem 1rem;
            margin-top: 0.75rem;
            background-color: var(--aksen-sortir-latar);
            color: var(--aksen-sortir-teks);
            border: 1px solid var(--aksen-sortir-teks);
            border-radius: 4px;
            font-weight: 600;
        }

        .wadah-tabel {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.94rem;
        }

        th, td {
            text-align: left;
            padding: 0.7rem 0.65rem;
            border-bottom: 1px solid var(--garis-halus);
            vertical-align: top;
        }

        th {
            background-color: var(--kertas-utama);
            font-weight: 700;
            color: var(--tinta-utama);
        }

        .angka-kanan {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .kode-label {
            display: inline-block;
            padding: 0.15rem 0.45rem;
            font-family: Consolas, "Courier New", monospace;
            font-size: 0.85rem;
            background-color: var(--kertas-utama);
            border: 1px solid var(--garis-batas);
            border-radius: 3px;
        }

        .baris-filter {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        footer {
            border-top: 1px solid var(--garis-halus);
            background-color: var(--kertas-kartu);
            padding: 1rem 1.25rem;
            color: var(--tinta-sekunder);
            font-size: 0.9rem;
        }

        @media (min-width: 640px) {
            .baris-kepala {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }

            .pita-ringkasan {
                grid-template-columns: repeat(3, 1fr);
            }

            .baris-filter {
                grid-template-columns: 1fr 1fr auto;
                align-items: end;
            }
        }

        @media (min-width: 960px) {
            .tata-letak-dua-kolom {
                grid-template-columns: 5fr 7fr;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body>
    <a class="tautan-lompat" href="#konten-utama">Lewati ke pencatatan timbangan</a>

    <header class="kepala-halaman">
        <div class="pembungkus-lebar baris-kepala">
            <div>
                <h1 class="identitas-pos">Buku Timbangan Bank Sampah RW 07</h1>
                <p class="sub-identitas">Kelurahan Tanjung Rejo, pencatatan setoran daur ulang dan tabungan warga</p>
            </div>
            <nav class="navigasi-utama" aria-label="Navigasi bagian halaman">
                <ul>
                    <li><a href="#form-timbangan">Input Setoran</a></li>
                    <li><a href="#riwayat-setoran">Riwayat Mutasi</a></li>
                    <li><a href="#daftar-tarif">Tarif &amp; Potongan Sortir</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main id="konten-utama" class="pembungkus-lebar">
        @yield('konten')
    </main>

    <footer>
        <div class="pembungkus-lebar">
            Pos Penimbangan Bank Sampah Warga RW 07. Seluruh perhitungan mengikuti potongan sortir kode material ORG, PLK, KRT, dan LGM.
        </div>
    </footer>
</body>
</html>
