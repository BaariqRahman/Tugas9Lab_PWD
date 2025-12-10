<?php
require_once 'Database.php';
require_once 'Menu.php';

$database = new Database();
$db = $database->getConnection();
$menu = new Menu($db); 
$stmt = $menu->read(); 
?>

<html lang="en">
<head>
    <title>Manajemen Menu Restoran</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>
    <h1>Daftar Menu Restoran</h1>

    <a href="add.php" class="btn btn-tambah">Tambah Menu Baru</a> 
    
    <table border="1">
        <thead>
            <th>id</th><th>nama_menu</th><th>jenis</th><th>harga`</th>
        </thead>
        <tbody>
            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-ubah">Ubah</a>
                    <a href="#" onclick="validasiHapus(<?php echo $row['id']; ?>, '<?php echo $row['nama_menu']; ?>')" class="btn btn-hapus">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <script>
    function validasiHapus(id, nama) {
        if (confirm("Yakin hapus menu: " + nama + "?")) {
            window.location.href = 'process.php?action=delete&id=' + id;
        }
    }
    </script>
</body>
</html>