<?php $db = new Database(); ?>
<h2>Daftar Artikel</h2>
<a href="<?= BASE ?>artikel/tambah">+ Tambah Artikel</a>
<table>
<tr><th>Judul</th><th>Isi</th><th>Aksi</th></tr>
<?php foreach ($db->getAll("artikel") as $a): ?>
<tr>
    <td><?= htmlspecialchars($a["judul"]) ?></td>
    <td><?= htmlspecialchars($a["isi"]) ?></td>
    <td>
        <a href="<?= BASE ?>artikel/ubah?id=<?= (int)$a["id"] ?>">Ubah</a>
        <form method="post" action="<?= BASE ?>artikel/hapus" style="display:inline">
            <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
            <button name="id" value="<?= (int)$a["id"] ?>" onclick="return confirm('Hapus artikel ini?')">Hapus</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>
