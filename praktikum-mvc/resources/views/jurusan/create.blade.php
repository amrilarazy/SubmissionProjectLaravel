
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jurusan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h1 {
            margin-bottom: 25px;
        }
        form {
            width: 550px;
        }
        .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }
        label {
            width: 160px;
            flex-shrink: 0;
        }
        input, select, textarea {
            width: 300px;
            box-sizing: border-box;
            padding: 10px;
            font-family: Arial, sans-serif;
            font-size: 16px;
            border: 1px solid #aaa;
            border-radius: 4px;
        }
        select {
            background-color: white;
            cursor: pointer;
        }
        textarea {
            height: 80px;
            resize: vertical;
        }
        .error {
            color: red;
            font-size: 13px;
            margin-left: 160px;
        }
        button {
            padding: 10px 18px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <h1>Tambah Data Jurusan</h1>

    <form action="{{ route('jurusan.store') }}" method="POST" autocomplete="off">
        @csrf

        <div class="form-group">
            <label>Kode Jurusan</label>
            <input type="text" name="kode" value="{{ old('kode') }}">
        </div>
        @error('kode')
            <p class="error">{{ $message }}</p>
        @enderror

        <div class="form-group">
            <label>Nama Jurusan</label>
            <input type="text" name="nama" value="{{ old('nama') }}">
        </div>
        @error('nama')
            <p class="error">{{ $message }}</p>
        @enderror

        <div class="form-group">
            <label>Jenjang</label>
            <select name="jenjang">
                <option value="">-- Pilih Jenjang --</option>
                @foreach (['S1', 'S2', 'S3'] as $jenjang)
                    <option value="{{ $jenjang }}"
                        {{ old('jenjang') == $jenjang ? 'selected' : '' }}>
                        {{ $jenjang }}
                    </option>
                @endforeach
            </select>
        </div>
        @error('jenjang')
            <p class="error">{{ $message }}</p>
        @enderror

        <div class="form-group">
            <label>Akreditasi</label>
            <select name="akreditasi">
                <option value="">-- Pilih Akreditasi --</option>
                @foreach (['A', 'B', 'C', 'Unggul', 'Terakreditasi'] as $akreditasi)
                    <option value="{{ $akreditasi }}"
                        {{ old('akreditasi') == $akreditasi ? 'selected' : '' }}>
                        {{ $akreditasi }}
                    </option>
                @endforeach
            </select>
        </div>
        @error('akreditasi')
            <p class="error">{{ $message }}</p>
        @enderror

        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan">{{ old('keterangan') }}</textarea>
        </div>
        @error('keterangan')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Simpan</button>
        <a href="{{ route('jurusan.index') }}">Kembali</a>
    </form>
</body>
</html>
