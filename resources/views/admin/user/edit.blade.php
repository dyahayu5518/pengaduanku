<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit User</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
    box-sizing:border-box;
    margin:0;
    padding:0;
    font-family:'Poppins',sans-serif;
}

body{
    background:#e9ecf5;
    display:flex;
    min-height:100vh;
}

/* ================= SIDEBAR ================= */
.sidebar{
    width:90px;
    background:linear-gradient(180deg,#6f7cff,#8b5cf6);
    border-radius:0 25px 25px 0;
    padding:20px 0;
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:20px;
}

.sidebar .icon{
    width:46px;
    height:46px;
    background:rgba(255,255,255,.15);
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:18px;
    cursor:pointer;
    text-decoration:none;
    transition:.25s;
}

.sidebar .icon:hover{
    background:rgba(255,255,255,.3);
    transform:translateY(-2px);
}

/* ================= MAIN ================= */
.main{
    flex:1;
    padding:30px;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.header h2{
    color:#2f2f44;
    font-weight:600;
}

/* ================= CARD ================= */
.card{
    background:#fff;
    border-radius:22px;
    padding:35px;
    box-shadow:0 12px 30px rgba(0,0,0,.08);
    max-width:650px;
}

/* TITLE */
.card-title{
    font-size:18px;
    font-weight:600;
    color:#4f46e5;
    margin-bottom:25px;
}

/* FORM */
.form-group{
    margin-bottom:18px;
}

label{
    display:block;
    font-size:13px;
    font-weight:500;
    color:#555;
    margin-bottom:6px;
}

input, select{
    width:100%;
    padding:12px 14px;
    border-radius:12px;
    border:1px solid #e5e7eb;
    outline:none;
    font-size:13px;
    background:#f9fafb;
    transition:.2s;
}

input:focus, select:focus{
    border-color:#6f7cff;
    box-shadow:0 0 0 3px rgba(111,124,255,.15);
    background:#fff;
}

/* BUTTONS */
.btn-group{
    display:flex;
    gap:12px;
    margin-top:25px;
}

.btn{
    padding:12px 20px;
    border-radius:12px;
    font-size:13px;
    font-weight:600;
    text-decoration:none;
    border:none;
    cursor:pointer;
    transition:.25s;
}

.btn-save{
    background:linear-gradient(135deg,#6f7cff,#8b5cf6);
    color:#fff;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
}

.btn-save:hover{
    transform:translateY(-2px);
    box-shadow:0 15px 30px rgba(0,0,0,.2);
}

.btn-back{
    background:#f1f5f9;
    color:#475569;
}

.btn-back:hover{
    background:#e2e8f0;
}
</style>
</head>

<body>

<!-- ================= SIDEBAR ================= -->
<div class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="icon" title="Dashboard">🏠</a>
    <a href="{{ route('admin.pengaduan.index') }}" class="icon" title="Pengaduan">📋</a>
    <a href="{{ route('admin.user.index') }}" class="icon" title="User">👥</a>
</div>

<!-- ================= MAIN ================= -->
<div class="main">

<div class="header">
    <h2>Edit Data User</h2>
</div>

<div class="card">
    <div class="card-title">Form Edit User</div>

    <form method="POST" action="{{ route('admin.user.update', $user->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="name" value="{{ $user->name }}" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ $user->email }}" required>
        </div>

        <div class="form-group">
            <label>Password (opsional)</label>
            <input type="password" name="password" placeholder="Kosongkan jika tidak diubah">
        </div>

        <div class="form-group">
            <label>Role</label>
            <select name="role" required>
                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="siswa" {{ $user->role == 'siswa' ? 'selected' : '' }}>Siswa</option>
            </select>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-save">💾 Simpan Perubahan</button>
            <a href="{{ route('admin.user.index') }}" class="btn btn-back">↩ Kembali</a>
        </div>

    </form>
</div>

</div>

</body>
</html>
