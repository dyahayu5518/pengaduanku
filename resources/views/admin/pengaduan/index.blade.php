<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin - Data Pengaduan</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:'Poppins',sans-serif;}
body{background:#e9ecf5;display:flex;min-height:100vh;}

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

.sidebar-space{flex:1;}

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

.container{
    max-width:1400px;
    margin:auto;
}

.card{
    background:#fff;
    border-radius:22px;
    padding:26px 28px;
    box-shadow:0 15px 30px rgba(0,0,0,.08);
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.header h2{
    color:#2f2f44;
    font-size:22px;
    font-weight:600;
}

.table-wrap{
    background:#fff;
    border-radius:18px;
    overflow-x:auto;
}

table{width:100%;border-collapse:collapse;font-size:13px;}
th{background:#f4f6ff;padding:14px 10px;text-align:center;color:#2f2f44;font-weight:500;}
td{padding:14px 10px;border-bottom:1px solid #edf0f7;text-align:center;vertical-align:middle;color:#444;}
tr:hover{background:#f6f8ff;}

.desc{max-width:260px;text-align:left;font-size:12.5px;color:#555;line-height:1.6;}
.tanggal{font-size:12px;color:#555;font-weight:500;white-space:nowrap;}

img{width:64px;height:64px;object-fit:cover;border-radius:12px;box-shadow:0 4px 10px rgba(0,0,0,.15);}

.badge{display:inline-flex;align-items:center;justify-content:center;height:28px;min-width:90px;padding:0 14px;border-radius:999px;font-size:11.5px;font-weight:600;}
.menunggu{background:#f1f5f9;color:#475569;}
.diproses{background:#fef3c7;color:#92400e;}
.selesai{background:#dcfce7;color:#065f46;}
.ditolak{background:#fee2e2;color:#991b1b;}

.btn-detail{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    height:32px;
    padding:0 18px;
    border-radius:999px;
    font-size:12px;
    font-weight:600;
    text-decoration:none;
    color:#fff;
    background:linear-gradient(135deg,#6f7cff,#8b5cf6);
    box-shadow:0 8px 18px rgba(111,124,255,.35);
    transition:.25s;
}
.btn-detail:hover{transform:translateY(-1px);}

.empty{padding:35px;text-align:center;color:#6b7280;font-style:italic;}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="/admin/dashboard" class="side-item">🏠</a>
    <a href="/admin/pengaduan" class="side-item active">📋</a>
    <a href="/admin/user" class="side-item">👥</a>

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
    <div class="container">
        <div class="card">

            <div class="header">
                <h2>Data Pengaduan</h2>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Deskripsi</th>
                            <th>Tanggal</th> <!-- BARU -->
                            <th>Status</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aspirasis as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->user->name }}</td>
                            <td>{{ $item->judul }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td class="desc">{{ \Illuminate\Support\Str::limit($item->deskripsi, 80) }}</td>

                            <!-- TANGGAL -->
                            <td class="tanggal">
                                {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                            </td>

                            <td>
                                <span class="badge {{ $item->status }}">{{ ucfirst($item->status) }}</span>
                            </td>

                            <td>
                                @if($item->foto)
                                    <img src="{{ asset('uploads/'.$item->foto) }}">
                                @else
                                    <span style="color:#999">-</span>
                                @endif
                            </td>

                            <td>
                                <a href="/admin/pengaduan/{{ $item->id }}" class="btn-detail">Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="empty">Belum ada data pengaduan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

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
