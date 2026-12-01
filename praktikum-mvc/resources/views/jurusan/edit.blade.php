
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Jurusan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h1 {
            margin-bottom: 25px;
        }
        form {
            width: 430px;
        }
        .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }
        label {
            width: 115px;
            flex-shrink: 0;
        }
        input, select, textarea {
            width: 250px;
            box-sizing: border-box;
            padding: 7px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            border: 1px solid #aaa;
            border-radius: 3px;
        }
        textarea {
            height: 55px;
            resize: vertical;
        }
        .error {
            color: red;
            font-size: 13px;
            margin-left: 115px;
        }
        button {
            padding: 6px 12px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <h1>Ubah Data Jurusan</h1>

    <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kode Jurusan</label>
            <input
                type="text"
                name="kode"
                value="{{ old('kode', $jurusan->kode) }}"
            >
        </div>
        @error('kode')
            <p class="error">{{ $message }}</p>
        @enderror

        <div class="form-group">
            <label>Nama Jurusan</label>
            <input
                type="text"
                name="nama"
                value="{{ old('nama', $jurusan->nama) }}"
            >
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
                        {{ old('jenjang', $jurusan->jenjang) == $jenjang ? 'selected' : '' }}>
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
                        {{ old('akreditasi', $jurusan->akreditasi) == $akreditasi ? 'selected' : '' }}>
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
            <textarea name="keterangan">{{ old('keterangan', $jurusan->keterangan) }}</textarea>
        </div>
        @error('keterangan')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">
            Simpan Perubahan
        </button>

        <a href="{{ route('jurusan.index') }}">
            Batal
        </a>
    </form>

</body>
</html>
