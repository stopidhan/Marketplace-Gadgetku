<?php

$id_gadget = $_GET['id_gadget'];
$produk = ambilProduk($id_gadget);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $harga_gadget = $_POST["harga_gadget"];
    $jenis_gadget = $_POST["jenis_gadget"];
    $brand = $_POST["brand"];
    $deskripsi_gadget = $_POST["deskripsi_gadget"];
    $gambar = $_FILES["gambar"]["name"];
    $tanggal_input = $_POST["tanggal_input"];

    // Upload gambar jika ada perubahan
    if (!empty($gambar)) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["gambar"]["name"]);
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
    } else {
        $gambar = $produk['gambar'];
    }

    // Memanggil fungsi untuk mengupdate data ke database
    if (updateProduk($id_gadget, $harga_gadget, $jenis_gadget, $brand, $deskripsi_gadget, $gambar, $tanggal_input)) {
        echo "Produk berhasil diupdate.";
    } else {
        echo "Gagal mengupdate produk.";
    }
}

// Ambil jenis gadget dari database untuk dropdown
function ambilJenisGadget()
{
    global $conn;
    $sql = "SELECT * FROM jenis_gadget";
    $result = $conn->query($sql);
    $jenis_gadget = array();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $jenis_gadget[] = $row;
        }
    }
    return $jenis_gadget;
}

$jenis_gadget_list = ambilJenisGadget();
?>

<form action="index.php?target=editproduct&id_gadget=<?php echo $id_gadget; ?>" method="post" enctype="multipart/form-data">
    <table class="table table-dark mt-5" style="width: 70%; margin:auto;">
        <tr>
            <td class="fw-medium" style="width: 40%;">
                <label for="harga_gadget">Harga Gadget</label>
            </td>
            <td>
                <input type="number" class="form-control" id="harga_gadget" name="harga_gadget" placeholder="Harga Gadget Anda..." min="0" required value="<?php echo number_format($produk['harga_gadget'], 0, ',', ''); ?>">
            </td>
        </tr>

        <tr>
            <td class="fw-medium">
                <label for="jenis_gadget">Jenis Gadget</label>
            </td>
            <td>
                <select name="jenis_gadget" class="form-control" id="jenis_gadget" required>
                    <?php
                    foreach ($jenis_gadget_list as $jenis) {
                        echo "<option value='" . $jenis['id_jenis'] . "' " . ($produk['id_jenis'] == $jenis['id_jenis'] ? 'selected' : '') . ">" . $jenis['jenis_gadget'] . "</option>";
                    }
                    ?>
                </select>
            </td>
        </tr>

        <tr>
            <td class="fw-medium">
                <label for="brand">Brand Gadget</label>
            </td>
            <td>
                <input type="text" name="brand" id="brand" placeholder="Nama Brand Gadget Anda..." class="form-control" required value="<?php echo $produk['brand']; ?>">
            </td>
        </tr>

        <tr>
            <td class="fw-medium">
                <label for="deskripsi_gadget">Deskripsi Gadget</label>
            </td>
            <td>
                <textarea rows="4" cols="60" name="deskripsi_gadget" id="deskripsi_gadget" placeholder="Deskripsikan Gadget Anda..." class="form-control" required><?php echo $produk['deskripsi_gadget']; ?></textarea>
            </td>
        </tr>

        <tr>
            <td class="fw-medium">
                <label for="gambar">Masukkan Gambar Gadget</label>
            </td>
            <td>
                <input type="file" name="gambar" id="gambar" class="form-control-file">
            </td>
        </tr>

        <tr>
            <td class="fw-medium">
                <label for="tanggal_input">Tanggal Input</label>
            </td>
            <td>
                <input type="date" name="tanggal_input" id="tanggal_input" class="form-control" value="<?php echo $produk['tanggal_input']; ?>" required>
            </td>
        </tr>

        <tr>
            <td colspan="2" class="text-center">
                <button type="submit" class="btn btn-light">Update Produk</button>
                <a href="index.php?target=manageproduct" class="btn btn-secondary">Kembali</a>
            </td>
        </tr>
    </table>
</form>