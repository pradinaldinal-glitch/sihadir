<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Kehadiran</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h2 { text-align: center; margin: 0 0 4px 0; }
        .sub { text-align: center; margin: 0 0 16px 0; color: #444; }
        .info td { padding: 2px 6px 2px 0; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data th, table.data td { border: 1px solid #333; padding: 5px 6px; }
        table.data th { background: #e5e7eb; }
        .center { text-align: center; }
        .total td { font-weight: bold; background: #f3f4f6; }
        .ttd { margin-top: 40px; width: 100%; }
        .ttd td { width: 50%; vertical-align: top; }
    </style>
</head>
<body>

    <h2>LAPORAN KEHADIRAN SISWA</h2>
    <p class="sub">Periode {{ $namaBulan[$bulan] }} {{ $tahun }}</p>

    <table class="info">
        <tr><td>Kelas</td><td>: {{ $kelas->nama_kelas }}</td></tr>
        <tr><td>Tingkat</td><td>: {{ $kelas->tingkat }}</td></tr>
        <tr><td>Tahun Ajaran</td><td>: {{ $kelas->tahun_ajaran }}</td></tr>
        <tr><td>Jumlah Siswa</td><td>: {{ $rekap->count() }}</td></tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Hadir</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Alpa</th>
                <th>% Hadir</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekap as $s)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $s->nis }}</td>
                    <td>{{ $s->nama }}</td>
                    <td class="center">{{ $s->hadir }}</td>
                    <td class="center">{{ $s->izin }}</td>
                    <td class="center">{{ $s->sakit }}</td>
                    <td class="center">{{ $s->alpa }}</td>
                    <td class="center">{{ $s->persen }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="center">Belum ada siswa di kelas ini.</td>
                </tr>
            @endforelse

            @if ($rekap->isNotEmpty())
                <tr class="total">
                    <td colspan="3" class="center">TOTAL</td>
                    <td class="center">{{ $rekap->sum('hadir') }}</td>
                    <td class="center">{{ $rekap->sum('izin') }}</td>
                    <td class="center">{{ $rekap->sum('sakit') }}</td>
                    <td class="center">{{ $rekap->sum('alpa') }}</td>
                    <td class="center">
                        @php $semua = $rekap->sum('total'); @endphp
                        {{ $semua > 0 ? round($rekap->sum('hadir') / $semua * 100, 1) : 0 }}%
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

    <table class="ttd">
        <tr>
            <td></td>
            <td class="center">
                Dicetak pada {{ now()->format('d/m/Y') }}<br>
                Guru,<br><br><br><br>
                <strong>{{ $guru }}</strong>
            </td>
        </tr>
    </table>

</body>
</html>