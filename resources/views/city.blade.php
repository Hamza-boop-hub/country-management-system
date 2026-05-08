<!DOCTYPE html>
<html>

<head>
    <title>City Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            padding: 40px;
        }

        h2 {
            color: white;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.2);
        }

        .table th {
            background: #667eea;
            color: white;
        }

        .toast-custom {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            z-index: 9999;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<h2>City Management</h2>

<div class="container">

<!-- SUCCESS MESSAGE -->
@if(session('success'))
<div class="toast-custom">
    {{ session('success') }}
</div>
@endif

<!-- FORM -->
<div class="card p-3 mb-3">

<form method="POST" action="/city/store">
    @csrf

    <!-- 🔥 IMPORTANT -->
    <input type="hidden" name="country_id" value="{{ $country->id }}">

    <div class="row align-items-center">

        <!-- CITY INPUT -->
        <div class="col-md-10">
            <input type="text"
                   name="city_name"
                   class="form-control"
                   placeholder="Enter City Name"
                   required>
        </div>

        <!-- BUTTON -->
        <div class="col-md-2">
            <button class="btn btn-primary w-100">
                Save
            </button>
        </div>

    </div>

</form>

</div>

<!-- TABLE -->
<div class="card p-3">

<table class="table table-hover text-center">

<thead>
    <tr>
        <th>Country Name</th>
        <th>Country Code</th>
        <th>City</th>
        <th>Action</th>
    </tr>
</thead>

<tbody>

@foreach($cities as $city)

<tr>

    <td>{{ $city->country->country_name ?? '' }}</td>

    <td>{{ $city->country->country_code ?? '' }}</td>

    <td>{{ $city->city_name }}</td>

    <td>

        <!-- DELETE -->
        <a href="javascript:void(0)"
           onclick="confirmDelete({{ $city->id }})"
           class="btn btn-danger btn-sm">
            🗑
        </a>

    </td>

</tr>

@endforeach

</tbody>

</table>

<!-- BACK -->
<div class="text-center mt-3">
    <a href="/showdata" class="btn btn-secondary">
        ⬅ Back
    </a>
</div>

</div>

</div>

<!-- SCRIPTS -->
<script>

    // AUTO HIDE TOAST
    setTimeout(() => {
        let toast = document.querySelector('.toast-custom');

        if (toast) {
            toast.style.display = 'none';
        }
    }, 1500);

    // DELETE ALERT
    function confirmDelete(id) {

        Swal.fire({
            title: "Are you sure?",
            text: "This city will be deleted!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!"
        })

        .then((result) => {

            if (result.isConfirmed) {

                window.location.href = "/city/delete/" + id;

            }

        });

    }

</script>

</body>
</html>