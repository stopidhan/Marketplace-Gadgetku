<?php
ensure_logged_in();

// Proses penghapusan data
if (isset($_GET['delete_id'])) {
    $id_gadget = $_GET['delete_id'];
    if (hapusProduk($id_gadget)) {
        echo "Produk berhasil dihapus.";
    } else {
        echo "Gagal menghapus produk.";
    }
}

$data = ambilData();
?>

<table class="table table-dark mt-5" style="width: 85%; margin:auto;">
    <tr>
        <th>Harga Gadget</th>
        <th>Jenis Gadget</th>
        <th>Brand</th>
        <th>Deskripsi Gadget</th>
        <th>Gambar</th>
        <th>Tanggal Input</th>
        <th></th>
    </tr>
    <?php
    foreach ($data as $row) {
        echo "<tr>";
        echo "<td>Rp" . number_format($row["harga_gadget"], 0, ',', '.') . "</td>";
        echo "<td>" . $row["jenis_gadget"] . "</td>";
        echo "<td>" . $row["brand"] . "</td>";
        echo "<td>" . $row["deskripsi_gadget"] . "</td>";
        echo "<td><img src='uploads/" . $row["gambar"] . "' width='100' height='100'></td>";
        echo "<td>" . $row["tanggal_input"] . "</td>";
        echo "<td>
                <a href='index.php?target=editproduct&id_gadget=" . $row["id_gadget"] . "' class='btn btn-light'>Edit</a>
                <a href='index.php?target=manageproduct&delete_id=" . $row["id_gadget"] . "' class='btn btn-danger' onclick='return confirm(\"Apakah Anda yakin ingin menghapus produk ini?\")'>Delete</a>
              </td>";
        echo "</tr>";
    }
    ?>
</table>