<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem Surat</title>

    <link href="<?= base_url('sb-admin') ?>/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="<?= base_url('sb-admin') ?>/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(to right, #f0f4f8, #dfe9f3);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-card {
            background: #ffffff;
            padding: 3rem 2.5rem;
            border-radius: 1.2rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            max-width: 400px;
            width: 100%;
            text-align: center;
            animation: fadeIn 0.6s ease;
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

        .login-card img {
            width: 80px;
            margin-bottom: 1.2rem;
        }

        .login-card h1 {
            font-size: 1.5rem;
            color: #4e73df;
            font-weight: 700;
            margin-bottom: 0.3rem;
        }

        .login-card p {
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 2rem;
        }

        .form-control {
            border-radius: 0.5rem;
            font-size: 0.95rem;
            padding: 0.75rem;
        }

        .btn-login {
            margin-top: 1rem;
            background-color: #4e73df;
            border: none;
            padding: 0.6rem;
            font-weight: 600;
            color: white;
            border-radius: 0.5rem;
            transition: background-color 0.3s ease;
        }

        .btn-login:hover {
            background-color: #375aba;
        }

        .alert {
            font-size: 0.9rem;
            border-radius: 0.5rem;
            text-align: left;
        }

        footer {
            position: absolute;
            bottom: 1rem;
            font-size: 0.8rem;
            color: #888;
        }
    </style>
</head>

<body>

    <div class="login-card">
        <!-- Logo -->
        <img src="<?= base_url('uploads/gambar/logosem.png') ?>" alt="Logo Instansi">

        <!-- Judul -->
        <h1>Sistem Surat Digital</h1>
        <p>Login untuk mengelola surat masuk & keluar Dinas Tenaga Kerja Kota Semarang</p>

        <!-- Flash Message -->
        <?php if ($this->session->flashdata('success')) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('success') ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        <?php elseif ($this->session->flashdata('error')) : ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('error') ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        <?php endif ?>

        <!-- Form -->
        <form method="POST" action="<?= base_url('login/proses_login') ?>">
            <div class="form-group">
                <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required autocomplete="off">
            </div>
            <div class="form-group">
                <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
            </div>
            <button type="submit" class="btn btn-login btn-block" name="login">Login</button>
        </form>
    </div>

    <footer>
        &copy; <?= date('Y') ?> Dinas XYZ – Sistem Informasi Surat
    </footer>

    <!-- Scripts -->
    <script src="<?= base_url('sb-admin') ?>/vendor/jquery/jquery.min.js"></script>
    <script src="<?= base_url('sb-admin') ?>/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('sb-admin') ?>/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="<?= base_url('sb-admin') ?>/js/sb-admin-2.min.js"></script>

</body>

</html>
