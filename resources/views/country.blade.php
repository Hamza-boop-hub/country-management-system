<!DOCTYPE html>
<html>

<head>
    <title>Country Form</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #74ebd5, #9face6);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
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

        .card {
            width: 400px;
            border-radius: 15px;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.2);
        }

        .btn-custom {
            width: 100%;
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <div class="card p-4">
        <h3 class="text-center mb-3">Add Country</h3>
        @if (session('success'))
            <div id="toast" class="toast-message">
                🎉 {{ session('success') }}
            </div>
        @endif

        <form method="POST"
            action="{{ isset($editData) ? route('country.update', $editData->id) : route('country.store') }}">
            @csrf

            <!-- Country Name -->
            <div class="mb-3">
                <label>Country Name</label>
                <input type="text" name="country_name" class="form-control"
                    value="{{ $editData->country_name ?? '' }}" placeholder="Enter Country Name" required>
            </div>

            <!-- Country Code -->
            <div class="mb-3">
                <label>Country Code</label>
                <input type="text" name="country_code" class="form-control"
                    value="{{ $editData->country_code ?? '' }}" placeholder="Enter Country Code" required>
            </div>

            <button type="submit" class="btn btn-primary btn-custom">
                {{ isset($editData) ? 'Update' : 'Save' }}
            </button>
        </form>

        <a href="/showdata" class="btn btn-success btn-custom mt-3">
            Show Data
        </a>
    </div>
    <script>
        setTimeout(() => {
            let toast = document.getElementById('toast');
            if (toast) {
                toast.style.display = 'none';
            }
        }, 3500);
    </script>

</body>


</html>
