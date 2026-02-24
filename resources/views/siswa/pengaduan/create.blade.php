<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Form Pengaduan</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
    box-sizing:border-box;
    margin:0;
    padding:0;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    background:linear-gradient(135deg,#eef0ff,#e9ecff,#eef2ff);
    display:flex;
    align-items:center;
    justify-content:center;
}

/* CONTAINER */
.wrapper{
    width:100%;
    max-width:440px;
    padding:20px;
}

/* CARD */
.card{
    background:#fff;
    border-radius:22px;
    padding:34px 32px;
    box-shadow:0 25px 60px rgba(0,0,0,.08);
    text-align:center;
}

/* HEADER */
.logo{
    width:60px;
    height:60px;
    margin:auto;
    border-radius:16px;
    background:linear-gradient(135deg,#6f7cff,#8b5cf6);
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:28px;
    box-shadow:0 12px 28px rgba(111,124,255,.45);
    margin-bottom:14px;
}

h2{
    color:#2f2f44;
    font-size:22px;
    font-weight:600;
    margin-bottom:6px;
}

.sub{
    font-size:13px;
    color:#6b7280;
    margin-bottom:26px;
}

/* FORM */
.form-group{
    text-align:left;
    margin-bottom:16px;
}

label{
    font-size:12px;
    color:#555;
    margin-bottom:6px;
    display:block;
    font-weight:500;
}

input, textarea{
    width:100%;
    padding:12px 14px;
    border-radius:12px;
    border:1px solid #e5e7eb;
    outline:none;
    font-size:13px;
    transition:.25s;
    background:#fafbff;
}

input:focus, textarea:focus{
    border-color:#8b5cf6;
    box-shadow:0 0 0 3px rgba(139,92,246,.15);
    background:#fff;
}

/* FILE */
.file-input{
    background:#fafbff;
    cursor:pointer;
}

/* BUTTON */
.btn-submit{
    margin-top:18px;
    width:100%;
    border:none;
    padding:13px;
    border-radius:14px;
    font-size:14px;
    font-weight:600;
    color:#fff;
    background:linear-gradient(135deg,#6f7cff,#8b5cf6);
    box-shadow:0 12px 28px rgba(111,124,255,.45);
    cursor:pointer;
    transition:.25s;
}

.btn-submit:hover{
    transform:translateY(-2px);
    box-shadow:0 18px 40px rgba(111,124,255,.55);
}

/* BACK LINK */
.back{
    margin-top:18px;
    font-size:12px;
}

.back a{
    color:#6f7cff;
    text-decoration:none;
    font-weight:500;
}

.back a:hover{
    text-decoration:underline;
}
</style>
</head>

<body>

<div class="wrapper">
    <div class="card">

        <!-- HEADER -->
        <div class="logo">📝</div>
        <h2>Form Pengaduan</h2>
        <div class="sub">Sampaikan laporan dengan jelas dan lengkap</div>

        <!-- FORM -->
        <form action="{{ route('siswa.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Judul Pengaduan</label>
                <input type="text" name="judul" placeholder="Contoh: Lampu kelas mati" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="kategori" placeholder="Contoh: Fasilitas, Kebersihan" required>
            </div>

            <div class="form-group">
                <label>Lokasi</label>
                <input type="text" name="lokasi" placeholder="Contoh: Ruang kelas X-A" required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="4" placeholder="Jelaskan masalah secara detail dan jelas" required></textarea>
            </div>

            <div class="form-group">
                <label>Foto (Opsional)</label>
                <input type="file" name="foto" class="file-input">
            </div>

            <button type="submit" class="btn-submit">
                Kirim Pengaduan
            </button>
        </form>

        <div class="back">
            <a href="/siswa/pengaduan">← Kembali ke daftar pengaduan</a>
        </div>

    </div>
</div>

</body>
</html>
