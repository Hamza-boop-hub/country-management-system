<!DOCTYPE html>
<html>

<head>
    <title>Show Data</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            padding: 40px;
        }
        .toast-message {
    position: fixed;
    top: 20px;
    right: 20px;
    background: linear-gradient(135deg, #00c6ff, #0072ff);
    color: white;
    padding: 15px 25px;
    border-radius: 12px;
    box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.2);
    font-size: 14px;
    font-weight: bold;
    z-index: 9999;
    animation: slideIn 0.5s ease, fadeOut 0.5s ease 3s forwards;
}

@keyframes slideIn {
    from {
        transform: translateX(100px);
        opacity: 0;
    }

    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes fadeOut {
    to {
        opacity: 0;
        transform: translateY(-20px);
    }
}

        .custom-btn {
            padding: 4px 10px;
            font-size: 12px;
            border-radius: 18px;
            transition: 0.2s ease;
        }

        .custom-btn:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }

        .table tbody tr:hover {
            background-color: transparent !important;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.2);
        }

        .table-fixed {
            table-layout: fixed;
            width: 100%;
        }

        .table th,
        .table td {
            vertical-align: middle;
            word-wrap: break-word;
        }

        .table th {
            background: #667eea;
            color: white;
        }

        h2 {
            color: white;
            text-align: center;
            margin-bottom: 20px;
        }

        .btn-back {
            border-radius: 10px;
        }
    </style>
</head>

<body>
    @if(session('success'))

<div id="toast" class="toast-message">
    🎉 {{ session('success') }}
</div>

@endif

    <h2>🌍 All Countries Data</h2>

    <div class="container">
        <div class="card p-4">

            <table class="table table-hover text-center table-fixed">
                <thead>
                    <tr>
                        <th style="width: 25%;">ID</th>
                        <th style="width: 35%;">Country Name</th>
                        <th style="width: 25%;">Country Code</th>
                        <th style="width: 15%;">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($data as $d)
                        <tr>
                            <td>{{ $d->id }}</td>
                            <td>{{ $d->country_name }}</td>
                            <td>{{ $d->country_code }}</td>

                            <!-- ✅ ACTION COLUMN FIXED -->
                            <td class="text-center align-middle">
                                <div class="d-flex justify-content-center align-items-center gap-2 flex-nowrap">

                                    <!-- CITIES -->
                                    <a href="/country/{{ $d->id }}/cities"
                                       class="btn btn-primary btn-sm custom-btn">
                                        Cities
                                    </a>

                                    <!-- EDIT -->
                                    <a href="{{ route('country.edit', $d->id) }}"
                                       class="btn btn-warning btn-sm custom-btn">
                                        ✏️
                                    </a>

                                    <!-- DELETE -->
                                    <form id="delete-form-{{ $d->id }}"
                                          action="{{ route('country.delete', $d->id) }}"
                                          method="POST"
                                          class="m-0 p-0">

                                        @csrf
                                        @method('DELETE')

                                        <button type="button"
                                            onclick="confirmDelete({{ $d->id }})"
                                            class="btn btn-danger btn-sm custom-btn">
                                            🗑
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>

            <a href="/country" class="btn btn-light btn-back mt-3">
                ⬅ Back
            </a>

        </div>
    </div>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert Delete -->
    <script>
          setTimeout(() => {

        let toast = document.getElementById('toast');

        if (toast) {

            toast.style.display = 'none';

        }

    }, 3500);
        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This data will be deleted permanently!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>

</body>
</html>