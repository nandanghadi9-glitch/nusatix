<?php
require 'config.php';
kepala('Mau jalan ke mana?');
echo '<div class="grid">';
foreach ($db->query('SELECT * FROM destinasi') as $d): ?>
<article>
  <img src="images/<?= e($d['gambar']) ?>" alt="Poster <?= e($d['nama']) ?>">
  <div class="isi">
    <h2><?= e($d['nama']) ?></h2>
    <p><strong><?= rupiah($d['harga']) ?></strong> per tiket<br>Sisa kuota: <?= (int)$d['kuota'] ?></p>
    <?php if ($d['kuota'] > 0): ?>
      <a class="btn" href="pesan.php?id=<?= (int)$d['id'] ?>">Pesan tiket</a>
    <?php else: ?><span class="btn mati">Tiket habis</span><?php endif ?>
  </div>
</article>
<?php endforeach;
echo '</div>';
kaki();
