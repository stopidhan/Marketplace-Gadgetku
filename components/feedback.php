<form action="index.php?target=review" method="post" enctype="multipart/form-data">
    <table class="table table-dark mt-5" style="width: 70%; margin:auto;">
        <tr>
            <td class="fw-medium" style="width: 40%;">
                <label for="nama_pengguna">Nama Pengguna</label>
            </td>
            <td>
                <input type="text" name="nama_pengguna" id="nama_pengguna" placeholder="Nama Anda..."
                    class="form-control" required />
            </td>
        </tr>

        <tr>
            <td class="fw-medium">
                <label for="tanggal_pembelian">Tanggal Pembelian</label>
            </td>
            <td>
                <input type="date" name="tanggal_pembelian" id="tanggal_pembelian" class="form-control" required />
            </td>
        </tr>

        <tr>
            <td class="fw-medium">
                <label for="gadget_anda">Jenis Gadget Anda</label>
            </td>
            <td>
                <select name="gadget_anda" id="gadget_anda" class="form-control" required>
                    <option value="Handphone">Handphone</option>
                    <option value="Laptop">Laptop</option>
                    <option value="Tablet">Tablet</option>
                    <option value="Aksesoris">Aksesoris Lainnya</option>
                </select>
            </td>
        </tr>

        <tr>
            <td class="fw-medium">
                <label for="brand">Brand Gadget Anda</label>
            </td>
            <td>
                <input type="text" name="brand" id="brand" placeholder="Nama Brand Gadget Anda..."
                    class="form-control" required />
            </td>
        </tr>

        <tr>
            <td class="fw-medium">Pilih Bagian yang Bermasalah</td>
            <td class="fw-medium">
                <input type="checkbox" name="bermasalah1" id="bermasalah1" value="Layar" /> Layar
                <input type="checkbox" name="bermasalah2" id="bermasalah2" value="Baterai" /> Baterai
                <input type="checkbox" name="bermasalah3" id="bermasalah3" value="Kamera" /> Kamera
                <input type="checkbox" name="bermasalah4" id="bermasalah4" value="LCD" /> LCD
                <input type="checkbox" name="bermasalah5" id="bermasalah5" value="Speaker" /> Speaker
                <input type="checkbox" name="bermasalah6" id="bermasalah6" value="Pendingin" /> Pendingin (Cooler)
            </td>
        </tr>

        <tr>
            <td class="fw-medium">Deskripsi Permasalahan</td>
            <td>
                <textarea rows="4" cols="60" name="deskripsi_permasalahan" id="deskripsi_permasalahan"
                    placeholder="Deskripsikan Permasalahan Gadget Anda..." class="form-control" required></textarea>
            </td>
        </tr>

        <tr>
            <td class="fw-medium">Masukkan Gambar Gadget</td>
            <td>
                <input type="file" name="fileToUpload" id="fileToUpload" class="form-control-file">
            </td>
        </tr>

        <tr>
            <td class="fw-medium">Pilih Jenis Garansi</td>
            <td class="fw-medium">
                <input type="radio" name="jenis_garansi" id="garansi_resmi" value="Garansi Resmi" required /> Garansi Resmi
                <input type="radio" name="jenis_garansi" id="garansi_toko" value="Garansi Toko" required /> Garansi Toko
                <input type="radio" name="jenis_garansi" id="garansi_24jam" value="Garansi 1x24 Jam" required /> Garansi 1x24 Jam
                <input type="radio" name="jenis_garansi" id="garansi_hangus" value="Garansi Hangus" required /> Garansi Hangus
            </td>
        </tr>

        <tr>
            <td colspan="2" class="text-center">
                <button type="submit" class="btn btn-light">
                    Ajukan Permasalahan
                </button>
            </td>
        </tr>
    </table>
</form>
