<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin - Data User</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:'Poppins',sans-serif;}
body{background:#e9ecf5;display:flex;min-height:100vh}

/* SIDEBAR */
.sidebar{
    width:90px;
    background:linear-gradient(180deg,#6f7cff,#8b5cf6);
    border-radius:0 25px 25px 0;
    padding:20px 0;
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:20px;
    box-shadow:5px 0 25px rgba(0,0,0,.15);
}
.sidebar .icon{
    width:46px;height:46px;
    background:rgba(255,255,255,.15);
    border-radius:14px;
    display:flex;align-items:center;justify-content:center;
    color:#fff;font-size:18px;cursor:pointer;
    text-decoration:none;
    transition:.25s;
    opacity:.85;
}
.sidebar .icon:hover{
    background:rgba(255,255,255,.35);
    transform:translateY(-2px);
    opacity:1;
}
.sidebar .icon.active{
    background:#fff;
    color:#6f7cff;
    box-shadow:0 10px 25px rgba(0,0,0,.25);
    opacity:1;
}

/* SPACER */
.sidebar-space{
    flex:1;
}

/* ================= LOGOUT (SAMA STYLE SISWA) ================= */
.logout-form{
    margin-bottom:10px;
}

.logout-btn{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    width:60px;
    height:60px;
    border-radius:18px;
    background:rgba(239,68,68,.15);
    color:#dc2626;
    border:1px solid rgba(239,68,68,.45);
    cursor:pointer;
    transition:.25s;
    box-shadow:0 10px 25px rgba(239,68,68,.25);
}

.logout-btn svg{
    width:20px;
    height:20px;
}

.logout-btn:hover{
    background:rgba(239,68,68,.35);
    color:#fff;
    transform:translateY(-3px);
    box-shadow:0 16px 35px rgba(239,68,68,.45);
}

/* MAIN */
.main{flex:1;padding:30px}

.header{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px}
.header h2{color:#2f2f44;font-weight:600}

.add-btn{
    background:linear-gradient(135deg,#6f7cff,#8b5cf6);
    color:#fff;
    padding:10px 18px;
    border-radius:12px;
    text-decoration:none;
    font-size:13px;
    font-weight:600;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
    transition:.2s;
}
.add-btn:hover{transform:scale(1.05)}

/* PANEL */
.panel{
    background:#fff;
    border-radius:22px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.06)
}

/* TABLE */
.table{
    width:100%;border-collapse:collapse;font-size:13px
}
.table th{
    background:#f4f6ff;
    padding:14px;
    text-align:left;
    color:#4f46e5;
    font-weight:600;
}
.table td{
    padding:14px;
    border-bottom:1px solid #eee
}

/* BADGE */
.badge{
    padding:6px 14px;
    border-radius:999px;
    font-size:11px;
    font-weight:600;
}
.role-admin{background:#ede9fe;color:#5b21b6}
.role-siswa{background:#dcfce7;color:#065f46}

/* ACTION */
.action{
    display:flex;
    gap:8px
}
.btn{
    padding:7px 14px;
    border-radius:10px;
    font-size:11px;
    text-decoration:none;
    font-weight:600;
    transition:.2s;
    display:inline-flex;
    align-items:center;
    gap:4px;
    border:none;
    cursor:pointer;
}
.btn-edit{
    background:#e0e7ff;
    color:#3730a3;
}
.btn-edit:hover{background:#c7d2fe}

.btn-delete{
    background:#fee2e2;
    color:#991b1b;
}
.btn-delete:hover{background:#fecaca}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="/admin/dashboard" class="icon" title="Dashboard">🏠</a>
    <a href="/admin/pengaduan" class="icon" title="Pengaduan">📋</a>
    <a href="/admin/user" class="icon active" title="User">👥</a>

    <div class="sidebar-space"></div>

    <!-- LOGOUT -->
    <form action="{{ route('logout') }}" method="POST" class="logout-form">
        @csrf
        <button type="submit" class="logout-btn" title="Logout">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <polyline points="16 17 21 12 16 7"/>
                <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
        </button>
    </form>    
</div>

<!-- MAIN -->
<div class="main">

<div class="header">
    <h2>Data Siswa / User</h2>
    <a href="{{ route('admin.user.create') }}" class="add-btn">+ Tambah User</a>
</div>

<div class="panel">
    <table class="table">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>

        @foreach($users as $u)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>
                @if($u->role == 'admin')
                    <span class="badge role-admin">Admin</span>
                @else
                    <span class="badge role-siswa">Siswa</span>
                @endif
            </td>
            <td>
                <div class="action">
                    <a href="{{ route('admin.user.edit',$u->id) }}" class="btn btn-edit">✏ Edit</a>

                    <form action="{{ route('admin.user.destroy',$u->id) }}" method="POST" onsubmit="return confirm('Yakin hapus user ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete">🗑 Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach

    </table>
</div>

</div>

</body>
</html>
