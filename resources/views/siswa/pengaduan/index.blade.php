<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pengaduan Saya</title>

<style>
:root{
    --primary:#7b7cff;
    --secondary:#8b5cf6;
    --danger:#ef4444;
    --warning:#f59e0b;
    --success:#10b981;

    --bg:#eef0f7;
    --card:#ffffff;

    --text-dark:#1f2937;
    --text:#374151;
    --muted:#6b7280;

    --border:#e5e7eb;
    --table-head:#f3f4f6;
    --row-hover:rgba(123,124,255,0.06);
}

*{box-sizing:border-box;}

body{
    margin:0;
    font-family:'Segoe UI',system-ui,sans-serif;
    background:linear-gradient(135deg,#eef0f7,#e9ebf5);
    padding:30px;
    color:var(--text);
}

.container{
    max-width:1200px;
    margin:auto;
    background:var(--card);
    padding:28px 32px;
    border-radius:22px;
    box-shadow:0 20px 45px rgba(123,124,255,.15);
}

/* ================= HEADER ================= */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:10px;
}

h2{margin:0;font-size:22px;color:var(--text-dark);} 
small{color:var(--muted);font-size:13px;}

.header-right{
    display:flex;
    align-items:center;
    gap:12px;
}

.add{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    padding:10px 18px;
    border-radius:14px;
    text-decoration:none;
    font-size:13px;
    font-weight:600;
    box-shadow:0 10px 25px rgba(123,124,255,.35);
    transition:.25s;
}
.add:hover{
    transform:translateY(-2px);
    box-shadow:0 14px 30px rgba(123,124,255,.45);
}

/* ================= LOGOUT BUTTON ================= */
.logout-form{margin:0;}

.logout-btn{
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px 16px;
    border-radius:999px;
    background:rgba(239,68,68,.12);
    color:#dc2626;
    border:1px solid rgba(239,68,68,.4);
    font-size:13px;
    font-weight:600;
    cursor:pointer;
    transition:.25s;
    box-shadow:0 6px 18px rgba(239,68,68,.15);
}

.logout-btn svg{
    width:16px;
    height:16px;
}

.logout-btn:hover{
    background:rgba(239,68,68,.25);
    color:#fff;
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(239,68,68,.35);
}

/* ================= TABLE ================= */
table{width:100%;border-collapse:collapse;font-size:13px;}
th{
    background:var(--table-head);
    padding:14px 10px;
    text-align:center;
    color:#6b7280;
    border-bottom:1px solid var(--border);
    font-weight:700;
}
td{
    padding:14px 10px;
    border-bottom:1px solid var(--border);
    text-align:center;
    vertical-align:middle;
}
tr:hover{background:var(--row-hover);} 

.desc{
    max-width:260px;
    text-align:left;
    color:#4b5563;
    line-height:1.5;
}

img{
    width:64px;
    height:64px;
    object-fit:cover;
    border-radius:12px;
    box-shadow:0 6px 16px rgba(0,0,0,.15);
} 

/* ================= STATUS ================= */
.status-wrap{
    display:flex;
    justify-content:center;
    align-items:center;
}

.status-badge{
    min-width:110px;
    height:34px;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:0 18px;
    border-radius:999px;
    font-size:12px;
    font-weight:600;
    border:1px solid transparent;
    box-shadow:0 4px 10px rgba(0,0,0,.06);
}

.status-menunggu{background:#f3f4f6;color:#6b7280;border:1px solid #e5e7eb;}
.status-diproses{background:rgba(245,158,11,0.12);color:#b45309;border:1px solid rgba(245,158,11,0.45);} 
.status-selesai{background:rgba(16,185,129,0.12);color:#047857;border:1px solid rgba(16,185,129,0.45);} 

/* ================= AKSI ================= */
.aksi-wrap{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:12px;
}

.btn-aksi{
    min-width:90px;
    height:34px;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:0 16px;
    border-radius:999px;
    font-size:12px;
    font-weight:600;
    text-decoration:none;
    border:1px solid transparent;
    transition:.2s;
}

.btn-detail{
    background:rgba(123,124,255,0.12);
    color:var(--primary);
    border:1px solid rgba(123,124,255,0.45);
}
.btn-detail:hover{background:rgba(123,124,255,0.22);} 

.btn-delete{
    background:rgba(239,68,68,0.12);
    color:#dc2626;
    border:1px solid rgba(239,68,68,0.45);
}
.btn-delete:hover{background:rgba(239,68,68,0.22);} 

.empty{
    padding:30px;
    color:var(--muted);
    font-style:italic;
    text-align:center;
}
</style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <div>
            <h2>Pengaduan Saya</h2>
            <small>Login sebagai <b>{{ session('user_name') }}</b></small>
        </div>

        <div class="header-right">
            <a href="/siswa/pengaduan/create" class="add">+ Buat Pengaduan</a>

            <!-- LOGOUT BUTTON -->
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="logout-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Deskripsi</th>
                <th>Foto</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        @forelse($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->judul }}</td>
                <td>{{ $item->kategori }}</td>
                <td>{{ $item->lokasi }}</td>
                <td class="desc">{{ \Illuminate\Support\Str::limit($item->deskripsi, 80) }}</td>

                <td>
                    @if($item->foto)
                        <img src="{{ asset('uploads/'.$item->foto) }}">
                    @else
                        -
                    @endif
                </td>

                <td>
                    <div class="status-wrap">
                        <span class="status-badge 
                            @if($item->status=='menunggu') status-menunggu
                            @elseif($item->status=='diproses') status-diproses
                            @elseif($item->status=='selesai') status-selesai
                            @endif">
                            {{ ucfirst($item->status) }}
                        </span>
                    </div>
                </td>

                <td>
                    <div class="aksi-wrap">
                        <a href="/siswa/pengaduan/{{ $item->id }}" class="btn-aksi btn-detail">Detail</a>
                        <a href="/siswa/pengaduan/delete/{{ $item->id }}"
                           class="btn-aksi btn-delete"
                           onclick="return confirm('Yakin hapus pengaduan ini?')">Hapus</a>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="empty">Belum ada pengaduan</td>
            </tr>
        @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
