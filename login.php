<?php
// Start the PHP session. This is required for session variables.
session_start();

// Inisialisasi variabel pesan error.
$error = "";

// Cek apakah admin sudah login.
// Jika ya, langsung redirect ke halaman admin.
if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header('Location: admin.php');
    exit;
}

// Cek apakah metode request adalah POST, yang berarti form telah disubmit.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Cek apakah username dan password yang disubmit cocok dengan kredensial yang telah ditentukan.
    // CATATAN: Untuk aplikasi nyata, kredensial harus disimpan dengan aman (misalnya, password yang di-hash dalam database).
    if (isset($_POST['username']) && isset($_POST['password']) && $_POST['username'] === 'admin' && $_POST['password'] === 'admin123') {
        // Jika kredensial cocok, atur variabel sesi untuk menunjukkan bahwa pengguna telah login.
        $_SESSION['admin'] = true;
        // Redirect pengguna ke panel admin.
        header('Location: admin.php');
        exit; // Hentikan eksekusi skrip setelah redirect.
    } else {
        // Jika kredensial tidak cocok, atur pesan error.
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Viewport meta tag for responsive design, essential for mobile devices -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <!-- Link to Bootstrap CSS for styling -->
    <link rel="icon" type="image/x-icon" href="dist/pictures/PINTO.png">
    <link rel="stylesheet" href="dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif; /* Use Inter font or a generic sans-serif */
            background-color: #f8f9fa; /* Light grey background */
            display: flex; /* Use flexbox to center content vertically and horizontally */
            justify-content: center;
            align-items: center;
            min-height: 100vh; /* Make sure body takes at least the full viewport height */
            margin: 0; /* Remove default body margin */
        }
        .login-container {
            background-color: #ffffff; /* White background for the login box */
            padding: 2.5rem; /* Ample padding inside the box */
            border-radius: 0.75rem; /* More rounded corners */
            box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.15); /* Stronger shadow for depth */
            max-width: 400px; /* Max width for the login box */
            width: 90%; /* Responsive width */
            text-align: center; /* Center text within the container */
        }
        .login-container h2 {
            margin-bottom: 1.5rem; /* Space below the heading */
            color: #343a40; /* Darker heading color */
        }
        .form-control {
            margin-bottom: 1rem; /* Space below each input field */
            border-radius: 0.375rem; /* Rounded corners for inputs */
        }
        .btn-primary {
            width: 100%; /* Full width button */
            padding: 0.75rem; /* Larger padding for button */
            border-radius: 0.375rem; /* Rounded corners for button */
            font-size: 1.1rem; /* Slightly larger font for button */
            background-color: #007bff; /* Bootstrap primary blue */
            border-color: #007bff;
            transition: all 0.3s ease; /* Smooth transition for hover effects */
        }
        .btn-primary:hover {
            background-color: #0056b3; /* Darker blue on hover */
            border-color: #0056b3;
            transform: translateY(-1px); /* Slight lift effect on hover */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Subtle shadow on hover */
        }
        .alert-danger {
            margin-top: 1rem; /* Space above the error message */
            border-radius: 0.375rem; /* Rounded corners for alert */
        }
    </style>
</head>
<body>
    <!-- Main container for the login form -->
    <div class="login-container">
        <h2>Login Admin</h2>
        <?php
        // Display error message if it's not empty, using Bootstrap's alert classes.
        if (!empty($error)):
        ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <form method="post">
            <div class="mb-3">
                <!-- Username input field with Bootstrap styling -->
                <input type="text" class="form-control" name="username" placeholder="Username" required autocomplete="username">
            </div>
            <div class="mb-3">
                <!-- Password input field with Bootstrap styling -->
                <input type="password" class="form-control" name="password" placeholder="Password" required autocomplete="current-password">
            </div>
            <!-- Submit button with Bootstrap styling -->
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>
</body>
</html>
