<?php
session_start();
include 'config/koneksi.php';

if (isset($_SESSION['admin_logged_in']) &&$_SESSION['admin_logged_in'] === true) {
    header("Location: pages/dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password =$_POST['password'] ?? '';

       if ($username === "" || $password === "") {
        $error = "Username dan password wajib diisi.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, nama_lengkap, username, password FROM users WHERE username = ? LIMIT 1");

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user   = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);

            $stored_pass = (string)($user['password'] ?? '');$is_valid    = false;

            if ($user &&$stored_pass !== "") {
                if (password_verify($password, $stored_pass)) {$is_valid = true;
                } elseif (hash_equals($stored_pass, $password)) {$is_valid = true;
                    // Upgrade otomatis ke bcrypt hash agar lebih aman
                    $new_hash = password_hash($password, PASSWORD_DEFAULT);
                    $upd = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
                    if ($upd) {
                        $uid = (int)$user['id'];
                        mysqli_stmt_bind_param($upd, "si", $new_hash,$uid);
                        mysqli_stmt_execute($upd);
                        mysqli_stmt_close($upd);
                    }
                }
            }

            if ($is_valid) {
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id']        = (int)$user['id'];
                $_SESSION['admin_nama']      =$user['nama_lengkap'] ?: 'Administrator';
                $_SESSION['admin_username']  =$user['username'];

                header("Location: pages/dashboard.php");
                exit;
            } else {
                $error = "Username atau password salah";
            }
        } else {
            $error = "Query database gagal: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SMK Mutiara Indah 2</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container" style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 32px 20px;">
        <div class="form-box glass-strong" style="width: 100%; max-width: 430px;">
            <span class="badge badge-teal">Admin Panel &bull; SMK Mutiara Indah 2</span>
            <h2 style="font-size: 1.55rem; font-weight: 800; margin-bottom: 6px;">Masuk Administrator</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 20px;">
                Kelola data jurusan, berita sekolah, dan pendaftar PPDB.
            </p>

            <?php if ($error !== "") : ?>
                <div class="alert alert-error"><?= htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required placeholder="admin" autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="admin123">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 6px;">Masuk ke Dashboard</button>
            </form>

            <div style="margin-top: 18px; text-align: center;">
                <a href="index.php" style="color: var(--text-muted); font-size: 0.88rem; text-decoration: none; font-weight: 600;">
                    &larr; Kembali ke Halaman Utama Sekolah
                </a>
            </div>
        </div>
    </div>
</body>
</html>
