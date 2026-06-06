<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan Blade Laravel</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 40px auto;
            background-color: #f8f9fa;
        }

        h1 {
            margin-bottom: 25px;
        }

        .card {
            background: white;
            border: 1px solid #dddddd;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th,
        table td {
            border: 1px solid #dddddd;
            padding: 10px;
        }

        table th {
            text-align: center;
        }

        .success {
            color: green;
            font-weight: bold;
        }

        .warning {
            color: orange;
            font-weight: bold;
        }

    </style>
</head>
<body>

    <h1>🚀 Latihan Blade Laravel</h1>

    <div class="card">

        <h2>1. Menampilkan Data</h2>

        <p>Nama: {{ $nama }}</p>

        <p>
            Nama Huruf Besar:
            {{ strtoupper($nama) }}
        </p>

    </div>

    <div class="card">

        <h2>2. Kondisional IF</h2>

        @if ($ipk >= 3.5)

            <p class="success">
                Cumlaude
            </p>

        @elseif ($ipk >= 3.0)

            <p class="warning">
                Sangat Memuaskan
            </p>

        @else

            <p>
                Memuaskan
            </p>

        @endif

    </div>

    <div class="card">

        <h2>3. Switch Status</h2>

        @switch($statusMahasiswa)

            @case('aktif')
                <p>Status: Mahasiswa Aktif</p>
                @break

            @case('cuti')
                <p>Status: Sedang Cuti</p>
                @break

            @default
                <p>Status Tidak Diketahui</p>

        @endswitch

    </div>

    <div class="card">

        <h2>4. Data Mahasiswa</h2>

        <table>

            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
            </tr>

            @foreach ($mahasiswas as $mahasiswa)

                <tr>

                    <td>
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $mahasiswa['nama'] }}
                    </td>

                    <td>
                        {{ $mahasiswa['nim'] }}
                    </td>

                </tr>

            @endforeach

        </table>

    </div>

</body>
</html>
