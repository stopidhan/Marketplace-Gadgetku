<?php

// Ambil jenis gadget dari parameter URL
$jenis_gadget = isset($_GET['jenis_gadget']) ? $_GET['jenis_gadget'] : '';

$products = ambilProdukByJenis($jenis_gadget);
?>

<div class="container">
    <div class="row my-5" style="margin:auto;">
        <?php
        if (count($products) > 0) {
            foreach ($products as $product) {
                echo '<div class="col-md-5 mb-4">';
                echo '<div class="card mb-3" style="max-width: 540px;">';
                echo '<div class="row g-0">';
                echo '<div class="col-md-4">';
                echo '<img src="uploads/' . htmlspecialchars($product['gambar']) . '" class="img-fluid rounded-start" alt="' . htmlspecialchars($product['brand']) . '">';
                echo '</div>';
                echo '<div class="col-md-8">';
                echo '<div class="card-body">';
                echo '<h5 class="card-title">' . htmlspecialchars($product['brand']) . '</h5>';
                echo '<p class="card-text">' . htmlspecialchars($product['deskripsi_gadget']) . '</p>';
                // Format harga
                $formatted_price = number_format($product['harga_gadget'], 0, ',', '.');
                echo '<p class="card-text">Harga: Rp' . $formatted_price . '</p>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo '<p class="text-light">Tidak ada produk untuk jenis gadget ini.</p>';
        }
        ?>
    </div>
</div>