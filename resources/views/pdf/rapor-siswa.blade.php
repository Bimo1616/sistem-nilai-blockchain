<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rapor {{ $raporSiswa->siswa->nama }}</title>

    <style>
        @page {
            margin: 9mm 9mm 16mm 9mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 9.2px;
            line-height: 1.32;
            color: #111;
        }

        .school-header,
        .identity-table,
        .score-table,
        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .school-header td {
            border: 0;
            padding: 0;
            vertical-align: middle;
        }

        .logo-cell {
            width: 58px;
            text-align: center;
        }

        .school-logo {
            width: 46px;
            height: 46px;
            object-fit: contain;
        }

        .school-heading {
            text-align: center;
            padding-right: 58px !important;
        }

        .school-name {
            margin: 0;
            font-size: 15px;
            line-height: 1.2;
            font-weight: bold;
            letter-spacing: .25px;
            text-transform: uppercase;
        }


        .header-line {
            border-top: 1.8px solid #111;
            border-bottom: .6px solid #111;
            height: 4px;
            margin: 5px 0 8px;
        }

        .identity-table {
            margin-bottom: 7px;
        }

        .identity-table td {
            border: 0;
            padding: 1.5px 2px;
            vertical-align: top;
        }

        .label-left {
            width: 83px;
            white-space: nowrap;
        }

        .label-right {
            width: 72px;
            white-space: nowrap;
        }

        .colon {
            width: 8px;
            text-align: center;
        }

        .spacer {
            width: 35px;
        }

        .identity-divider {
            border-top: 1px solid #111;
            margin: 2px 0 7px;
        }

        .report-title {
            text-align: center;
            margin: 0 0 7px;
            font-size: 12.8px;
            font-weight: bold;
            letter-spacing: .2px;
        }

        .score-table {
            table-layout: fixed;
        }

        .score-table thead {
            display: table-header-group;
        }

        .score-table tr {
            page-break-inside: avoid;
        }

        .score-table th,
        .score-table td {
            border: .8px solid #111;
            padding: 4px 5px;
            vertical-align: top;
        }

        .score-table th {
            background: #eeeeee;
            text-align: center;
            vertical-align: middle;
            font-weight: bold;
        }

        .col-no {
            width: 6%;
            text-align: center;
        }

        .col-subject {
            width: 27%;
        }

        .col-score {
            width: 12%;
            text-align: center;
            vertical-align: middle !important;
            font-weight: bold;
            font-size: 9.8px;
        }

        .col-desc {
            width: 55%;
            text-align: justify;
        }

        .subject-name {
            font-weight: bold;
        }

        .summary-wrap {
            margin-top: 8px;
            page-break-inside: avoid;
        }

        .summary-table {
            width: 42%;
            margin-left: auto;
        }

        .summary-table td {
            border: .8px solid #111;
            padding: 4px 6px;
        }

        .summary-value {
            width: 78px;
            text-align: center;
            font-weight: bold;
        }

        .footer-student {
            position: fixed;
            left: 0;
            right: 132px;
            bottom: -10mm;
            border-top: .7px solid #111;
            padding-top: 3px;
            font-size: 7.4px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="footer-student">
        {{ $raporSiswa->kelasPeriode->kelas->nama_kelas }}
        &nbsp;&nbsp;|&nbsp;&nbsp;
        {{ strtoupper($raporSiswa->siswa->nama) }}
        &nbsp;&nbsp;|&nbsp;&nbsp;
        {{ $raporSiswa->siswa->nis ?? '-' }}
    </div>

    <table class="school-header">
        <tr>
            <td class="logo-cell">
                @if($logoDataUri)
                    <img class="school-logo" src="{{ $logoDataUri }}" alt="Logo Sekolah">
                @endif
            </td>
            <td class="school-heading">
                <div class="school-name">{{ $sekolah['nama'] ?? 'SMP NEGERI 1 ASTANAJAPURA' }}</div>
            </td>
        </tr>
    </table>

    <div class="header-line"></div>

    <table class="identity-table">
        <tr>
            <td class="label-left">Nama Murid</td>
            <td class="colon">:</td>
            <td>{{ strtoupper($raporSiswa->siswa->nama) }}</td>
            <td class="spacer"></td>
            <td class="label-right">Kelas</td>
            <td class="colon">:</td>
            <td>{{ $raporSiswa->kelasPeriode->kelas->nama_kelas }}</td>
        </tr>
        <tr>
            <td class="label-left">NIS</td>
            <td class="colon">:</td>
            <td>{{ $raporSiswa->siswa->nis ?? '-' }}</td>
            <td class="spacer"></td>
            <td class="label-right">Fase</td>
            <td class="colon">:</td>
            <td>{{ $fase }}</td>
        </tr>
        <tr>
            <td class="label-left">Sekolah</td>
            <td class="colon">:</td>
            <td>{{ $sekolah['nama'] ?? '-' }}</td>
            <td class="spacer"></td>
            <td class="label-right">Semester</td>
            <td class="colon">:</td>
            <td>{{ $nomorSemester }}</td>
        </tr>
        <tr>
            <td class="label-left">Alamat</td>
            <td class="colon">:</td>
            <td>{{ $sekolah['alamat'] ?? '-' }}</td>
            <td class="spacer"></td>
            <td class="label-right">Tahun Ajaran</td>
            <td class="colon">:</td>
            <td>{{ $raporSiswa->kelasPeriode->periodeSemester->tahun_ajaran }}</td>
        </tr>
    </table>

    <div class="identity-divider"></div>

    <div class="report-title">LAPORAN HASIL BELAJAR</div>

    <table class="score-table">
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-subject">Mata Pelajaran</th>
                <th class="col-score">Nilai Akhir</th>
                <th class="col-desc">Capaian Kompetensi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barisNilai as $baris)
                <tr>
                    <td class="col-no">{{ $loop->iteration }}</td>
                    <td class="col-subject">
                        <div class="subject-name">
                            {{ $baris['pengampu']->mataPelajaran->nama_mata_pelajaran }}
                        </div>
                    </td>
                    <td class="col-score">
                        {{ number_format((float) $baris['nilai']->nilai_akhir, 0) }}
                    </td>
                    <td class="col-desc">
                        {!! nl2br(e($baris['nilai']->deskripsi)) !!}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary-wrap">
        <table class="summary-table">
            <tr>
                <td>Jumlah Mata Pelajaran</td>
                <td class="summary-value">{{ $raporSiswa->jumlah_mata_pelajaran }}</td>
            </tr>
            <tr>
                <td>Rata-rata Nilai</td>
                <td class="summary-value">{{ number_format((float) $raporSiswa->rata_rata, 2) }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
