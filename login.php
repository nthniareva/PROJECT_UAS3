<!doctype html>
<html class="no-js" lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Login - Sistem Toko Yan</title>
    <meta name="description" content="Sistem Manajemen Toko Yan">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="https://i.imgur.com/QRAUqs9.png">
    <link rel="shortcut icon" href="images/TokoYan.jpg">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/normalize.css@8.0.0/normalize.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lykmapipo/themify-icons@0.1.2/css/themify-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pixeden-stroke-7-icon@1.2.3/pe-icon-7-stroke/dist/pe-icon-7-stroke.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.2.0/css/flag-icon.min.css">
    <link rel="stylesheet" href="assets/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- STYLE PROFESIONAL -->
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --success: #27ae60;
            --border-radius: 12px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: linear-gradient(rgba(44, 62, 80, 0.85), rgba(44, 62, 80, 0.9)),
                url("images/gedung.webp") center/cover no-repeat fixed;
            min-height: 100vh;
            font-family: 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif;
            color: #333;
            line-height: 1.6;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .company-logo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .company-logo:hover {
            transform: scale(1.05);
        }

        .company-name {
            color: white;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: 1px;
        }

        .company-tagline {
            color: rgba(255, 255, 255, 0.8);
            font-size: 16px;
            font-weight: 400;
        }

        .login-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        .card-header {
            background: var(--primary);
            padding: 25px 30px;
            text-align: center;
        }

        .card-title {
            color: white;
            font-size: 24px;
            font-weight: 600;
            margin: 0;
            letter-spacing: 0.5px;
        }

        .card-subtitle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            margin-top: 8px;
        }

        .card-body {
            padding: 40px 35px 35px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            height: 52px;
            padding: 0 45px 0 15px;
            border: 2px solid #e0e6ed;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: #f8fafc;
        }

        .form-control:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            outline: none;
            background-color: white;
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 40px;
            color: #94a3b8;
            font-size: 16px;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            border-radius: 4px;
            border: 2px solid #cbd5e1;
            cursor: pointer;
            position: relative;
        }

        .remember-me input[type="checkbox"]:checked {
            background-color: var(--secondary);
            border-color: var(--secondary);
        }

        .remember-me input[type="checkbox"]:checked::after {
            content: '✓';
            position: absolute;
            color: white;
            font-weight: bold;
            font-size: 12px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .remember-me label {
            color: #64748b;
            font-weight: 500;
            cursor: pointer;
            font-size: 14px;
        }

        .forgot-password {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .forgot-password:hover {
            color: #2980b9;
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            height: 52px;
            background: linear-gradient(135deg, var(--secondary), #2980b9);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #2980b9, var(--secondary));
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(52, 152, 219, 0.3);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .login-divider {
            position: relative;
            text-align: center;
            margin: 30px 0;
        }

        .login-divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e2e8f0;
        }

        .login-divider span {
            display: inline-block;
            background: white;
            padding: 0 15px;
            color: #64748b;
            font-size: 13px;
            font-weight: 500;
            position: relative;
        }

        .social-login {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 30px;
        }

        .btn-social {
            height: 48px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            background: white;
            color: #475569;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-social:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-social.facebook:hover {
            background: #1877f2;
            color: white;
            border-color: #1877f2;
        }

        .btn-social.twitter:hover {
            background: #1da1f2;
            color: white;
            border-color: #1da1f2;
        }

        .register-link {
            text-align: center;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 15px;
        }

        .register-link a {
            color: var(--secondary);
            font-weight: 600;
            text-decoration: none;
            margin-left: 5px;
            transition: color 0.3s ease;
        }

        .register-link a:hover {
            color: #2980b9;
            text-decoration: underline;
        }

        .footer-text {
            text-align: center;
            margin-top: 30px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
        }

        .copyright {
            margin-top: 5px;
            font-size: 13px;
        }

        /* Responsive Design */
        @media (max-width: 576px) {
            .login-container {
                max-width: 100%;
            }

            .card-body {
                padding: 30px 25px;
            }

            .social-login {
                grid-template-columns: 1fr;
            }

            .company-logo {
                width: 100px;
                height: 100px;
            }

            .company-name {
                font-size: 24px;
            }

            body {
                padding: 15px;
            }
        }

        @media (max-width: 400px) {
            .form-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .card-body {
                padding: 25px 20px;
            }
        }

        /* Input Focus Animation */
        .form-control:focus+.input-icon {
            color: var(--secondary);
        }

        /* Loading State */
        .btn-login.loading {
            position: relative;
            color: transparent;
        }

        .btn-login.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>

    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>

</head>

<body>

    <div class="login-container">
        <div class="login-header">
            <img src="images/TokoYan.jpg" alt="Logo Toko Yan" class="company-logo">
            <h1 class="company-name">TOKO YAN</h1>
            <p class="company-tagline">Sistem Manajemen Terintegrasi</p>
        </div>

        <div class="login-card">
            <div class="card-header">
                <h2 class="card-title">Login ke Sistem</h2>
                <p class="card-subtitle">Masukkan kredensial Anda untuk melanjutkan</p>
            </div>

            <div class="card-body">
                <form method="POST" action="proses_login.php" id="loginForm">
                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username" required>
                        <span class="input-icon"><i class="fa fa-user"></i></span>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        <span class="input-icon"><i class="fa fa-lock"></i></span>
                    </div>

                    <div class="form-options">
                        <div class="remember-me">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">Ingat Saya</label>
                        </div>
                        <a href="#" class="forgot-password">Lupa Password?</a>
                    </div>

                    <button type="submit" class="btn-login" id="loginButton">
                        <i class="fa fa-sign-in"></i>
                        Masuk ke Sistem
                    </button>

                    <div class="login-divider">
                        <span>Atau masuk dengan</span>
                    </div>

                    <div class="social-login">
                        <button type="button" class="btn-social facebook">
                            <i class="ti-facebook"></i>
                            Facebook
                        </button>
                        <button type="button" class="btn-social twitter">
                            <i class="ti-twitter"></i>
                            Twitter
                        </button>
                    </div>

                    <div class="register-link">
                        Tidak memiliki akun?
                        <a href="#">Daftar disini</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="footer-text">
            <p>© 2023 Sistem Toko Yan. Seluruh hak cipta dilindungi.</p>
            <p class="copyright">Versi 2.0.1</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function() {
            // Form validation dengan loading state
            $('#loginForm').on('submit', function(e) {
                e.preventDefault();
                
                var username = $('#username').val().trim();
                var password = $('#password').val().trim();
                
                if (!username || !password) {
                    showError('Harap isi semua field yang diperlukan.');
                    return false;
                }
                
                // Simulasi loading
                $('#loginButton').addClass('loading').prop('disabled', true);
                
                // Kirim form (setTimeout untuk simulasi)
                setTimeout(() => {
                    this.submit();
                }, 1500);
                
                return true;
            });
            
            // Efek focus pada input
            $('.form-control').on('focus', function() {
                $(this).parent().addClass('focused');
            }).on('blur', function() {
                if ($(this).val() === '') {
                    $(this).parent().removeClass('focused');
                }
            });
            
            // Toggle password visibility (opsional)
            $('.input-icon').on('click', function() {
                var input = $(this).siblings('.form-control');
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    $(this).html('<i class="fa fa-eye-slash"></i>');
                } else {
                    input.attr('type', 'password');
                    $(this).html('<i class="fa fa-eye"></i>');
                }
            });
            
            // Social buttons
            $('.btn-social').on('click', function() {
                alert('Fitur login dengan sosial media sedang dalam pengembangan.');
            });
            
            // Forgot password
            $('.forgot-password').on('click', function(e) {
                e.preventDefault();
                alert('Silakan hubungi administrator untuk reset password.');
            });
            
            // Register link
            $('.register-link a').on('click', function(e) {
                e.preventDefault();
                alert('Fitur pendaftaran hanya tersedia melalui administrator.');
            });
            
            function showError(message) {
                // Buat elemen error
                var errorDiv = $('<div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-top: 15px;">' +
                    message +
                    '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                    '<span aria-hidden="true">&times;</span>' +
                    '</button>' +
                    '</div>');
                
                // Hapus alert sebelumnya jika ada
                $('.alert').remove();
                
                // Tambahkan alert sebelum form
                $('#loginForm').prepend(errorDiv);
                
                // Auto remove setelah 5 detik
                setTimeout(() => {
                    errorDiv.alert('close');
                }, 5000);
            }
        });
    </script>

</body>

</html>