<?php
ensure_logged_in();

// Ambil data jenis gadget dari database
$jenisGadgetQuery = "SELECT id_jenis, jenis_gadget FROM jenis_gadget";
$jenisGadgetResult = mysqli_query($conn, $jenisGadgetQuery);
$jenisGadgetOptions = "";
while ($row = mysqli_fetch_assoc($jenisGadgetResult)) {
    $jenisGadgetOptions .= "<option value='{$row['id_jenis']}'>{$row['jenis_gadget']}</option>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $harga_gadget = $_POST["harga_gadget"];
    $id_jenis = $_POST["jenis_gadget"];
    $brand = $_POST["brand"];
    $deskripsi_gadget = $_POST["deskripsi_gadget"];
    $gambar = $_FILES["gambar"]["name"];
    $tanggal_input = $_POST["tanggal_input"];

    // Upload gambar
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["gambar"]["name"]);
    move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);

    // Memanggil fungsi untuk menyimpan data ke database
    if (tambahProduk($harga_gadget, $id_jenis, $brand, $deskripsi_gadget, $gambar, $tanggal_input)) {
        echo "Produk berhasil ditambahkan.";
    } else {
        echo "Gagal menambahkan produk.";
    }
}
?>
<form action="" method="post" enctype="multipart/form-data">
    <table class="table table-dark mt-5" style="width: 70%; margin:auto;">
        <tr>
            <td class="fw-medium" style="width: 40%;">
                <label for="harga_gadget">Harga Gadget</label>
            </td>
            <td>
                <input type="number" class="form-control" id="harga_gadget" name="harga_gadget" placeholder="Harga Gadget Anda..." min="0" required>
            </td>
        </tr>

        <tr>
            <td class="fw-medium">
                <label for="jenis_gadget">Jenis Gadget</label>
            </td>
            <td>
                <select name="jenis_gadget" class="form-control" id="jenis_gadget" required>
                    <?php echo $jenisGadgetOptions; ?>
                </select>
            </td>
        </tr>

        <tr>
            <td class="fw-medium">
                <label for="brand">Brand Gadget</label>
            </td>
            <td>
                <input type="text" name="brand" id="brand" placeholder="Nama Brand Gadget Anda..." class="form-control" required />
            </td>
        </tr>

        <tr>
            <td class="fw-medium">Deskripsi Gadget</td>
            <td>
                <textarea rows="4" cols="60" name="deskripsi_gadget" placeholder="Deskripsikan Gadget Anda..." class="form-control" required></textarea>
            </td>
        </tr>

        <tr>
            <td class="fw-medium">Masukkan Gambar Gadget </td>
            <td>
                <input type="file" name="gambar" id="gambar">
            </td>
        </tr>

        <tr>
            <td class="fw-medium">
                <label for="tanggal_input">Tanggal Input</label>
            </td>
            <td>
                <input type="date" name="tanggal_input" id="tanggal_input" value="tanggalInput" class="form-control" required />
            </td>
        </tr>

        <tr>
            <td colspan="2" class="text-center">
                <button type="submit" class="btn btn-light">
                    Tambahkan Produk
                </button>
            </td>
        </tr>
    </table>
</form>