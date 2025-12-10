<?php
class Menu {
    private $conn;
    private $table_name = "menu";
    
    public $id;
    public $nama_menu;
    public $jenis;
    public $harga;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET id=:id, nama_menu=:nama_menu, jenis=:jenis, harga=:harga";
        $stmt = $this->conn->prepare($query);

        $this->nama_menu = htmlspecialchars(strip_tags($this->nama_menu));
        $this->deskripsi = htmlspecialchars(strip_tags($this->deskripsi));
        $this->harga = htmlspecialchars(strip_tags($this->harga));
        $this->kategori = htmlspecialchars(strip_tags($this->kategori));

        $stmt->bindParam(":nama_menu", $this->nama_menu);
        $stmt->bindParam(":deskripsi", $this->deskripsi);
        $stmt->bindParam(":harga", $this->harga);
        $stmt->bindParam(":kategori", $this->kategori);

        return $stmt->execute();
    }

    public function read() {
        $query = "SELECT id, nama_menu, harga, kategori, is_tersedia FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT id, nama_menu, deskripsi, harga, kategori, is_tersedia FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->nama_menu = $row['nama_menu'];
            $this->deskripsi = $row['deskripsi'];
            $this->harga = $row['harga'];
            $this->kategori = $row['kategori'];
            $this->is_tersedia = $row['is_tersedia'];
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET nama_menu = :nama_menu, deskripsi = :deskripsi, harga = :harga, kategori = :kategori, is_tersedia = :is_tersedia WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->nama_menu = htmlspecialchars(strip_tags($this->nama_menu));
        $this->deskripsi = htmlspecialchars(strip_tags($this->deskripsi));
        $this->harga = htmlspecialchars(strip_tags($this->harga));
        $this->kategori = htmlspecialchars(strip_tags($this->kategori));
        $this->is_tersedia = htmlspecialchars(strip_tags($this->is_tersedia));

        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':nama_menu', $this->nama_menu);
        $stmt->bindParam(':deskripsi', $this->deskripsi);
        $stmt->bindParam(':harga', $this->harga);
        $stmt->bindParam(':kategori', $this->kategori);
        $stmt->bindParam(':is_tersedia', $this->is_tersedia);

        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);

        return $stmt->execute();
    }
}
?>