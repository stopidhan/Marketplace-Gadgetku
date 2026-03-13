<?php

// Fungsi untuk menghitung angsuran bulanan
function calculateInstallment($loanAmount, $annualInterestRate, $downPayment, $loanTerm)
{
    $monthlyInterestRate = $annualInterestRate / 12 / 100;
    $loanAmountAfterDownPayment = $loanAmount - ($loanAmount * $downPayment / 100);
    $numerator = $loanAmountAfterDownPayment * $monthlyInterestRate;
    $denominator = 1 - pow(1 + $monthlyInterestRate, -$loanTerm);
    $monthlyPayment = $numerator / $denominator;
    return $monthlyPayment;
}

function generatePaymentSchedule($loanAmount, $annualInterestRate, $downPayment, $loanTerm)
{
    // Mengonversi tenor dari tahun ke bulan
    $loanTermMonths = $loanTerm * 12;

    // Menghitung pinjaman sebenarnya setelah dikurangi uang muka
    $actualLoanAmount = $loanAmount - ($loanAmount * $downPayment / 100);

    // Menghitung angsuran pokok tetap setiap bulan
    $monthlyPrincipal = $actualLoanAmount / $loanTermMonths;

    // Menghitung bunga tetap setiap bulan berdasarkan sisa pinjaman awal
    $monthlyInterest = ($actualLoanAmount * $annualInterestRate / 100) / 12;

    // Menghitung total pembayaran bulanan (angsuran pokok + bunga)
    $installment = $monthlyPrincipal + $monthlyInterest;

    $paymentSchedule = [];
    $remainingBalance = $actualLoanAmount;
    $totalPrincipal = 0;
    $totalInterest = 0;
    $totalPayment = 0;

    for ($i = 1; $i <= $loanTermMonths; $i++) {
        // Memasukkan data pembayaran ke dalam array
        $paymentSchedule[] = [
            'Month' => $i,
            'Principal' => $monthlyPrincipal,
            'Interest' => $monthlyInterest,
            'TotalPayment' => $installment,
            'Balance' => $remainingBalance -= $monthlyPrincipal, // Mengurangi sisa pinjaman dengan pembayaran pokok
        ];

        // Menghitung total pembayaran
        $totalPrincipal += $monthlyPrincipal;
        $totalInterest += $monthlyInterest;
        $totalPayment += $installment;
    }

    return [
        'paymentSchedule' => $paymentSchedule,
        'totalPrincipal' => $totalPrincipal,
        'totalInterest' => $totalInterest,
        'totalPayment' => $totalPayment,
        'remainingBalance' => $remainingBalance // Sisa pinjaman berdasarkan total angsuran pokok yang sudah dibayarkan
    ];
}


// Mengambil nilai dari formulir
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hargaProduk = $_POST['harga_barang'];
    $bungaPinjaman = $_POST['bunga_pinjaman'];
    $uangMuka = $_POST['uang_muka'];
    $jangkaWaktu = $_POST['tenor_tahun'];
    $perhitunganMargin = $_POST['perhitungan_margin'];

    // Perhitungan
    $pinjamanFlat = $hargaProduk * ($bungaPinjaman / 100);
    $totalPinjaman = $hargaProduk + $pinjamanFlat;
    $uangMukaAmount = $hargaProduk * ($uangMuka / 100);
    $sisaPinjaman = $totalPinjaman - $uangMukaAmount;
    $plafonPinjaman = $hargaProduk - $uangMukaAmount;
    $totalBulan = $jangkaWaktu * 12;
    $angsuranPokok = $plafonPinjaman / $totalBulan;

    // Tabel Angsuran
    $result = generatePaymentSchedule($hargaProduk, $bungaPinjaman, $uangMuka, $jangkaWaktu);
    $paymentSchedule = $result['paymentSchedule'];
    $totalPrincipal = $result['totalPrincipal'];
    $totalInterest = $result['totalInterest'];
    $totalPayment = $result['totalPayment'];
    $remainingBalance = $result['remainingBalance'];
    $angsuranPerBulan = ($totalInterest / $totalBulan) + $angsuranPokok;
}

?>

<!-- ISI -->
<div class="database tabel-data-anda">
    <table class="table table-dark table-bordered">
        <thead>
            <h2 class="text-center text-light text-medium">Data Anda</h2>
        </thead>
        <tbody>
            <tr>
                <td class="text-end">Harga Barang</td>
                <td class="text-center">:</td>
                <td class="text-start">Rp
                    <?php echo number_format($hargaProduk, 2); ?>
                </td>
            </tr>
            <tr>
                <td class="text-end">Uang Muka<br>(DP)</td>
                <td class="text-center">:</td>
                <td class="text-start">Rp
                    <?php echo number_format($uangMukaAmount, 2); ?> <br>
                    (
                    <?php echo $uangMuka; ?> %)
                </td>
            </tr>
            <tr>
                <td class="text-end">Jangka Waktu<br>(Tenor)</td>
                <td class="text-center">:</td>
                <td class="text-start">
                    <?php echo $jangkaWaktu; ?> tahun <br>
                    (
                    <?php echo $jangkaWaktu * 12; ?> bulan)
                </td>
            </tr>
            <tr>
                <td class="text-end">Bunga Pinjaman</td>
                <td class="text-center">:</td>
                <td class="text-start">
                    <?php echo $bungaPinjaman; ?> % / tahun<br>
                    (
                    <?php echo round($bungaPinjaman / 12, 2); ?> % / bulan)
                </td>
            </tr>
            <tr>
                <td class="text-end">Perhitungan Margin</td>
                <td class="text-center">:</td>
                <td class="text-start">
                    <?php echo $perhitunganMargin; ?>
                </td>
            </tr>
        </tbody>
    </table>
</div>
<div class="database tabel-data-pinjaman-anda">
    <table class="table table-dark table-bordered">
        <thead>
            <h2 class="text-center text-light text-medium">Data Pinjaman Anda</h2>
        </thead>
        <tbody>
            <tr>
                <td class="text-end">Plafon Pinjaman<br></td>
                <td class="text-center">:</td>
                <td class="text-start">Rp
                    <?php echo number_format($plafonPinjaman, 2); ?>
                </td>
            </tr>
            <tr>
                <td class="text-end">Angsuran per Periode</td>
                <td class="text-center">:</td>
                <td class="text-start">Rp
                    <?php echo number_format($angsuranPerBulan, 2); ?>
                </td>
            </tr>
            <tr>
                <td class="text-end">Total Periode</td>
                <td class="text-center">:</td>
                <td class="text-start">
                    <?php echo $totalBulan; ?> bulan
                </td>
            </tr>
            <tr>
                <td class="text-end">Total Pembayaran</td>
                <td class="text-center">:</td>
                <td class="text-start">Rp
                    <?php echo number_format($totalPayment, 2); ?>
                </td>
            </tr>
        </tbody>
    </table>
</div>
<div class="database tabel-angsuran">
    <h2 class="text-center text-light text-medium">Tabel Angsuran</h2>
    <table class="table table-striped table-dark table-bordered">
        <thead>
            <tr>
                <th scope="col" class="text-center">Bulan</th>
                <th scope="col">Angsuran Pokok</th>
                <th scope="col">Bunga</th>
                <th scope="col">Total Angsuran</th>
                <th scope="col">Sisa Pinjaman</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Menambahkan baris untuk bulan ke-0 di posisi pertama dalam array
            array_unshift($paymentSchedule, [
                'Month' => 0,
                'Principal' => 0,
                'Interest' => 0,
                'TotalPayment' => 0,
                'Balance' => $hargaProduk - $uangMukaAmount // Sisa pinjaman pada bulan ke-0
            ]);

            foreach ($paymentSchedule as $payment) : ?>
                <tr>
                    <td class="text-center">
                        <?php echo $payment['Month']; ?>
                    </td>
                    <td>Rp
                        <?php echo number_format($payment['Principal'], 2); ?>
                    </td>
                    <td>Rp
                        <?php echo number_format($payment['Interest'], 2); ?>
                    </td>
                    <td>Rp
                        <?php echo number_format($payment['TotalPayment'], 2); ?>
                    </td>
                    <td>Rp
                        <?php echo number_format($payment['Balance'], 2); ?>
                    </td>
                </tr>
            <?php endforeach; ?>

            <!-- Menambahkan total -->
            <tr>
                <td class="text-center"><strong>Total</strong></td>
                <td><strong>Rp
                        <?php echo number_format($totalPrincipal, 2); ?>
                    </strong></td>
                <td><strong>Rp
                        <?php echo number_format($totalInterest, 2); ?>
                    </strong></td>
                <td><strong>Rp
                        <?php echo number_format($totalPayment, 2); ?>
                    </strong></td>
                <td></td>
            </tr>
        </tbody>
    </table>
</div>
<!-- ISI -->