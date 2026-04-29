<?php
// Script PHP ini memaksa browser mendownload file ini sebagai .xls (Excel)
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Rekap_Kehadiran_{$namaBulan}_{$tahun}.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rekap Kehadiran</title>
</head>
<body>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th colspan="5" style="font-size: 16px; font-weight: bold; text-align: center;">
                    LAPORAN REKAPITULASI KEHADIRAN BULANAN
                </th>
            </tr>
            <tr>
                <th colspan="5" style="text-align: center;">
                    Periode: {{ $namaBulan }} {{ $tahun }}
                </th>
            </tr>
            <tr>
                <th colspan="5"></th>
            </tr>
            <tr style="background-color: #d9e1f2;">
                <th>No</th>
                <th>Nama Peserta Magang</th>
                <th>Penempatan / Divisi</th>
                <th>Total Hadir (Hari)</th>
                <th>Total Izin/Sakit (Hari)</th>
                <th>Total Alfa (Hari)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekapBulanan as $index => $item)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $item['user']->name }}</td>
                    <td>{{ $item['user']->penempatan ?? 'Umum' }}</td>
                    <td style="text-align: center;">{{ $item['hadir'] }}</td>
                    <td style="text-align: center;">{{ $item['izin'] }}</td>
                    <td style="text-align: center;">{{ $item['alfa'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada data peserta magang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>