<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Aplikasi Pengaduan</title>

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

/* Card */
.login-box{
    background:var(--card);
    width:380px;
    padding:36px 34px;
    border-radius:18px;
    box-shadow:0 20px 45px rgba(123,124,255,.25);
}

/* Header */
.login-header{
    text-align:center;
    margin-bottom:26px;
}

.login-header h2{
    margin:0;
    font-size:24px;
    color:var(--text);
}

.login-header p{
    margin-top:6px;
    font-size:13px;
    color:var(--muted);
}

/* Label */
label{
    font-size:13px;
    font-weight:600;
    color:#374151;
}

/* Input */
input,select{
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

input:focus,select:focus{
    outline:none;
    border-color:var(--primary);
    box-shadow:0 0 0 3px rgba(123,124,255,.2);
    background:#fff;
}

/* Button */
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

/* Register link */
.register{
    text-align:center;
    margin-top:18px;
}

.register a{
    color:var(--primary);
    text-decoration:none;
    font-size:13px;
    font-weight:600;
}

.register a:hover{
    text-decoration:underline;
}

/* Error */
.error{
    background:#fee2e2;
    color:#991b1b;
    padding:10px;
    border-radius:12px;
    margin-bottom:18px;
    font-size:13px;
    text-align:center;
}
</style>
</head>

<body>

<div class="login-box">

    <div class="login-header">
        <h2>Aplikasi Pengaduan</h2>
        <p>Silakan login untuk melanjutkan</p>
    </div>

    <form action="/login" method="POST">
        @csrf

        <label>Login sebagai</label>
        <select name="role" required>
            <option value="">-- Pilih Role --</option>
            <option value="siswa">Siswa</option>
            <option value="admin">Admin</option>
        </select>

        <label>Email</label>
        <input type="email" name="email" placeholder="contoh@gmail.com" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••" required>

        <button type="submit">Login</button>
    </form>

    <div class="register">
        <a href="/register">Daftar sebagai siswa</a>
    </div>

</div>

</body>
</html>
