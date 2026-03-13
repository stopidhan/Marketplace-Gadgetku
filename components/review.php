<?php 
$nama_pengguna = $_POST["nama_pengguna"];
$tanggal_pembelian = $_POST["tanggal_pembelian"];
$gadget_anda = $_POST["gadget_anda"];
$brand = $_POST["brand"];
$bermasalah = array(); 
for ($i = 1; $i <= 6; $i++) {
  $nama_checkbox = "bermasalah" . $i;
  if(isset($_POST[$nama_checkbox])) {
      $bermasalah[] = $_POST[$nama_checkbox];
  }
}
$deskripsi_permasalahan = $_POST["deskripsi_permasalahan"];
$jenis_garansi = $_POST["jenis_garansi"];

?>
  <!-- Isi -->
  <div class="text-light px-5 mt-4">
    <table class="tabel-review table table-dark my-5 w-100">
      <thead class="">
        <tr>
          <th scope="col" class="px-1 py-4">
            Nama Pengguna
          </th>
          <th scope="col" class="px-1 py-4">
            Tanggal Pembelian
          </th>
          <th scope="col" class="px-1 py-4">
            Jenis Gadget
          </th>
          <th scope="col" class="px-1 py-4">
            Brand Gadget
          </th>
          <th scope="col" class="px-1 py-4">
            Bagian yang Bermasalah
          </th>
          <th scope="col" class="px-1 py-4">
            Deskripsi Permasalahan
          </th>
          <th scope="col" class="px-1 py-4">
            Gambar Gadget
          </th>
          <th scope="col" class="px-1 py-4">
            Jenis Garansi
          </th>
        </tr>
      </thead>
      <tbody>
        <tr class="">
          <th scope="row" class="px-1 py-4">
            <?= $nama_pengguna ?>
          </th>
          <td class="px-1 py-4">
            <?= $tanggal_pembelian ?>
          </td>
          <td class="px-1 py-4">
            <?= $gadget_anda ?>
          </td>
          <td class="px-1 py-4">
            <?= $brand ?>
          </td>
          <td class="px-1 py-4">
            <?= implode(', ', $bermasalah) ?>
          </td>
          <td class="px-1 py-4">
            <?= $deskripsi_permasalahan ?>
          </td>
          <td class="px-1 py-4">
            <img src="<?php echo $filePath; ?>" alt="Gambar yang diunggah">
          </td>
          <td class="px-1 py-4">
            <?= $jenis_garansi ?>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
  <!-- Isi -->