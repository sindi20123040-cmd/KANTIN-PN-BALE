<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Kantin Digital PN Bale Bandung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --navy: #002d5a;
            --gold: #d4af37;
            --light-bg: #f4f7fa;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--light-bg);
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            width: 100%;
            max-width: 1000px;
            background-color: #fff;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(0, 45, 90, 0.1);
            display: flex;
            min-height: 600px;
        }

        /* Bagian Kiri (Visual) */
        .login-visual {
            flex: 1;
            background: linear-gradient(135deg, var(--navy) 0%, #004a94 100%);
            padding: 60px;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        .login-visual::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            top: -100px; right: -100px;
        }

        .visual-logo {
            color: var(--gold);
            margin-bottom: 30px;
        }

        .login-visual h1 {
            font-weight: 700;
            font-size: 2.8rem;
            letter-spacing: -1px;
            line-height: 1.2;
            margin-bottom: 15px;
        }

        .login-visual p {
            color: rgba(255,255,255,0.7);
            font-size: 1.1rem;
            font-weight: 400;
            max-width: 350px;
        }

        /* Bagian Kanan (Form) */
        .login-form-section {
            flex: 1;
            padding: 80px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 40px;
        }

        .form-header h3 {
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 5px;
        }

        .form-header p {
            color: #888;
            margin-bottom: 0;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group-custom i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0a0a0;
            transition: 0.3s;
            z-index: 10;
        }

        .form-control-custom {
            width: 100%;
            padding: 18px 20px 18px 55px;
            border-radius: 15px;
            border: 2px solid #eee;
            background-color: #fff;
            font-weight: 500;
            color: var(--navy);
            transition: 0.3s;
        }

        .form-control-custom:focus {
            border-color: var(--navy);
            box-shadow: 0 5px 15px rgba(0, 45, 90, 0.05);
            outline: none;
        }

        .form-control-custom:focus + i {
            color: var(--navy);
        }

        .form-label-custom {
            font-weight: 600;
            color: var(--navy);
            font-size: 0.9rem;
            margin-bottom: 8px;
            display: block;
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            border-radius: 15px;
            background-color: var(--navy);
            color: #fff;
            border: none;
            font-weight: 700;
            font-size: 1.1rem;
            margin-top: 10px;
            transition: all 0.3s;
            box-shadow: 0 8px 20px rgba(0, 45, 90, 0.2);
        }

        .btn-login:hover {
            background-color: #003d7a;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 45, 90, 0.25);
        }

        .login-footer {
            margin-top: auto;
            text-align: center;
            color: #aaa;
            font-size: 0.85rem;
            padding-top: 30px;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .login-container { flex-direction: column; max-width: 500px; margin: 20px; }
            .login-visual { padding: 40px; text-align: center; align-items: center; border-radius: 30px 30px 0 0; }
            .login-visual p { max-width: 100%; }
            .login-form-section { padding: 40px; }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-visual shadow">
            <div class="visual-logo">
                <i class="fas fa-gavel fa-4x"></i>
            </div>
            <h1>Kantin<br>Digital</h1>
            <div style="height: 3px; width: 60px; background: var(--gold); margin: 15px 0 20px 0;"></div>
            <p>Pengelolaan Praktis & Transparan untuk Koperasi PN Bale Bandung.</p>
        </div>

        <div class="login-form-section">
            <div class="form-header">
                <h3>Selamat Datang</h3>
                <p>Silakan masuk ke akun administrator Anda.</p>
            </div>

            <form action="<?= base_url('auth/loginProcess') ?>" method="post">
                
                <div class="mb-3">
                    <label class="form-label-custom">USERNAME</label>
                    <div class="input-group-custom">
                        <i class="fas fa-user"></i>
                        <input type="text" name="username" class="form-control-custom" placeholder="Masukkan username Anda" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label-custom">PASSWORD</label>
                    <div class="input-group-custom">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" class="form-control-custom" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-login">
                    MASUK SISTEM <i class="fas fa-sign-in-alt ms-2"></i>
                </button>
            </form>

            <div class="login-footer">
                &copy; <?= date('Y') ?> Koperasi PN Bale Bandung. All rights reserved.
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>