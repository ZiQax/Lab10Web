<?php
class Database
{
    protected $conn;
    private $tables = ["users", "artikel"];

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli($config["host"], $config["username"], $config["password"], $config["db_name"]);
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    private function table($name)
    {
        if (!in_array($name, $this->tables, true)) throw new InvalidArgumentException("Tabel tidak diizinkan.");
        return $name;
    }

    private function run($sql, $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($params) $stmt->bind_param(str_repeat("s", count($params)), ...$params);
        $stmt->execute();
        return $stmt;
    }

    public function getAll($table)
    {
        return $this->run("SELECT * FROM " . $this->table($table) . " ORDER BY id DESC")
            ->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function find($table, $id)
    {
        return $this->run("SELECT * FROM " . $this->table($table) . " WHERE id = ?", [$id])
            ->get_result()->fetch_assoc();
    }

    // Nama kolom hanya boleh berasal dari kode program, bukan input pengguna.
    public function insert($table, array $data)
    {
        $cols = implode(", ", array_keys($data));
        $marks = implode(", ", array_fill(0, count($data), "?"));
        $this->run("INSERT INTO " . $this->table($table) . " ($cols) VALUES ($marks)", array_values($data));
        return true;
    }

    public function update($table, array $data, $id)
    {
        $set = implode(", ", array_map(fn($c) => "$c = ?", array_keys($data)));
        $params = array_values($data);
        $params[] = $id;
        $this->run("UPDATE " . $this->table($table) . " SET $set WHERE id = ?", $params);
        return true;
    }

    public function delete($table, $id)
    {
        return $this->run("DELETE FROM " . $this->table($table) . " WHERE id = ?", [$id])->affected_rows > 0;
    }
}
