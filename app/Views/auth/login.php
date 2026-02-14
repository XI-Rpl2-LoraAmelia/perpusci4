<!DOCTYPE html>
<html>
<head>
    <title>Login Perpustakaan</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
                background-image: url('/assets/img/bg1.jpg');
                background-size: cover;      
                background-position: center;  
                background-repeat: no-repeat; 
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }


        .login-card {
            width: 400px;
            border-radius: 20px;
        }
    </style>
</head>
<body>

<div class="card shadow-lg login-card">
    
    <div class="card-header text-center bg-primary text-white">
        <h4><i class="bi bi-book-half"></i> Login Perpustakaan</h4>
    </div>

    <div class="card-body">

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/login">

            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-person"></i>
                    </span>
                    <input type="text" name="username" class="form-control" placeholder="Masukan Username" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password" name="password" class="form-control" placeholder="Masukan Password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>

        </form>

    </div>

    <div class="card-footer text-center">
        <small>© <?= date('Y'); ?> Sistem Perpustakaan</small>
    </div>

</div>

</body>
</html>
