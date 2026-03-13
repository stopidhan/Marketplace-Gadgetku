<table class="table table-dark mt-5" style="width: 55%; margin:auto; ">
    <form action="index.php?target=terimacredit" method="post">
        <tr>
            <td class="fw-medium" style="width: 40%;">
                <label>Harga Gadget </label>
            </td>
            <td>
                <input type="number" class="form-control" id="harga_produk" name="harga_barang" min="0" required>
            </td>
            <td>Rupiah</td>
        </tr>

        <tr>
            <td class="fw-medium">
                <label>Uang Muka (DP) </label>
            </td>
            <td>
                <input type="number" class="form-control" id="uang_muka" name="uang_muka" min="30" max="100" step="1"
                    required>
            </td>
            <td>%</td>
        </tr>

        <tr>
            <td class="fw-medium">
                <label>Jangka Waktu</label>
            </td>
            <td>
                <input type="number" class="form-control" id="tenor" name="tenor_tahun" min="1" max="5" required>
            </td>
            <td>Tahun</td>
        </tr>

        <tr>
            <td class="fw-medium">
                <label>Margin Bank</label>
            </td>
            <td>
                <input type="number" class="form-control" id="bunga_pinjaman" name="bunga_pinjaman" min="5" max="10"
                    step="0.01" required>
            </td>
            <td>%</td>
        </tr>

        <tr>
            <td class="fw-medium">
                <label>Perhitungan Margin </label>
            </td>
            <td>
                <select name="perhitungan_margin" class="fw-medium" style="width: 14.5cm;" class="rounded-3" required>
                    <option value="Flat">Flat</option>

                </select>
            </td>
            <td></td>
        </tr>

        <tr>
            <td colspan="3" class="text-center">
                <button>
                    <a class="fw-medium link-dark link-underline link-underline-opacity-0 link-opacity-50-hover">
                        Kalkulasi </a>
                </button>
            </td>
        </tr>
    </form>
</table>