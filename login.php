<?php
// Inisialisasi sesi
session_start();

// Cek jika pengguna sudah login, arahkan ke halaman yang sesuai
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    if(isset($_SESSION["ruangan"]) && $_SESSION["ruangan"] == 'Admin'){
        header("location: dashboard.php");
    } else {
        header("location: dashboard-pegawai.php");
    }
    exit;
}

require_once "config.php";

$email = $password = "";
$email_err = $password_err = $login_err = "";

// Memproses data form saat form disubmit
if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(empty(trim($_POST["email"]))){ $email_err = "Silakan masukkan email."; } else { $email = trim($_POST["email"]); }
    if(empty(trim($_POST["password"]))){ $password_err = "Silakan masukkan password."; } else { $password = trim($_POST["password"]); }
    
    if(empty($email_err) && empty($password_err)){
        $sql = "SELECT id, email, password, ruangan FROM users WHERE email = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = $email;
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);
                if(mysqli_stmt_num_rows($stmt) == 1){                    
                    mysqli_stmt_bind_result($stmt, $id, $email, $hashed_password, $ruangan);
                    if(mysqli_stmt_fetch($stmt)){
                        if(password_verify($password, $hashed_password)){
                            session_start();
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["email"] = $email;
                            $_SESSION["ruangan"] = $ruangan;
                            
                            if($ruangan == 'Admin'){ header("location: dashboard.php"); } else { header("location: dashboard-pegawai.php"); }
                        } else{ $login_err = "Email atau password salah."; }
                    }
                } else{ $login_err = "Email atau password salah."; }
            } else{ echo "Oops! Terjadi kesalahan."; }
            mysqli_stmt_close($stmt);
        }
    }
    mysqli_close($link);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Surat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white rounded-2xl shadow-lg max-w-sm w-full overflow-hidden">
        <!-- Bagian Atas Warna Gelap -->
        <div class="bg-gray-800 p-8">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-2xl font-bold text-white">LOGIN</h1>
                    <p class="text-sm text-gray-300 mt-1">Welcome back to SURAT APP</p>
                </div>
                <img src="img/logokpu.png" alt="Logo" class="w-12 h-12 bg-white p-1 rounded-md">
            </div>
        </div>

        <div class="p-8">
            <?php 
            if(!empty($login_err)){
                echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">' . $login_err . '</div>';
            }        
            ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="space-y-6">
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" id="email" placeholder="your@email.com" class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 <?php echo (!empty($email_err)) ? 'border-red-500' : 'border-gray-300'; ?>" value="<?php echo $email; ?>">
                </div>
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" id="password" placeholder="••••••••" class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 <?php echo (!empty($password_err)) ? 'border-red-500' : 'border-gray-300'; ?>">
                </div>
                
                <button type="submit" class="w-full bg-gray-800 text-white font-bold py-3 rounded-lg hover:bg-gray-900 transition-colors duration-300">Log In</button>
            </form>
        </div>
    </div>

</body>
</html>
