<!DOCTYPE html>
<html>
<head>
    <title>Laporan Bulanan</title>
    <style>
        body { font-family: sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0; font-size: 12px; color: #555; }
        
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        
        .text-center { text-align: center; }
        .badge-success { color: green; font-weight: bold; }
        .badge-danger { color: red; font-weight: bold; }
        
        .footer { margin-top: 30px; text-align: right; font-size: 12px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>LAPORAN KEHADIRAN PEGAWAI</h1>
        <p>Periode: {{ date('F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIP</th>
                <th>Nama Pegawai</th>
                <th>Jabatan</th>
                <th class="text-center">Total Hari Kerja</th>
                <th class="text-center">Hadir</th>
                <th class="text-center">Absen</th>
            </tr>
        </thead>
        <tbody>
            @foreach($report as $index => $row)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $row['nip'] }}</td>
                <td>{{ $row['name'] }}</td>
                <td>{{ $row['position'] }}</td> <td class="text-center">{{ $row['total_working_days'] }}</td>
                <td class="text-center badge-success">{{ $row['days_present'] }}</td>
                <td class="text-center badge-danger">{{ $row['days_absent'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ date('d-m-Y H:i') }}</p>
    </div>

</body>
</html>