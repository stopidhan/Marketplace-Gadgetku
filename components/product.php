<?php
$data = ambilData();
?>

<div class="container">
    <div class="row my-5" style="margin:auto;">
        <?php
        // Jenis gadget yang akan ditampilkan
        $jenis_gadget_list = [
            "Smartphone", 
            "Laptop", 
            "Tablet", 
            "Kamera Digital", 
            "Headphone", 
            "Aksesoris Lainnya"
        ];

        foreach ($jenis_gadget_list as $jenis_gadget) {
            // Buat kartu untuk setiap jenis gadget
            echo '<div class="card m-2" style="width: 12rem;">';
            echo '<a class="fw-bold link-dark link-underline-opacity-0 link-opacity-10-hover"  href="index.php?target=detailproduct&jenis_gadget=' . urlencode($jenis_gadget) . '">';
            echo '<img src="assets/' . $jenis_gadget . '.jpg" class="card-img-top" alt="' . $jenis_gadget . '">';
            echo '<div class="card-body">';
            echo '<h5 class="card-title text-center">' . $jenis_gadget . '</h5>';
            echo '</div>';
            echo '</a>';
            echo '</div>';
        }
        ?>
    </div>
</div>   