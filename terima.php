<?php
// Menampilkan kembali data POST dengan escaping. Password sengaja tidak ditampilkan.
echo '<meta charset="UTF-8"><h2>Data Diterima</h2><table border="1" cellpadding="6">';
foreach ($_POST as $k => $v) {
    if ($k === "pass") continue;
    $v = is_array($v) ? implode(", ", $v) : $v;
    echo "<tr><td>" . htmlspecialchars($k) . "</td><td>" . htmlspecialchars($v) . "</td></tr>";
}
echo "</table>";
