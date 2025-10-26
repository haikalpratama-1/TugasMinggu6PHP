<?php
$valid_username = "admin";
$valid_password = "12345";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username === $valid_username && $password === $valid_password) {
    echo "
    <body style='
        margin:0;
        height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        flex-direction:column;
        background:linear-gradient(135deg,#00b09b,#96c93d);
        font-family:Poppins,sans-serif;
        color:white;
        text-align:center;
    '>
        <h1>✅ Login Berhasil!</h1>
        <p>Selamat datang, <strong>" . htmlspecialchars($username) . "</strong> 🎉</p>
        <a href='login.html' style='
            background:white;
            color:#00b09b;
            text-decoration:none;
            padding:10px 20px;
            border-radius:10px;
            margin-top:20px;
            font-weight:bold;
        '>Kembali</a>
    </body>";
} else {
    echo "
    <body style='
        margin:0;
        height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        flex-direction:column;
        background:linear-gradient(135deg,#ff416c,#ff4b2b);
        font-family:Poppins,sans-serif;
        color:white;
        text-align:center;
    '>
        <h1>❌ Login Gagal!</h1>
        <p>Username atau password salah.</p>
        <a href='login.html' style='
            background:white;
            color:#ff4b2b;
            text-decoration:none;
            padding:10px 20px;
            border-radius:10px;
            margin-top:20px;
            font-weight:bold;
        '>Coba Lagi</a>
    </body>";
}
?>
