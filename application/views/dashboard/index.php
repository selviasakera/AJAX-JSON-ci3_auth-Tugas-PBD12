
<?php
$nama = $this->session->userdata('nama') ?: 'Selvia Sakera';
$email = $this->session->userdata('email') ?: 'Email belum tersedia';
$status = $this->session->userdata('status') ?: 'Aktif';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CI3 Auth</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #f5f1ef;
            font-family: 'DM Sans', sans-serif;
            color: #393333;
            min-height: 100vh;
        }

        .navbar {
            background: rgba(255,255,255,.92);
            border-bottom: 1px solid #e9dfdc;
            padding: 15px 0;
        }

        .brand {
            color: #762d3c;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .nav-link {
            color: #77706f;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .nav-link:hover {
            color: #762d3c;
        }

        .main-container {
            max-width: 880px;
            margin: 55px auto;
            padding: 0 18px;
        }

        .dashboard-card {
            position: relative;
            overflow: hidden;
            background: #fff;
            border: 1px solid #eee4e1;
            border-radius: 20px;
            padding: 45px;
            box-shadow: 0 12px 35px rgba(87, 48, 48, .06);
        }

        .dashboard-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #762d3c, #bd8790, #ead9d5);
        }

        .small-heading {
            color: #a17b7c;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f7eeee;
            color: #762d3c;
            border: 1px solid #ecdadd;
            border-radius: 30px;
            padding: 8px 15px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            background: #739779;
            border-radius: 50%;
        }

        .dashboard-title {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            font-weight: 700;
            color: #632938;
            margin-top: 23px;
            margin-bottom: 10px;
        }

        .welcome-text {
            font-size: 15px;
            color: #898180;
        }

        .welcome-text strong {
            color: #762d3c;
        }

        .email-box {
            background: #f8f5f3;
            border: 1px solid #eee5e1;
            border-radius: 13px;
            padding: 19px 21px;
            margin-top: 30px;
        }

        .email-label {
            color: #9b8c89;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .email-value {
            color: #5d343d;
            font-size: 14px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .btn-maroon {
            background: #762d3c;
            color: #fff;
            border: 1px solid #762d3c;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 21px;
            transition: .2s;
        }

        .btn-maroon:hover {
            background: #5e202e;
            border-color: #5e202e;
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-logout {
            border-radius: 8px;
            font-size: 12px;
            padding: 7px 14px;
        }

        .footer-note {
            color: #a69b98;
            font-size: 11px;
            text-align: center;
            margin-top: 22px;
        }

        @media (max-width: 768px) {
            .navbar .container {
                flex-wrap: wrap;
                gap: 12px;
            }

            .navbar .container > div {
                flex-wrap: wrap;
                gap: 12px !important;
            }

            .main-container {
                margin: 30px auto;
            }

            .dashboard-card {
                padding: 30px 23px;
            }

            .dashboard-title {
                font-size: 31px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container">
        <a href="<?= site_url('dashboard') ?>" class="brand text-decoration-none">
            CI3 Auth.
        </a>

        <div class="d-flex align-items-center gap-4">
            <a href="<?= site_url('dashboard') ?>" class="nav-link">
                Dashboard
            </a>

            <a href="<?= site_url('mahasiswa') ?>" class="nav-link">
                Data Mahasiswa
            </a>

            <a href="<?= site_url('auth/logout') ?>"
               class="btn btn-outline-secondary btn-logout">
                Logout
            </a>
        </div>
    </div>
</nav>

<div class="main-container">

    <div class="dashboard-card">

        <div class="small-heading">Student Information System</div>

        <span class="status-badge mt-3">
            <span class="status-dot"></span>
            Status: <?= html_escape($status) ?>
        </span>

        <h1 class="dashboard-title">Welcome Back!</h1>

        <p class="welcome-text">
            Selamat datang kembali,
            <strong><?= html_escape($nama) ?>!</strong>
            <br>
            Senang melihatmu kembali di dashboard.
        </p>

        <div class="email-box">
            <div class="email-label">EMAIL TERDAFTAR</div>
            <div class="email-value">
                <?= html_escape($email) ?>
            </div>
        </div>

        <a href="<?= site_url('auth/logout') ?>"
           class="btn btn-maroon mt-4">
            Logout Akun
        </a>

    </div>

    <div class="footer-note">
        © 2026 CI3 Auth · Student Information System
    </div>

</div>

</body>
</html>
