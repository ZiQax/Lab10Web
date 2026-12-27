<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !hash_equals($_SESSION["token"], $_POST["token"] ?? "")) {
    http_response_code(403);
    echo "<h2>403 - Permintaan ditolak</h2>";
    return;
}
(new Database())->delete("artikel", (int)($_POST["id"] ?? 0));
header("Location: " . BASE . "artikel/index");
exit;
