<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register Siswa</title>

<style>
:root{
    --primary:#7b7cff;
    --secondary:#8b5cf6;
    --bg:#eef0f7;
    --card:#ffffff;
    --text:#1f2937;
    --muted:#6b7280;
    --border:#e5e7eb;
}

body{
    margin:0;
    font-family:'Segoe UI',system-ui,sans-serif;
    min-height:100vh;
    background:linear-gradient(135deg,#eef0f7,#e9ebf5);
    display:flex;
    justify-content:center;
    align-items:center;
}

.register-box{
    background:var(--card);
    width:380px;
    padding:36px 34px;
    border-radius:18px;
    box-shadow:0 20px 45px rgba(123,124,255,.25);
}

.register-box h2{
    text-align:center;
    margin-bottom:24px;
    color:var(--text);
}

label{
    font-size:13px;
    font-weight:600;
    color:#374151;
}

input{
    width:100%;
    padding:12px 14px;
    margin-top:6px;
    margin-bottom:16px;
    border-radius:12px;
    border:1px solid var(--border);
    font-size:14px;
    background:#f8f9fd;
    transition:.25s;
}

input:focus{
    outline:none;
    border-color:var(--primary);
    box-shadow:0 0 0 3px rgba(123,124,255,.2);
    background:#fff;
}

button{
    width:100%;
    padding:13px;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    border:none;
    border-radius:14px;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:.25s;
    box-shadow:0 10px 25px rgba(123,124,255,.35);
}

button:hover{
    transform:translateY(-1px);
    box-shadow:0 14px 30px rgba(123,124,255,.45);
}

.login-link{
    text-align:center;
    margin-top:18px;
}

.login-link a{
    color:var(--primary);
    text-decoration:none;
    font-size:13px;
    font-weight:600;
}

.login-link a:hover{
    text-decoration:underline;
}

.error{
    background:#fee2e2;
    color:#991b1b;
    padding:10px;
    border-radius:12px;
    margin-bottom:16px;
    font-size:13px;
}

.success{
    background:#dcfce7;
    color:#166534;
    padding:10px;
    border-radius:12px;
    margin-bottom:16px;
    font-size:13px;
}
</style>
</head>

<body>

<div class="register-box">
    <h2>Register Siswa</h2>

    <form method="POST" action="/register">
        @csrf

        <label>Nama Lengkap</label>
        <input type="text" name="name" placeholder="Nama lengkap" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="contoh@gmail.com" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Minimal 5 karakter" required>

        <button type="submit">Register</button>
    </form>

    <div class="login-link">
        <a href="/login">Sudah punya akun? Login</a>
    </div>
</div>

</body>
</html>
