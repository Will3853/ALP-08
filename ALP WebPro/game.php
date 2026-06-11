<?php
include 'koneksi.php'; 
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}
$result = semuaGame();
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
    <body class="bg-black">
    <?php include 'header.php'?>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 p-5">

<?php 
while($row = mysqli_fetch_assoc($result)) { ?>

    <div class="bg-gray-900 text-white rounded-xl overflow-hidden shadow-lg hover:scale-105 transition duration-300">

        <img src="Image/<?php echo $row['img']; ?>" 
             class="w-full h-52 object-cover">

        <div class="p-3">

            <h3 class="text-lg font-bold">
                <?php echo $row['nama_game']; ?>
            </h3>

            <p class="text-sm text-gray-400">
                <?php echo $row['genre_name']; ?>
            </p>

            <p class="mt-2 font-semibold text-white">
                    <?php
                        if ($row['harga'] == 0) {
                            echo "FREE";
                        } else {
                            echo "Rp " . $row['harga'];
                        }
                    ?>
                </p>

            <a href="koneksi.php?action=add&id=<?php echo $row['id_produk']; ?>"
               class="mt-3 block w-full text-center bg-black hover:bg-green-500 text-white text-sm py-2 rounded-lg transition">
                Add To Cart
            </a>

        </div>

    </div>

<?php } ?>

</div>

          
    </body>
</html>