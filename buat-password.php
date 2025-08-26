<?php

// Ganti password di sini jika Anda mau
$password_untuk_login = "123456";

// Enkripsi password
$hash_untuk_database = password_hash($password_untuk_login, PASSWORD_DEFAULT);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Generator Hash Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-6 rounded-lg shadow-md text-center">
        <h1 class="text-xl font-bold mb-4">Password untuk Login</h1>
        <p class="text-2xl font-mono p-2 bg-gray-200 rounded"><?php echo $password_untuk_login; ?></p>
        
        <h2 class="text-xl font-bold mt-6 mb-4">Hash untuk Database (Salin Ini)</h2>
        <textarea readonly class="w-full h-24 p-2 font-mono text-sm bg-gray-200 rounded focus:outline-none"><?php echo $hash_untuk_database; ?></textarea>
    </div>
</body>
</html>
