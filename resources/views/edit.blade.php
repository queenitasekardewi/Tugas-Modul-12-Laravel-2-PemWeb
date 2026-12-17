<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas - To Do List</title>

    <!-- Bootstrap 6 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f1f3f5;
            font-family: Arial, sans-serif;
        }

        .main-container {
            max-width: 650px;
            margin: 50px auto;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .form-label {
            font-weight: bold;
        }

        .btn-primary {
            background-color: #0d8df0;
            border-color: #0d8df0;
        }

        .btn-primary:hover {
            background-color: #0876cc;
            border-color: #0876cc;
        }

        .btn-secondary-outline {
            background-color: white;
            color: #6c757d;
            border: 1px solid #adb5bd;
        }

        .btn-secondary-outline:hover {
            background-color: #6c757d;
            color: white;
        }
    </style>
</head>

<body>

<div class="container main-container">

    <!-- Judul halaman -->
    <h2 class="fw-bold mb-4">Edit Tugas</h2>

    <!-- Pesan error validasi -->
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form edit tugas -->
    <div class="card shadow-sm">
        <div class="card-body p-4">

            <form action="/tasks/{{ $task->id }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Nama tugas -->
                <div class="mb-3">
                    <label class="form-label">
                        Nama Tugas
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $task->name) }}"
                        placeholder="Masukkan nama tugas"
                        required
                    >
                </div>

                <!-- Deskripsi tugas -->
                <div class="mb-3">
                    <label class="form-label">
                        Deskripsi
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"
                        placeholder="Masukkan deskripsi tugas"
                        required
                    >{{ old('description', $task->description) }}</textarea>
                </div>

                <!-- Status tugas -->
                <div class="mb-3">
                    <label class="form-label">
                        Status
                    </label>

                    <select name="status" class="form-select" required>
                        <option value="pending"
                            {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>
                            pending
                        </option>

                        <option value="completed"
                            {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>
                            completed
                        </option>
                    </select>
                </div>

                <!-- Tombol aksi -->
                <div class="d-flex gap-2">

                <button type="submit" class="btn btn-primary fw-bold">
                    Simpan
                </button>

                <a href="/" class="btn btn-secondary-outline fw-bold">
                    Batal
                </a>

                </div>

            </form>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>