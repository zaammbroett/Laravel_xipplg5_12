<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.students.index') }}">Data Siswa</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h1>Detail Data Siswa</h1>

                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label"><strong>ID</strong></label>
                            <p>{{ $student->id }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>NIS</strong></label>
                            <p>{{ $student->nis }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Nama Lengkap</strong></label>
                            <p>{{ $student->nama_lengkap }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Jenis Kelamin</strong></label>
                            <p>{{ $student->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>NISN</strong></label>
                            <p>{{ $student->nisn ?? '-' }}</p>
                        </div>

                        <div class="mb-3">
                            <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-warning">Edit</a>
                            <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
