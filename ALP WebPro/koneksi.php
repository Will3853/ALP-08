<?php
session_start();

if (isset($_GET['action']) && $_GET['action'] == 'add') {

    if (!isset($_SESSION['id_user'])) {
        header("Location: login.php");
        exit;
    }

    addToCart($_SESSION['id_user'], $_GET['id']);

    header("Location: game.php");
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'addHome') {

    if (!isset($_SESSION['id_user'])) {
        header("Location: login.php");
        exit;
    }

    addToCart($_SESSION['id_user'], $_GET['id']);

    header("Location: home.php");
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'checkout') {

    if (!isset($_SESSION['id_user'])) {
        header("Location: login.php");
        exit;
    }

    checkout($_SESSION['id_user']);

    header("Location: checkout.php");
    exit;
}

    function connect_db() {
        $host = "localhost";
        $user = "root";
        $pwd = "";
        $db = "game_store";
        $conn = mysqli_connect($host, $user, $pwd, $db);
        return $conn;
    }
function connect_db_silent() {
        $host = "localhost";
        $user = "root";
        $pwd = "";
        $db = "game_store";
        return @mysqli_connect($host, $user, $pwd, $db);
    }

function getDummyUsers() {
        return [
            ['id_user' => 1, 'username' => 'admin', 'password' => 'admin123', 'role' => 'admin'],
            ['id_user' => 2, 'username' => 'budi', 'password' => '12345678', 'role' => 'user'],
        ];
    }

function findDummyUser($username, $password) {
        foreach (getDummyUsers() as $user) {
            if ($user['username'] === $username && $user['password'] === $password) {
                return $user;
            }
        }
        return false;
    }
function tambahProduk($data, $file) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        return false;
    }
    $conn = connect_db();

    $nama = $data['nama_game'];
    $harga = $data['harga'];
    $stok = $data['stok'];
    $platform = $data['platform'];
    $genre = $data['genre_id'];
    $release = $data['release_date'];

    $img = $file['img']['name'];
    $tmp = $file['img']['tmp_name'];

    $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));

    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk");
    $row = mysqli_fetch_assoc($result);

    $number = $row['total'] + 1;

    $newName = "img" . str_pad($number, 2, "0", STR_PAD_LEFT) . "." . $ext;

    move_uploaded_file($tmp, "Image/" . $newName);

    mysqli_query($conn, "
        INSERT INTO produk 
        (nama_game, harga, stok, platform, genre_id, release_date, img)
        VALUES 
        ('$nama', '$harga', '$stok', '$platform', '$genre', '$release', '$newName')
    ");
}
function login($validasi) {
    if (isset($_POST['login'])) {
        $username = trim($validasi['username']);
        $password = trim($validasi['password']);

        $user = findDummyUser($username, $password);
        $conn = connect_db_silent();
        if (!$user && $conn) {
            $query = mysqli_query($conn,
                "SELECT * FROM user WHERE username='" . mysqli_real_escape_string($conn, $username) . "' AND password='" . mysqli_real_escape_string($conn, $password) . "'"
            );
            $user = mysqli_fetch_assoc($query);
        }

        if ($user) {
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            if ($user['role'] == 'admin') {
                header("Location: admin.php");
                exit;
            } else {
                header("Location: home.php");
                exit;
            }
        }
    }
}
function ceklogin($validasi) {
    $login = true;
    if (isset($_POST['login'])) {
        $username = trim($validasi['username']);
        $password = trim($validasi['password']);

        $user = findDummyUser($username, $password);
        $conn = connect_db_silent();
        if (!$user && $conn) {
            $query = mysqli_query($conn,
                "SELECT * FROM user WHERE username='" . mysqli_real_escape_string($conn, $username) . "' AND password='" . mysqli_real_escape_string($conn, $password) . "'"
            );
            $user = mysqli_fetch_assoc($query);
        }

        $login = $user ? true : false;
    }
    return $login;
}


function beriGame() {
    $conn = connect_db();
    $result = mysqli_query($conn, "
        SELECT produk.*, genre.name AS genre_name
        FROM produk
        JOIN genre ON produk.genre_id = genre.id_genre
        LIMIT 1
    ");
    return $result;
}

function semuaGame() {
    $conn = connect_db();
    $result = mysqli_query($conn, "
    SELECT produk.*, genre.name AS genre_name
    FROM produk
    JOIN genre ON produk.genre_id = genre.id_genre
    ");
    return $result;
}
function checkout($id_user) {
    $conn = connect_db();
    $cart = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT id_pesanan 
        FROM pesanan 
        WHERE id_user = $id_user AND status = 'cart'
        ORDER BY id_pesanan DESC
        LIMIT 1
    "));

    if (!$cart) return false;
    $id_pesanan = $cart['id_pesanan'];
    $total = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT SUM(kuantitas * harga_saat_beli) AS total
        FROM detail_pesanan
        WHERE id_pesanan = $id_pesanan
    "));

    $total_harga = $total['total'];
    mysqli_query($conn, "
        UPDATE pesanan
        SET status = 'paid',
            total_harga = $total_harga,
            tanggal_pesanan = NOW()
        WHERE id_pesanan = $id_pesanan
    ");

    return true;
}

function addToCart($id_user, $id_produk) {
    $conn = connect_db();

    $produk = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT * FROM produk WHERE id_produk = $id_produk
    "));

    if (!$produk) return false;

    $harga = $produk['harga'];

   $cart = mysqli_query($conn, "
        SELECT * FROM pesanan 
        WHERE id_user = $id_user AND status = 'cart'
    ");

    if (mysqli_num_rows($cart) > 0) {
        $row = mysqli_fetch_assoc($cart);
        $id_pesanan = $row['id_pesanan'];
    } else {
        mysqli_query($conn, "
            INSERT INTO pesanan (id_user, status)
            VALUES ($id_user, 'cart')
        ");

        $id_pesanan = mysqli_insert_id($conn);
    }

    $cek = mysqli_query($conn, "
        SELECT * FROM detail_pesanan 
        WHERE id_pesanan = $id_pesanan AND id_produk = $id_produk
    ");

    if (mysqli_num_rows($cek) > 0) {
        mysqli_query($conn, "
            UPDATE detail_pesanan 
            SET kuantitas = kuantitas + 1
            WHERE id_pesanan = $id_pesanan AND id_produk = $id_produk
        ");
    } else {
        mysqli_query($conn, "
            INSERT INTO detail_pesanan 
            (id_pesanan, id_produk, kuantitas, harga_saat_beli)
            VALUES 
            ($id_pesanan, $id_produk, 1, $harga)
        ");
    }

    return true;
}
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function ensureAdmin() {
    if (!isAdmin()) {
        header("Location: login.php");
        exit;
    }
}

function getProdukById($id) {
    $conn = connect_db();
    $id = intval($id);
    $result = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = $id");
    return mysqli_fetch_assoc($result);
}

function editProduk($id, $data, $file) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        return false;
    }

    $conn = connect_db();
    $id = intval($id);
    $nama = mysqli_real_escape_string($conn, $data['nama_game']);
    $harga = intval($data['harga']);
    $stok = intval($data['stok']);
    $platform = mysqli_real_escape_string($conn, $data['platform']);
    $genre = intval($data['genre_id']);
    $release = mysqli_real_escape_string($conn, $data['release_date']);

    if (isset($file['img']) && $file['img']['error'] === UPLOAD_ERR_OK) {
        $img = $file['img']['name'];
        $tmp = $file['img']['tmp_name'];
        $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
        $newName = "img" . $id . "." . $ext;
        move_uploaded_file($tmp, "Image/" . $newName);

        mysqli_query($conn, "
            UPDATE produk SET
                nama_game = '$nama',
                harga = $harga,
                stok = $stok,
                platform = '$platform',
                genre_id = $genre,
                release_date = '$release',
                img = '$newName'
            WHERE id_produk = $id
        ");
    } else {
        mysqli_query($conn, "
            UPDATE produk SET
                nama_game = '$nama',
                harga = $harga,
                stok = $stok,
                platform = '$platform',
                genre_id = $genre,
                release_date = '$release'
            WHERE id_produk = $id
        ");
    }
}

function deleteProduk($id) {
    $conn = connect_db();
    $id = intval($id);

    $cek = mysqli_query($conn, "
        SELECT 1 FROM detail_pesanan 
        WHERE id_produk = $id 
        LIMIT 1
    ");

    if (mysqli_num_rows($cek) > 0) {
        return "Tidak bisa dihapus: produk masih dipakai di pesanan";
    }

    $result = mysqli_query($conn, "
        DELETE FROM produk WHERE id_produk = $id
    ");

    if (!$result) {
        return "Error DB: " . mysqli_error($conn);
    }

    return "Berhasil dihapus";
}

function ambilTigaGame() {
    $conn = connect_db();
    $result = mysqli_query($conn, "
        SELECT produk.*, genre.name AS genre_name
        FROM produk
        JOIN genre ON produk.genre_id = genre.id_genre
        LIMIT 1 OFFSET 1
    ");
    return $result;
}
function ambilGame() {
    $conn = connect_db();
    $result = mysqli_query($conn, "
        SELECT produk.*, genre.name AS genre_name
        FROM produk
        JOIN genre ON produk.genre_id = genre.id_genre
        LIMIT 4 OFFSET 2
    ");
    return $result;
}
?>