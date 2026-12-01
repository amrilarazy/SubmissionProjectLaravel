
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Jurusan</title>
</head>

<body>

    <h1>Detail Jurusan</h1>

    <table border="1" cellpadding="6">
        <tr>
            <th>Kode</th>
            <td>{{ $jurusan->kode }}</td>
        </tr>

        <tr>
            <th>Nama Jurusan</th>
            <td>{{ $jurusan->nama }}</td>
        </tr>

        <tr>
            <th>Jenjang</th>
            <td>{{ $jurusan->jenjang }}</td>
        </tr>

        <tr>
            <th>Akreditasi</th>
            <td>{{ $jurusan->akreditasi }}</td>
        </tr>

        <tr>
            <th>Keterangan</th>
            <td>{{ $jurusan->keterangan }}</td>
        </tr>

        <tr>
            <th>Dibuat</th>
            <td>{{ $jurusan->created_at->format('d-m-Y H:i') }}</td>
        </tr>

        <tr>
            <th>Terakhir Diubah</th>
            <td>{{ $jurusan->updated_at->format('d-m-Y H:i') }}</td>
        </tr>
    </table>

    <br>

    <a href="{{ route('jurusan.index') }}">Kembali</a> |
    <a href="{{ route('jurusan.edit', $jurusan->id) }}">Ubah</a>

</body>
</html>
