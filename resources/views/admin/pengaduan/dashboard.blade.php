<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin Pengaduan</title>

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
    box-shadow:5px 0 25px rgba(0,0,0,.15);
}

.side-item{
    width:48px;
    height:48px;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    font-size:20px;
    color:#fff;
    background:rgba(255,255,255,.15);
    transition:.25s;
    opacity:.85;
}

.side-item:hover{
    background:rgba(255,255,255,.3);
    transform:translateY(-2px);
    opacity:1;
}

.side-item.active{
    background:#ffffff;
    color:#6f7cff;
    box-shadow:0 10px 25px rgba(0,0,0,.25);
    opacity:1;
}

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

/* ================= FILTER ================= */
.filter-form{
    margin-bottom:25px;
}

.filter-box{
    display:flex;
    gap:15px;
    align-items:end;
    background:#fff;
    padding:15px 20px;
    border-radius:16px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
}

.filter-item{
    display:flex;
    flex-direction:column;
    font-size:13px;
}

.filter-item label{
    margin-bottom:5px;
    font-weight:600;
    color:#444;
}

.filter-item input{
    padding:9px 12px;
    border-radius:8px;
    border:1px solid #ddd;
    outline:none;
}

.btn-filter{
    background:#6f7cff;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:10px;
    cursor:pointer;
    font-weight:600;
}

.btn-filter:hover{
    background:#5a67f5;
}

.btn-reset{
    margin-left:8px;
    text-decoration:none;
    background:#e5e7eb;
    color:#111;
    padding:10px 20px;
    border-radius:10px;
    font-weight:600;
}

/* ================= CARDS ================= */
.cards{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    margin-bottom:25px;
}

.card{
    background:linear-gradient(135deg,#6f7cff,#8b5cf6);
    color:#fff;
    padding:24px;
    border-radius:22px;
    box-shadow:0 15px 35px rgba(0,0,0,.2);
}

.card h3{
    font-size:13px;
    font-weight:400;
    opacity:.9;
}

.card h1{
    margin-top:10px;
    font-size:30px;
    font-weight:600;
}

/* ================= GRID ================= */
.grid{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:20px;
}

.panel{
    background:#fff;
    border-radius:22px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.panel h3{
    margin-bottom:18px;
    color:#2f2f44;
    font-size:16px;
}

/* STATS */
.stats{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:15px;
}

.stat{
    background:#f4f6ff;
    padding:18px;
    border-radius:18px;
}

.stat h4{
    font-size:12px;
    color:#555;
    font-weight:500;
}

.stat p{
    font-size:24px;
    font-weight:600;
    color:#6f7cff;
    margin-top:6px;
}

/* ================= TABLE ================= */
.table{
    width:100%;
    border-collapse:collapse;
    font-size:13px;
}

.table th{
    background:#f4f6ff;
    padding:12px;
    text-align:left;
    color:#444;
    font-weight:600;
}

.table td{
    padding:12px;
    border-bottom:1px solid #eee;
}

.badge{
    padding:6px 14px;
    border-radius:999px;
    font-size:11px;
    font-weight:600;
    display:inline-block;
}

.menunggu{background:#f1f5f9;color:#475569;}
.diproses{background:#fef3c7;color:#92400e;}
.selesai{background:#dcfce7;color:#065f46;}
.ditolak{background:#fee2e2;color:#991b1b;}
</style>
</head>

<body>

<!-- ========== SIDEBAR ========== -->
<div class="sidebar">
    <a href="/admin/dashboard" class="side-item" title="Dashboard">🏠</a>
    <a href="/admin/pengaduan" class="side-item" title="Pengaduan">📋</a>
    <a href="/admin/user" class="side-item" title="User">👥</a>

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

<!-- ========== MAIN ========== -->
<div class="main">

<div class="header">
    <h2>Dashboard Admin</h2>
</div>

<!-- FILTER -->
<form method="GET" action="{{ route('admin.dashboard') }}" class="filter-form">
    <div class="filter-box">
        <div class="filter-item">
            <label>Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}">
        </div>

        <div class="filter-item">
            <label>Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}">
        </div>

        <div class="filter-item">
            <button type="submit" class="btn-filter">Filter</button>
            <a href="{{ route('admin.dashboard') }}" class="btn-reset">Reset</a>
        </div>
    </div>
</form>

<!-- CARDS -->
<div class="cards">
    <div class="card"><h3>Total Pengaduan</h3><h1>{{ $totalPengaduan }}</h1></div>
    <div class="card"><h3>Total User/Siswa</h3><h1>{{ $totalUser }}</h1></div>
    <div class="card"><h3>Pengaduan Aktif</h3><h1>{{ $pengaduanAktif }}</h1></div>
</div>

<div class="grid">

<!-- LEFT -->
<div class="panel">
    <h3>Statistik Pengaduan</h3>
    <div class="stats">
        <div class="stat"><h4>Menunggu</h4><p>{{ $menunggu }}</p></div>
        <div class="stat"><h4>Diproses</h4><p>{{ $diproses }}</p></div>
        <div class="stat"><h4>Selesai</h4><p>{{ $selesai }}</p></div>
        <div class="stat"><h4>Ditolak</h4><p>{{ $ditolak }}</p></div>
    </div>
</div>

<!-- RIGHT -->
<div class="panel">
    <h3>Pengaduan Terbaru</h3>
    <table class="table">
        <tr>
            <th>Judul</th>
            <th>Status</th>
        </tr>

        @forelse($terbaru as $p)
        <tr>
            <td>{{ $p->judul }}</td>
            <td>
                <span class="badge 
                    {{ $p->status=='menunggu'?'menunggu':'' }}
                    {{ $p->status=='diproses'?'diproses':'' }}
                    {{ $p->status=='selesai'?'selesai':'' }}
                    {{ $p->status=='ditolak'?'ditolak':'' }}">
                    {{ ucfirst($p->status) }}
                </span>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="2">Tidak ada data</td>
        </tr>
        @endforelse
    </table>
</div>

</div>
</div>

<script>
const links = document.querySelectorAll('.side-item');
const currentPath = window.location.pathname;

links.forEach(link=>{
    if(link.getAttribute('href') === currentPath){
        link.classList.add('active');
    }
});
</script>

</body>
</html>
