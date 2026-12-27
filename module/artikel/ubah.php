<h2>Ubah Artikel</h2>
<?php
$db = new Database();
$id = (int)($_GET["id"] ?? 0);
$row = $db->find("artikel", $id);
if (!$row) {
    http_response_code(404);
    echo "<p>Artikel tidak ditemukan.</p>";
    return;
}
require __DIR__ . "/_form.php";
