<?php
// Form tambah rekaman portofolio (khusus admin / future updates)
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = "db-server";
    $user = "portouser";      // ganti sesuai user mariaDB
    $pass = getenv("DB_PASS") ?: ""; // set DB_PASS in environment
    $db   = "portofolio";

    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    $judul         = $_POST['judul'];
    $kategori      = $_POST['kategori'];
    $bidang        = $_POST['bidang'];
    $penyelenggara = $_POST['penyelenggara'];
    $tanggal_log   = $_POST['tanggal_log'];
    $status        = $_POST['status'];
    $deskripsi     = $_POST['deskripsi'];
    $foto          = $_POST['foto'];

    $sql = "INSERT INTO portofolio_item (judul, kategori, bidang, penyelenggara, tanggal_log, status, deskripsi, foto)
            VALUES ('$judul', '$kategori', '$bidang', '$penyelenggara', '$tanggal_log', '$status', '$deskripsi', '$foto')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Rekaman berhasil ditambahkan!'); window.location.href='index.php';</script>";
        exit;
    } else {
        $error = "Error: " . $conn->error;
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Rekaman // NERV Console</title>
  <link rel="stylesheet" href="fonts.css">
  <script src="tailwind.js"></script>
  <style>
    body { background:#000; }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 font-mono">
  <div class="w-full max-w-2xl border-2 border-green-600 bg-black/90 shadow-[0_0_20px_rgba(57,255,20,0.2)] p-6 md:p-8 relative">
    <div class="absolute -top-1 -left-1 w-2 h-2 bg-green-500"></div>
    <div class="absolute -bottom-1 -right-1 w-2 h-2 bg-green-500"></div>

    <div class="flex items-center justify-between mb-6 border-b border-purple-600/30 pb-3">
      <h1 class="text-xl md:text-2xl font-black text-green-500 tracking-widest uppercase">[+] TAMBAH REKAMAN</h1>
      <a href="index.php" class="text-purple-400 text-xs hover:text-purple-300 tracking-widest">← KEMBALI KE BASE</a>
    </div>

    <?php if ($error): ?>
      <div class="border border-red-700 bg-red-950/30 text-red-400 p-3 mb-4 text-sm"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="space-y-4 text-sm">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-[10px] text-purple-400 uppercase tracking-widest mb-1">Judul Operasi</label>
          <input name="judul" required class="w-full bg-purple-950/30 border border-purple-600/50 text-green-400 px-3 py-2 focus:outline-none focus:border-green-500">
        </div>
        <div>
          <label class="block text-[10px] text-purple-400 uppercase tracking-widest mb-1">Kategori</label>
          <select name="kategori" class="w-full bg-purple-950/30 border border-purple-600/50 text-green-400 px-3 py-2 focus:outline-none focus:border-green-500">
            <option value="ACHIEVEMENT">ACHIEVEMENT</option>
            <option value="PROJECT">PROJECT</option>
            <option value="EVENT">EVENT</option>
            <option value="COMPETITION">COMPETITION</option>
          </select>
        </div>
        <div>
          <label class="block text-[10px] text-purple-400 uppercase tracking-widest mb-1">Bidang Operasi</label>
          <input name="bidang" required class="w-full bg-purple-950/30 border border-purple-600/50 text-green-400 px-3 py-2 focus:outline-none focus:border-green-500">
        </div>
        <div>
          <label class="block text-[10px] text-purple-400 uppercase tracking-widest mb-1">Penyelenggara</label>
          <input name="penyelenggara" required class="w-full bg-purple-950/30 border border-purple-600/50 text-green-400 px-3 py-2 focus:outline-none focus:border-green-500">
        </div>
        <div>
          <label class="block text-[10px] text-purple-400 uppercase tracking-widest mb-1">Tanggal Log</label>
          <input name="tanggal_log" placeholder="cth: 1 Jan 2026" required class="w-full bg-purple-950/30 border border-purple-600/50 text-green-400 px-3 py-2 focus:outline-none focus:border-green-500">
        </div>
        <div>
          <label class="block text-[10px] text-purple-400 uppercase tracking-widest mb-1">Status Misi</label>
          <select name="status" class="w-full bg-purple-950/30 border border-purple-600/50 text-green-400 px-3 py-2 focus:outline-none focus:border-green-500">
            <option value="SUCCESS">SELESAI // SUCCESS</option>
            <option value="STANDBY">MENUNGGU // STANDBY</option>
          </select>
        </div>
      </div>

      <div>
        <label class="block text-[10px] text-purple-400 uppercase tracking-widest mb-1">Nama File Foto (taruh di folder ini, opsional)</label>
        <input name="foto" placeholder="contoh.jpg (kosongkan jika tidak ada)" class="w-full bg-purple-950/30 border border-purple-600/50 text-green-400 px-3 py-2 focus:outline-none focus:border-green-500">
      </div>

      <div>
        <label class="block text-[10px] text-purple-400 uppercase tracking-widest mb-1">Log Deskripsi</label>
        <textarea name="deskripsi" rows="4" required class="w-full bg-purple-950/30 border border-purple-600/50 text-green-400 px-3 py-2 focus:outline-none focus:border-green-500 resize-none"></textarea>
      </div>

      <button type="submit" class="eva-tab w-full bg-green-600 hover:bg-green-500 text-black py-2 font-bold uppercase tracking-[0.2em] text-sm transition-colors shadow-[0_0_15px_rgba(57,255,20,0.4)]">[ SIMPAN REKAMAN ]</button>
    </form>
  </div>
</body>
</html>
