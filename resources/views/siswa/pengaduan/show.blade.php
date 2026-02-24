<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Pengaduan</title>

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

/* WRAPPER */
.wrapper{
    width:100%;
    max-width:920px;
    animation:fade .6s ease;
}

@keyframes fade{
    from{opacity:0;transform:translateY(30px)}
    to{opacity:1;transform:translateY(0)}
}

/* GLASS CARD */
.glass-card{
    background:rgba(255,255,255,.93);
    backdrop-filter:blur(12px);
    border-radius:28px;
    padding:34px;
    box-shadow:0 30px 80px rgba(0,0,0,.25);
}

/* TOP */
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
    padding:8px 18px;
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

/* GRID */
.grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:16px 28px;
}

.row{
    font-size:14px;
    color:#374151;
}

.row b{
    display:block;
    color:#111827;
    font-weight:600;
    margin-bottom:4px;
}

/* FULL */
.full{
    grid-column:1 / -1;
}

/* STATUS */
.badge{
    display:inline-block;
    padding:7px 16px;
    border-radius:999px;
    font-size:12px;
    font-weight:600;
}

.menunggu{background:#fef3c7;color:#92400e;}
.diproses{background:#e0f2fe;color:#0369a1;}
.selesai{background:#dcfce7;color:#166534;}
.ditolak{background:#fee2e2;color:#991b1b;}

/* ADMIN RESPONSE */
.response{
    background:#eef6ff;
    border-left:5px solid #6f7cff;
    padding:18px 20px;
    border-radius:14px;
    font-size:14px;
    color:#1f2937;
}

/* PHOTO */
.photo{
    margin-top:12px;
}

.photo img{
    max-width:320px;
    border-radius:18px;
    box-shadow:0 12px 28px rgba(0,0,0,.25);
}

/* MOBILE */
@media(max-width:700px){
    .grid{
        grid-template-columns:1fr;
    }

    .glass-card{
        padding:26px;
    }
}
</style>
</head>

<body>

<div class="wrapper">
<div class="glass-card">

    <div class="top">
        <div class="title">Detail Pengaduan</div>
        <a href="/siswa/pengaduan" class="back">← Kembali</a>
    </div>

    <!-- DATA -->
    <div class="section">
        <div class="grid">

            <div class="row">
                <b>Judul</b>
                {{ $pengaduan->judul }}
            </div>

            <div class="row">
                <b>Kategori</b>
                {{ $pengaduan->kategori }}
            </div>

            <div class="row">
                <b>Lokasi</b>
                {{ $pengaduan->lokasi }}
            </div>

            <div class="row">
                <b>Status</b><br>
                <span class="badge {{ $pengaduan->status }}">
                    {{ ucfirst($pengaduan->status) }}
                </span>
            </div>

            <div class="row full">
                <b>Deskripsi</b>
                {{ $pengaduan->deskripsi }}
            </div>

        </div>
    </div>

    <!-- ADMIN RESPONSE -->
    @if($pengaduan->tanggapan_admin)
    <div class="section">
        <div class="response">
            <b>Tanggapan Admin</b><br><br>
            {{ $pengaduan->tanggapan_admin }}
        </div>
    </div>
    @endif

    <!-- PHOTO -->
    @if($pengaduan->foto)
    <div class="section">
        <div class="row">
            <b>Foto Bukti</b>
            <div class="photo">
                <img src="{{ asset('uploads/'.$pengaduan->foto) }}">
            </div>
        </div>
    </div>
    @endif

</div>
</div>

</body>
</html>
