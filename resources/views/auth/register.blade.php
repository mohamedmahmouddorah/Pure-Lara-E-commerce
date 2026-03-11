<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PureSoft</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body style="min-height: 100vh;">

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-house-door-fill"></i></a>
        <div class="navbar-nav ms-auto">
            <a href="{{ route('home') }}" class="nav-link">Home</a>
            <a href="{{ route('login') }}" class="btn btn-info btn-sm ms-2">Login</a>
        </div>
    </div>
</nav>

<div class="container" style="margin-top: 100px; padding-bottom: 50px;">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="glass-card p-4">
                <h2 class="text-center mb-4">Create New Account</h2>

                @if(session('error'))
                    <div class="alert alert-danger text-center" role="alert" style="display: block;">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger text-center" role="alert" style="display: block;">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
                    </div>
                @endif

                <div id="js-alert" class="alert alert-danger text-center" style="display: none;"></div>

                <form id="regForm" method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Full Name</label>
                            <div class="custom-input-wrapper">
                                <i class="bi bi-person custom-input-icon"></i>
                                <input type="text" class="form-control" name="username" id="u_name" value="{{ old('username') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address</label>
                            <div class="custom-input-wrapper">
                                <i class="bi bi-envelope custom-input-icon"></i>
                                <input type="email" class="form-control" name="email" id="u_email" value="{{ old('email') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <div class="custom-input-wrapper">
                                <i class="bi bi-telephone custom-input-icon"></i>
                                <input type="text" class="form-control" name="phone" id="u_phone" value="{{ old('phone') }}" required>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">National ID (14 digits)</label>
                            <div class="custom-input-wrapper">
                                <i class="bi bi-card-text custom-input-icon"></i>
                                <input type="text" class="form-control" name="national_id" id="u_national" minlength="14" maxlength="14" value="{{ old('national_id') }}" required>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Sign up as:</label>
                            <div class="custom-input-wrapper">
                                <i class="bi bi-people custom-input-icon"></i>
                                <select class="form-select" name="role" required style="padding-left: 45px;">
                                    <option value="buyer" {{ old('role') == 'buyer' ? 'selected' : '' }}>Buyer (Purchase products)</option>
                                    <option value="seller" {{ old('role') == 'seller' ? 'selected' : '' }}>Seller (Sell products)</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <div class="custom-input-wrapper">
                                <i class="bi bi-lock custom-input-icon"></i>
                                <input type="password" class="form-control" name="password" id="u_pass" placeholder="6+ characters" required style="padding-right: 45px;">
                                <i class="bi bi-eye password-toggle" onclick="togglePassword('u_pass', this)"></i>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">Confirm Password</label>
                            <div class="custom-input-wrapper">
                                <i class="bi bi-lock-fill custom-input-icon"></i>
                                <input type="password" class="form-control" name="password_confirmation" id="u_conf" required style="padding-right: 45px;">
                                <i class="bi bi-eye password-toggle" onclick="togglePassword('u_conf', this)"></i>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">Create Account</button>
                    <div class="text-center mt-4">
                        <a href="{{ route('login') }}" class="text-white-50 text-decoration-none">Already have an account? <span class="text-white fw-bold">Login</span></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePassword(inputId, icon) {
        const input = document.getElementById(inputId);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = "password";
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

    document.getElementById('regForm').onsubmit = function(e) {
        const pass = document.getElementById('u_pass').value;
        const conf = document.getElementById('u_conf').value;
        const nat = document.getElementById('u_national').value;
        const alertBox = document.getElementById('js-alert');

        let error = "";

        if (pass.length < 6) {
            error = "⚠️ Password must be at least 6 characters!";
        } else if (pass !== conf) {
            error = "⚠️ Passwords do not match!";
        } else if (nat.length !== 14) {
            error = "⚠️ National ID must be exactly 14 digits!";
        }

        if (error) {
            e.preventDefault();
            alertBox.innerText = error;
            alertBox.style.display = "block";
            return false;
        }
    };
</script>
</body>
</html>
