<?php
// Ambil data dari form jika ada inputan
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $id_gadget = $_POST["id_gadget"];
    $harga_gadget = $_POST["harga_gadget"];
    $jenis_gadget = $_POST["jenis_gadget"];
    $brand = $_POST["brand"];
    $deskripsi_gadget = $_POST["deskripsi_gadget"];
    $tanggal_input = $_POST["tanggal_input"];

    // Simpan data ke dalam format yang sesuai dan tambahkan ke file teks
    $file = fopen("uploads/data_gadget.txt", "a");
    fwrite($file, "$id_gadget, Rp$harga_gadget, $jenis_gadget, $brand, $deskripsi_gadget, {$_FILES["gambar"]["name"]}, $tanggal_input \n");
    fclose($file);

    // Upload gambar ke direktori yang diinginkan
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["gambar"]["name"]);
    move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);

}
?>

<div class="text-light px-5 ">
    <table class="tabel-review table table-dark my-5 w-100">
        <thead>
            <tr>
                <th>ID Gadget</th>
                <th>Harga Gadget</th>
                <th>Jenis Gadget</th>
                <th>Brand</th>
                <th>Deskripsi Gadget</th>
                <th>Gambar</th>
                <th>Tanggal Input</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $file = fopen("uploads/data_gadget.txt", "r");
            if ($file) {
                while (($line = fgets($file)) !== false) {
                    $data = explode(", ", $line);
                    echo "<tr>";
                    foreach ($data as $value) {
                        echo "<td>" . htmlspecialchars($value) . "</td>";
                    }
                    echo "</tr>";
                }
                fclose($file);
            } else {
                echo "<tr><td colspan='7'>Tidak ada data yang tersedia.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>