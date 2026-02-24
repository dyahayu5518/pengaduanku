<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin - Detail Pengaduan</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    margin:0;
    min-height:100vh;
    background:linear-gradient(135deg,#6f7cff,#8b5cf6,#7c83fd);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:30px;
}

/* GLASS WRAPPER */
.wrapper{
    width:100%;
    max-width:980px;
    animation:fade .6s ease;
}

@keyframes fade{
    from{opacity:0;transform:translateY(30px)}
    to{opacity:1;transform:translateY(0)}
}

/* GLASS CARD */
.glass-card{
    background:rgba(255,255,255,.92);
    backdrop-filter:blur(10px);
    border-radius:26px;
    padding:32px;
    box-shadow:0 30px 80px rgba(0,0,0,.25);
}

/* TOP BAR */
.top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:28px;
}

.title{
    font-size:22px;
    font-weight:600;
    color:#1f2937;
}

.back{
    text-decoration:none;
    font-size:13px;
    font-weight:600;
    color:#6f7cff;
    background:#eef2ff;
    padding:8px 16px;
    border-radius:999px;
    transition:.25s;
}

.back:hover{
    background:#e0e7ff;
    transform:translateY(-1px);
}

/* SECTION */
.section{
    background:#f8faff;
    border-radius:20px;
    padding:22px 24px;
    margin-bottom:22px;
}

/* DATA GRID */
.grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:14px 30px;
}

.row{
    font-size:14px;
    color:#374151;
}

.row b{
    color:#111827;
    font-weight:600;
}

/* FULL ROW */
.full{
    grid-column:1 / -1;
}

/* STATUS BADGE */
.badge{
    display:inline-block;
    padding:6px 14px;
    border-radius:999px;
    font-size:11.5px;
    font-weight:600;
}

.menunggu{background:#e5e7eb;color:#374151;}
.diproses{background:#fef3c7;color:#92400e;}
.selesai{background:#dcfce7;color:#065f46;}
.ditolak{background:#fee2e2;color:#991b1b;}

/* IMAGE */
.image-box{
    margin-top:14px;
}

.image-box img{
    max-width:300px;
    border-radius:16px;
    box-shadow:0 12px 30px rgba(0,0,0,.25);
}

/* FORM */
.form-title{
    font-size:18px;
    font-weight:600;
    margin-bottom:16px;
    color:#1f2937;
}

.form-group{
    margin-bottom:16px;
}

label{
    display:block;
    font-size:13px;
    font-weight:600;
    margin-bottom:6px;
    color:#374151;
}

select,textarea{
    width:100%;
    padding:12px 14px;
    border-radius:14px;
    border:1px solid #d1d5db;
    font-size:14px;
    outline:none;
    transition:.25s;
}

select:focus,textarea:focus{
    border-color:#6f7cff;
    box-shadow:0 0 0 4px rgba(111,124,255,.25);
}

/* BUTTONS */
.actions{
    display:flex;
    gap:14px;
    margin-top:18px;
}

.btn{
    padding:12px 22px;
    border:none;
    border-radius:14px;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
    transition:.25s;
}

.btn-primary{
    background:linear-gradient(135deg,#6f7cff,#8b5cf6);
    color:white;
    box-shadow:0 12px 25px rgba(111,124,255,.4);
}

.btn-primary:hover{
    transform:translateY(-2px);
    box-shadow:0 18px 35px rgba(111,124,255,.55);
}

.btn-secondary{
    background:#f1f5f9;
    color:#374151;
}

.btn-secondary:hover{
    background:#e2e8f0;
}

/* SUCCESS */
.success{
    background:#dcfce7;
    color:#065f46;
    padding:12px 16px;
    border-radius:14px;
    font-size:14px;
    margin-bottom:18px;
    box-shadow:0 6px 18px rgba(6,95,70,.2);
}
</style>
</head>

<body>

<div class="wrapper">
<div class="glass-card">

    <div class="top">
        <div class="title">Detail Pengaduan</div>
        <a href="/admin/pengaduan" class="back">← Kembali</a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <!-- DATA PENGADUAN -->
    <div class="section">
        <div class="grid">
            <div class="row"><b>Nama Siswa</b><br>{{ $aspirasi->user->name }}</div>
            <div class="row"><b>Judul</b><br>{{ $aspirasi->judul }}</div>

            <div class="row"><b>Kategori</b><br>{{ $aspirasi->kategori }}</div>
            <div class="row"><b>Lokasi</b><br>{{ $aspirasi->lokasi }}</div>

            <div class="row full">
                <b>Status</b><br>
                <span class="badge {{ $aspirasi->status }}">
                    {{ ucfirst($aspirasi->status) }}
                </span>
            </div>

            <div class="row full">
                <b>Deskripsi</b><br>
                {{ $aspirasi->deskripsi }}
            </div>

            @if($aspirasi->foto)
            <div class="row full">
                <b>Foto</b>
                <div class="image-box">
                    <img src="{{ asset('uploads/'.$aspirasi->foto) }}">
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- FORM ADMIN -->
    <div class="section">
        <div class="form-title">Tanggapan Admin</div>

        <form method="POST" action="{{ route('admin.pengaduan.update', $aspirasi->id) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="menunggu" {{ $aspirasi->status=='menunggu'?'selected':'' }}>Menunggu</option>
                    <option value="diproses" {{ $aspirasi->status=='diproses'?'selected':'' }}>Diproses</option>
                    <option value="selesai" {{ $aspirasi->status=='selesai'?'selected':'' }}>Selesai</option>
                    <option value="ditolak" {{ $aspirasi->status=='ditolak'?'selected':'' }}>Ditolak</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggapan Admin</label>
                <textarea name="tanggapan_admin" rows="4">{{ $aspirasi->tanggapan_admin }}</textarea>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="/admin/pengaduan" class="btn btn-secondary">Batal</a>
            </div>

        </form>
    </div>

</div>
</div>

</body>
</html>
