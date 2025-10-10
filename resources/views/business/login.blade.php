<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business | Login</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        .image-side {
            background-image: url('https://etimg.etb2bimg.com/photo/82239012.cms');
            background-size: cover;
            background-position: center;
            flex: 1;
        }

        .login-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
        }

        .login-card {
            max-width: 400px;
            width: 100%;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
        }

        @media (max-width: 768px) {
            .image-side {
                display: none;
            }

            .login-side {
                flex: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <!-- Image Side -->
        <div class="image-side"></div>

        <!-- Login/Register Side -->
        <div class="login-side">
            <div class="login-card">
                <h2 class="text-center mb-4" id="formTitle">Business Login</h2>

                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        @foreach ($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" id="authForm">
                    @csrf

                    <!-- Name (only for register) -->
                    <div class="mb-3 d-none" id="nameField">
                        <label for="name" class="form-label">Business Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                            value="{{ old('name') }}">
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="{{ old('email') }}" required autofocus>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <!-- Password Confirmation (only for register) -->
                    <div class="mb-3 d-none" id="confirmPasswordField">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="password_confirmation"
                            name="password_confirmation">
                    </div>

                    <!-- Remember Me (login only) -->
                    <div class="mb-3 form-check" id="rememberField">
                        <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                        <label class="form-check-label" for="remember_me">Remember me</label>
                    </div>

                    <!-- Submit -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary" id="submitButton">Login</button>
                    </div>

                    <!-- Forgot Password Link -->
                    @if (Route::has('password.request'))
                        <div class="text-center mt-3" id="forgotPassword">
                            <a href="{{ route('password.request') }}" class="text-decoration-none">Forgot your
                                password?</a>
                        </div>
                    @endif
                </form>

                <!-- Toggle Button -->
                <div class="text-center mt-4">
                    <button class="btn btn-link" id="toggleModeBtn">Don't have an account? Register</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and Popper -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous">
    </script>
</body>
<script>
    const toggleBtn = document.getElementById('toggleModeBtn');
    const nameField = document.getElementById('nameField');
    const confirmPasswordField = document.getElementById('confirmPasswordField');
    const rememberField = document.getElementById('rememberField');
    const forgotPassword = document.getElementById('forgotPassword');
    const formTitle = document.getElementById('formTitle');
    const submitButton = document.getElementById('submitButton');
    const form = document.getElementById('authForm');

    let isRegistering = false;

    toggleBtn.addEventListener('click', () => {
        isRegistering = !isRegistering;

        if (isRegistering) {
            nameField.classList.remove('d-none');
            confirmPasswordField.classList.remove('d-none');
            rememberField.classList.add('d-none');
            forgotPassword.classList.add('d-none');
            formTitle.textContent = 'Business Registration';
            submitButton.textContent = 'Register';
            toggleBtn.textContent = 'Already have an account? Login';
            form.action = "";
        } else {
            nameField.classList.add('d-none');
            confirmPasswordField.classList.add('d-none');
            rememberField.classList.remove('d-none');
            forgotPassword.classList.remove('d-none');
            formTitle.textContent = 'Business Login';
            submitButton.textContent = 'Login';
            toggleBtn.textContent = "Don't have an account? Register";
            form.action = "";
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ENjdO4Dr2bkBIFxQpeoA6VKHrF3P2zfFfXu9P4eIin1WzT6FV4+1Dcc5I8p5w5NQ" crossorigin="anonymous">
</script>
</script>

</html>
