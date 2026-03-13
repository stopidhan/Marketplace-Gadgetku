<?php
session_start();

$host = "localhost"; // Hostname
$user = "root"; // MySQL username (ubah sesuai dengan pengguna MySQL Anda)
$password = ""; // MySQL password (ubah sesuai dengan kata sandi MySQL Anda)
$database = "gadgetku_raihan"; // Nama database

// Buat koneksi ke database
$conn = new mysqli($host, $user, $password, $database);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}


// Fungsi untuk menyimpan data ke database
function tambahProduk($harga_gadget, $id_jenis, $brand, $deskripsi_gadget, $gambar, $tanggal_input)
{
    global $conn;
    $sql = "INSERT INTO gadgets (harga_gadget, id_jenis, brand, deskripsi_gadget, gambar, tanggal_input) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("dissss", $harga_gadget, $id_jenis, $brand, $deskripsi_gadget, $gambar, $tanggal_input);
    return $stmt->execute();
}


// Fungsi untuk mengambil data dari database
function ambilData()
{
    global $conn;
    $sql = "SELECT g.*, j.jenis_gadget 
            FROM gadgets g 
            JOIN jenis_gadget j ON g.id_jenis = j.id_jenis";
    $result = $conn->query($sql);
    $data = array();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    return $data;
}

// Fungsi untuk menghapus data dari database
function hapusProduk($id_gadget)
{
    global $conn;
    $sql = "DELETE FROM gadgets WHERE id_gadget = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_gadget);
    return $stmt->execute();
}

// Fungsi untuk mengambil data berdasarkan ID
function ambilProduk($id_gadget)
{
    global $conn;
    $sql = "SELECT g.*, j.jenis_gadget, j.id_jenis 
            FROM gadgets g 
            JOIN jenis_gadget j ON g.id_jenis = j.id_jenis
            WHERE g.id_gadget = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_gadget);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Fungsi untuk mengambil produk berdasarkan jenis gadget
function ambilProdukByJenis($jenis_gadget)
{
    global $conn;
    $sql = "SELECT g.*, j.jenis_gadget, j.id_jenis 
            FROM gadgets g 
            JOIN jenis_gadget j ON g.id_jenis = j.id_jenis
            WHERE j.jenis_gadget = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $jenis_gadget);
    $stmt->execute();
    $result = $stmt->get_result();

    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }

    return $products;
}

// Fungsi untuk mengupdate data di database
function updateProduk($id_gadget, $harga_gadget, $jenis_gadget, $brand, $deskripsi_gadget, $gambar, $tanggal_input)
{
    global $conn;
    $sql = "UPDATE gadgets 
            SET harga_gadget = ?, id_jenis = ?, brand = ?, deskripsi_gadget = ?, gambar = ?, tanggal_input = ? 
            WHERE id_gadget = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("dissssi", $harga_gadget, $jenis_gadget, $brand, $deskripsi_gadget, $gambar, $tanggal_input, $id_gadget);
    return $stmt->execute();
}

// Fungsi pendaftaran
function register($username, $password, $confirm_password)
{
    global $conn;

    // Cek apakah password dan konfirmasi password sama
    if ($password !== $confirm_password) {
        return false;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashed_password);
    return $stmt->execute();
}

function login($username, $password)
{
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $username;
        setcookie("last_login", time(), time() + 300, "/"); // cookie 5 menit
        return true;
    }
    return false;
}

// Fungsi lupa kata sandi
function forgot_password($email)
{
    // Tambahkan logika untuk memproses lupa kata sandi, misalnya mengirim email pemulihan
}

// Fungsi logout
function logout()
{
    session_unset();
    session_destroy();
    setcookie("last_login", "", time() - 3600, "/"); // hapus cookie
    header("Location: ../index.php");
    exit();
}
// Cek cookie untuk ketidakaktifan
if (isset($_COOKIE['last_login']) && (time() - $_COOKIE['last_login']) > 300) { // 5 menit
    logout();
    echo '<script>
        alert("Sesi Anda telah berakhir, silakan login kembali.");
        window.location.href = "../index.php";
    </script>';
    exit();
}

// Proses register
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    if (register($username, $password, $confirm_password)) {
        echo '<script>alert("Pendaftaran berhasil!");window.location.href = "index.php";</script>';
    } else {
        echo '<script>alert("Pendaftaran gagal atau password tidak cocok!");window.location.href = "index.php";</script>';
    }
}

// Proses login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    if (login($username, $password)) {
        header("Location: index.php");
    } else {
        echo '<script>alert("Log in gagal!");
        window.location.href = "index.php";</script>';
    }
}

// Proses lupa kata sandi
if (isset($_POST['forgot_password'])) {
    $email = $_POST['email'];
    forgot_password($email);
    echo '<script>alert("Instruksi pemulihan telah dikirim ke email Anda!");
    window.location.href = "index.php";</script>';
}

// Proses logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    logout();
}

// Perbarui cookie setiap kali pengguna melakukan aksi
if (isset($_SESSION['username'])) {
    setcookie("last_login", time(), time() + 300, "/");
}

function ensure_logged_in()
{
    if (!isset($_SESSION['username'])) {
        echo '<script>
                alert("Silakan login atau daftar terlebih dahulu.");
                window.location.href = "index.php";
              </script>';
    }
}
