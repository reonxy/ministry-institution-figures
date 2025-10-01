@extends('layouts.header')
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Poppins', sans-serif;
    }
    .card-custom {
      border-radius: 1rem;
      border: none;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .card-custom:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 15px rgba(0,0,0,0.10);
    }
    .card-title {
      font-size: 1.2rem;
      font-weight: 600;
    }

    .btn-warning {
      font-weight: 500;
    }
    .btn-warning:hover {
      background-color: #f4b20b;
    }
    .page-title {
      font-size: 1.8rem;
      font-weight: 700;
      text-align: center;
      margin-bottom: 2rem;
    }
  </style>
</head>
<body>
  <div class="container py-5">
    
    <div class="mb-4">
      <a href="{{ route('figure.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    @if (session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <h6>⚠️ Terjadi kesalahan pada file import:</h6>
            <ul class="mt-2 mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
      <div class="col-md-6">
        <div class="card card-custom">
          <div class="card-body">
            <h2 class="card-title text-primary mb-3">Import File Excel / CSV</h2>
            <p class="text-muted small">Pastikan file mengikuti format template berikut:</p>
            <ul class="small mb-3">
              <li class="text-muted"><strong>name</strong> - Nama tokoh/anggota (wajib)</li>
              <li class="text-muted"><strong>minis_inst_code</strong> - Kode kementerian/lembaga (wajib)</li>
              <li class="text-muted"><strong>position_id</strong> - Jabatan/posisi tokoh (wajib)</li>
              <li class="text-muted"><strong>path</strong> - Jalur masuk (opsional)</li>
              <li class="text-muted"><strong>affiliation_name</strong> - Nama organisasi/afiliasi (opsional)</li>
              <li class="text-muted"><strong>faction_id</strong> - ID golongan (opsional)</li>
              <li class="text-muted"><strong>category_id</strong> - ID kategori (opsional)</li>
            </ul>
            <p class="text-muted"><strong>Validasi Relasi:</strong> Pastikan kode/ID sesuai dengan tabel terkait.</p>

            <form method="POST" action="{{ route('figures.import.excel') }}" enctype="multipart/form-data" class="mt-3">
              @csrf
              <div class="mb-3">
                <label for="file" class="form-label text-muted">Pilih File:</label>
                <input type="file" name="file" class="form-control" required>
              </div>
              <button class="btn btn-primary w-100">Submit</button>
            </form>

            <div class="mt-3 text-center">
              <a href="{{ route('figures.template') }}" class="btn btn-sm btn-outline-secondary">
                📥 Download Template Excel
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card card-custom">
          <div class="card-body">
            <h2 class="card-title text-warning mb-3">Import File SQL</h2>
            <p class="text-muted small">⚠️ Import SQL akan menjalankan query langsung ke database. Harap berhati-hati.</p>
            <ul class="small mb-3">
              <li class="text-muted">Pastikan file SQL aman dan benar</li>
              <li class="text-muted">Backup database sebelum import</li>
            </ul>
            <p class="text-muted small">Pastikan file mengikuti format template berikut:</p>
            <ul class="small mb-3">
              <li class="text-muted"><strong>name</strong> - Nama tokoh/anggota (wajib)</li>
              <li class="text-muted"><strong>minis_inst_code</strong> - Kode kementerian/lembaga (wajib)</li>
              <li class="text-muted"><strong>position_id</strong> - Jabatan/posisi tokoh (wajib)</li>
              <li class="text-muted"><strong>path</strong> - Jalur masuk (opsional)</li>
              <li class="text-muted"><strong>affiliation_name</strong> - Nama organisasi/afiliasi (opsional)</li>
              <li class="text-muted"><strong>faction_id</strong> - ID golongan (opsional)</li>
              <li class="text-muted"><strong>category_id</strong> - ID kategori (opsional)</li>
            </ul>
            <p class="text-muted"><strong>Validasi Relasi:</strong> Pastikan kode/ID sesuai dengan tabel terkait.</p>
            <form method="POST" action="{{ route('figures.import.sql') }}" enctype="multipart/form-data">
              @csrf
              <div class="mb-3">
                <label for="file_sql" class="form-label text-muted">Pilih File:</label>
                <input type="file" name="file_sql" class="form-control" accept=".sql,.txt" required>
              </div>
              <button class="btn btn-warning w-100">Submit</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
