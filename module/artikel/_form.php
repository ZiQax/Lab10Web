<?php
// Dipakai bersama oleh tambah.php dan ubah.php ($id null berarti tambah).
$data = ["judul" => $row["judul"] ?? "", "isi" => $row["isi"] ?? ""];
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = ["judul" => trim($_POST["judul"] ?? ""), "isi" => trim($_POST["isi"] ?? "")];
    if ($data["judul"] === "" || $data["isi"] === "") {
        $error = "Judul dan isi wajib diisi.";
    } else {
        $id === null ? $db->insert("artikel", $data) : $db->update("artikel", $data, $id);
        header("Location: " . BASE . "artikel/index");
        exit;
    }
}
echo '<p style="color:#b00">' . htmlspecialchars($error) . '</p>';
$form = new Form("", "Simpan");
$form->addField("judul", "Judul", "text", [], $data["judul"]);
$form->addField("isi", "Isi", "textarea", [], $data["isi"]);
$form->displayForm();
