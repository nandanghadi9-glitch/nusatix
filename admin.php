<?php
require 'config.php';
$info = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_token();
    if (isset($_POST['password'])) {
        if (hash_equals(ADMIN_PASSWORD, $_POST['password'])) { session_regenerate_id(true); $_SESSION['admin'] = true; }
        else $info = 'Kata sandi salah.';
    } elseif (isset($_POST['keluar'])) {
        unset($_SESSION['admin']);
    } elseif (!empty($_SESSION['admin'])) {
        $id = (int)$_POST['id'];
        $status = $_POST['status'] ?? '';
        if (in_array($status, ['Lunas','Ditolak'], true)) {
            $db->begin_transaction();
            // FOR UPDATE mencegah verifikasi ganda
            $q = $db->prepare('SELECT * FROM pesanan WHERE id=? FOR UPDATE');
            $q->bind_param('i', $id); $q->execute();
            $p = $q->get_result()->fetch_assoc();
            $boleh = $p && $p['status'] === 'Menunggu Verifikasi';
            if ($boleh && $status === 'Lunas') {
                $u = $db->prepare('UPDATE destinasi SET kuota = kuota - ? WHERE id=? AND kuota >= ?');
                $u->bind_param('iii', $p['jumlah'], $p['destinasi_id'], $p['jumlah']); $u->execute();
                if ($u->affected_rows !== 1) { $boleh = false; $info = 'Kuota tidak mencukupi.'; }
            }
            if ($boleh) {
                $u = $db->prepare('UPDATE pesanan SET status=? WHERE id=?');
                $u->bind_param('si', $status, $id); $u->execute();
                $db->commit();
                $info = "Pesanan #$id diubah menjadi $status.";
            } else {
                $db->rollback();
                $info = $info ?: 'Pesanan sudah diproses.';
            }
        }
    }
}
kepala('Verifikasi pesanan');
if ($info) echo '<p class="pesan">' . e($info) . '</p>';
if (empty($_SESSION['admin'])): ?>
<form method="post"><?= token_field() ?>
  <label>Kata sandi admin <input type="password" name="password" required></label>
  <button class="btn">Masuk</button>
</form>
<?php else:
$data = $db->query('SELECT p.*, d.nama AS wisata FROM pesanan p JOIN destinasi d ON d.id=p.destinasi_id ORDER BY p.id DESC'); ?>
<form method="post" class="keluar"><?= token_field() ?><button name="keluar">Keluar</button></form>
<?php if (!$data->num_rows): ?><p>Belum ada pesanan.</p><?php else: ?>
<div class="scroll"><table>
<tr><th>No</th><th>Pemesan</th><th>Tiket</th><th>Total</th><th>Bukti</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($data as $p): ?>
<tr>
  <td><?= $p['id'] ?></td>
  <td><?= e($p['nama']) ?><br><small><?= e($p['email']) ?><br><?= e($p['telepon']) ?></small></td>
  <td><?= e($p['wisata']) ?> × <?= $p['jumlah'] ?></td>
  <td><?= rupiah($p['total']) ?></td>
  <td><a href="uploads/<?= e($p['bukti']) ?>" target="_blank"><img class="thumb" src="uploads/<?= e($p['bukti']) ?>" alt="Bukti bayar"></a></td>
  <td><?= e($p['status']) ?></td>
  <td><?php if ($p['status'] === 'Menunggu Verifikasi'): ?>
    <form method="post" class="aksi"><?= token_field() ?><input type="hidden" name="id" value="<?= $p['id'] ?>">
      <button class="btn" name="status" value="Lunas">Lunas</button>
      <button class="btn tolak" name="status" value="Ditolak">Tolak</button>
    </form><?php endif ?></td>
</tr>
<?php endforeach ?>
</table></div>
<?php endif; endif;
kaki();
