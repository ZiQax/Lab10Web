<?php
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';
$pesan = "";
$db = new Database();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    if (isset($_POST["hapus"])) {
        $pesan = $db->delete("users", (int)$_POST["hapus"]) ? "Data berhasil dihapus." : "Data gagal dihapus.";
    } elseif ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama wajib diisi dan email harus valid.";
    } else {
        try {
            $db->insert("users", ["nama" => $nama, "email" => $email]);
            $pesan = "Data berhasil disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Data gagal disimpan.";
        }
    }
}
$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
echo '<meta charset="UTF-8"><h2>Form Input User (OOP)</h2><p>' . htmlspecialchars($pesan) . '</p>';
$form->displayForm();
echo '<h3>Data User</h3><form method="post"><table border="1" cellpadding="6">';
foreach ($db->getAll("users") as $u) {
    echo '<tr><td>' . htmlspecialchars($u["nama"]) . '</td><td>' . htmlspecialchars($u["email"])
        . '</td><td><button name="hapus" value="' . (int)$u["id"] . '">Hapus</button></td></tr>';
}
echo '</table></form>';
