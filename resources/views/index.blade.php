<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Management</title>

    <!-- Bootstrap 6 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f5f7fb;
            font-family: Arial, sans-serif;
        }

        .main-container {
            max-width: 1000px;
            margin: 50px auto;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .card-header {
            background-color: #ffffff;
            font-weight: bold;
            border-bottom: 1px solid #eeeeee;
        }

        .btn-primary {
            background-color: #4361ee;
            border-color: #4361ee;
        }

        .btn-primary:hover {
            background-color: #304bd6;
            border-color: #304bd6;
        }

        .table th {
            background-color: #ffffff;
            font-weight: bold;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .task-name {
            font-weight: bold;
        }

        .badge-pending {
            background-color: #ffc107;
            color: #212529;
            border-radius: 20px;
            padding: 6px 12px;
        }

        .badge-completed {
            background-color: #00b96b;
            color: #ffffff;
            border-radius: 20px;
            padding: 6px 12px;
        }

        .btn-edit {
            color: #0d9bfa;
            border: 1px solid #0d9bfa;
            background-color: white;
        }

        .btn-edit:hover {
            background-color: #0d9bfa;
            color: white;
        }

        .btn-delete {
            color: #dc3545;
            border: 1px solid #dc3545;
            background-color: white;
        }

        .btn-delete:hover {
            background-color: #dc3545;
            color: white;
        }

        .empty-state {
            color: #6c757d;
        }

        .alert-success {
        background-color: #dff5e5;
        color: #198754;
        border: 1px solid #b7e4c7;
        border-radius: 12px;
        font-weight: bold;
        }

    </style>
</head>

<body>

<div class="container main-container">

    <!-- Judul halaman dan tombol logout -->
    <div class="position-relative text-center mb-4">

        <h2 class="fw-bold">To Do List</h2>

        <p class="text-muted">
            Kelola dan pantau semua tugasmu dengan mudah.
        </p>

        <form action="/logout" method="POST"
            class="position-absolute top-0 end-0">
            @csrf

            <button type="submit"
                    class="btn btn-outline-danger fw-bold">
                Logout
            </button>
        </form>

    </div>

    <!-- Notifikasi sukses -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show"
            role="alert">

            <strong>{{ session('success') }}</strong>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>

        </div>
    @endif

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

    <!-- Form tambah tugas -->
    <div class="card shadow-sm mb-3">

        <div class="card-header py-3">
            Tambah Tugas
        </div>

        <div class="card-body">

            <form action="/tasks" method="POST">
                @csrf

                <!-- Nama tugas -->
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Nama Tugas
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Masukkan nama tugas"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                <!-- Deskripsi tugas -->
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Deskripsi
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="3"
                        placeholder="Masukkan deskripsi tugas"
                        required
                    >{{ old('description') }}</textarea>
                </div>

                <!-- Tombol tambah -->
                <button type="submit"
                        class="btn btn-primary fw-bold">
                    Tambah
                </button>

            </form>

        </div>
    </div>

    <!-- Daftar tugas -->
    <div class="card shadow-sm">

        <div class="card-header py-3">
            Daftar Tugas
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Nama Tugas</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($tasks as $task)

                            <tr>

                                <!-- Nama tugas -->
                                <td class="task-name">
                                    {{ $task->name }}
                                </td>

                                <!-- Deskripsi tugas -->
                                <td>
                                    {{ $task->description }}
                                </td>

                                <!-- Status tugas -->
                                <td>
                                    @if($task->status == 'pending')

                                        <span class="badge badge-pending">
                                            pending
                                        </span>

                                    @else

                                        <span class="badge badge-completed">
                                            completed
                                        </span>

                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td>
                                    <div class="d-flex gap-2">

                                        <!-- Edit -->
                                        <a
                                            href="/tasks/{{ $task->id }}/edit"
                                            class="btn btn-sm btn-edit"
                                        >
                                            Edit
                                        </a>

                                        <!-- Hapus -->
                                        <form
                                            action="/tasks/{{ $task->id }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus tugas ini?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-delete"
                                            >
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <!-- Tampilan jika belum ada tugas -->
                            <tr>
                                <td colspan="4"
                                    class="text-center empty-state py-3">

                                    Belum ada tugas.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>