<?php
include 'koneksi.php';
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}
$id_user = $_SESSION['id_user'];
$conn = connect_db();

$cart = mysqli_query($conn, "
    SELECT dp.*, p.nama_game, p.img
    FROM pesanan ps
    JOIN detail_pesanan dp ON ps.id_pesanan = dp.id_pesanan
    JOIN produk p ON dp.id_produk = p.id_produk
    WHERE ps.id_user = $id_user AND ps.status = 'cart'
");

$total = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT SUM(dp.kuantitas * dp.harga_saat_beli) AS total
    FROM pesanan ps
    JOIN detail_pesanan dp ON ps.id_pesanan = dp.id_pesanan
    WHERE ps.id_user = $id_user AND ps.status = 'cart'
"));
?>
<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="style.css">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Personal Website</title>
        <link href="style.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </head>
    <body class="bg-black montserrat">
    <?php include 'header.php'?>
    
    <div class="max-w-4xl mx-auto p-6">

    <h1 class="text-3xl font-bold mb-6">Checkout</h1>

    <div class="space-y-4">

        <?php while($row = mysqli_fetch_assoc($cart)) { ?>

        <div class="flex items-center gap-4 bg-[#0E0D0D] p-4 rounded-xl">

            <img src="Image/<?php echo $row['img']; ?>" 
                 class="w-20 h-20 object-cover rounded-lg">

            <div class="flex-1 text-white">
                <h2 class="font-bold">
                    <?php echo $row['nama_game']; ?>
                </h2>

                <p class="text-gray-400 text-sm">
                    Qty: <?php echo $row['kuantitas']; ?>
                </p>

                <p class="text-white">
                    Rp <?php echo $row['harga_saat_beli']; ?>
                </p>
            </div>

        </div>

        <?php } ?>

    </div>

    <div class="mt-6 bg-[#0E0D0D] p-4 rounded-xl flex justify-between items-center">

        <h2 class="text-xl font-bold text-white ">
            Total: Rp <?php echo $total['total']; ?>
        </h2>

        <a href="koneksi.php?action=checkout" class="bg-black px-5 py-2 rounded-lg hover:bg-green-500 transition text-white">
            Checkout
        </a>

    </div>

</div>
    </body>
</html>