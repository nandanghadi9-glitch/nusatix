<?php
require 'config.php';
$error = '';
$sukses = 0;
$daftar = $db->query('SELECT * FROM destinasi WHERE kuota > 0')->fetch_all(MYSQLI_ASSOC);
$pilih = (int)($_POST['destinasi_id'] ?? $_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Jika ukuran melebihi post_max_size, $_POST kosong
    if (!$_POST) {
        $error = 'Ukuran file terlalu besar. Maksimal 2 MB.';
    } else {
        cek_token();
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telepon = trim($_POST['telepon'] ?? '');
        $jumlah = (int)($_POST['jumlah'] ?? 0);
        $file = $_FILES['bukti'] ?? null;
        $kode = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        $tujuan = null;
        foreach ($daftar as $d) if ($d['id'] == $pilih) $tujuan = $d;

        if (!$tujuan || $nama === '' || $telepon === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Lengkapi data diri dan pilihan tiket dengan benar.';
        } elseif ($jumlah < 1 || $jumlah > $tujuan['kuota']) {
            $error = 'Jumlah tiket harus antara 1 dan sisa kuota.';
        } elseif ($kode === UPLOAD_ERR_INI_SIZE || $kode === UPLOAD_ERR_FORM_SIZE) {
            $error = 'Ukuran file maksimal 2 MB.';
        } elseif ($kode !== UPLOAD_ERR_OK) {
            $error = 'Unggah bukti transfer terlebih dahulu.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $error = 'Ukuran file maksimal 2 MB.';
        } else {
            // Cek ekstensi DAN isi file
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            if (!in_array($ext, ['jpg','jpeg','png']) || !in_array($mime, ['image/jpeg','image/png'])) {
                $error = 'Hanya file JPG, JPEG, atau PNG yang diterima.';
            } else {
                $baru = uniqid(time() . '_', true) . ($mime === 'image/png' ? '.png' : '.jpg');
                if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $baru)) {
                    $error = 'File gagal disimpan. Periksa izin folder uploads.';
                } else {
                    $total = $tujuan['harga'] * $jumlah;
                    $q = $db->prepare('INSERT INTO pesanan (destinasi_id,nama,email,telepon,jumlah,total,bukti) VALUES (?,?,?,?,?,?,?)');
                    $q->bind_param('isssiis', $pilih, $nama, $email, $telepon, $jumlah, $total, $baru);
                    $q->execute();
                    $sukses = $db->insert_id;
                }
            }
        }
    }
}
kepala('Pesan tiket');
if ($sukses): ?>
<p class="pesan ok">Pesanan #<?= $sukses ?> terkirim. Total <?= rupiah($total) ?>. Status: Menunggu Verifikasi.</p>
<a class="btn" href="index.php">Kembali ke katalog</a>
<?php else: ?>
<?php if ($error): ?><p class="pesan salah"><?= e($error) ?></p><?php endif ?>
<form method="post" enctype="multipart/form-data">
  <?= token_field() ?>
  <label>Jenis tiket
    <select name="destinasi_id" required>
    <?php foreach ($daftar as $d): ?>
      <option value="<?= $d['id'] ?>" <?= $d['id'] == $pilih ? 'selected' : '' ?>><?= e($d['nama']) ?> (<?= rupiah($d['harga']) ?>, sisa <?= $d['kuota'] ?>)</option>
    <?php endforeach ?>
    </select></label>
  <label>Nama lengkap <input name="nama" maxlength="100" required value="<?= e($_POST['nama'] ?? '') ?>"></label>
  <label>Email <input type="email" name="email" maxlength="100" required value="<?= e($_POST['email'] ?? '') ?>"></label>
  <label>Nomor telepon <input type="tel" name="telepon" maxlength="20" required value="<?= e($_POST['telepon'] ?? '') ?>"></label>
  <label>Jumlah tiket <input type="number" name="jumlah" min="1" required value="<?= e($_POST['jumlah'] ?? 1) ?>"></label>
  <label>Bukti transfer (JPG/PNG, maks. 2 MB) <input type="file" name="bukti" accept=".jpg,.jpeg,.png" required></label>
  <button class="btn">Kirim pesanan</button>
</form>
<?php endif;
kaki();
