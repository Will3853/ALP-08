<?php 
include 'koneksi.php'; 
ensureAdmin();
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['save'])) {
    tambahProduk($_POST, $_FILES);
    header("Location: admin.php");
    exit;
}

if (isset($_POST['update'])) {
    editProduk($_POST['id_produk'], $_POST, $_FILES);
    header("Location: admin.php");
    exit;
}

if (isset($_GET['delete'])) {
    $hasil = deleteProduk($_GET['delete']);
    $_SESSION['notifikasi'] = $hasil;

    header("Location: admin.php");
    exit;
}

$editMode = false;
$editProduct = null;
if (isset($_GET['edit'])) {
    $editMode = true;
    $editProduct = getProdukById($_GET['edit']);
}

$conn = connect_db();
$products = mysqli_query($conn, "SELECT produk.*, genre.name AS genre_name FROM produk JOIN genre ON produk.genre_id = genre.id_genre");
$genres = mysqli_query($conn, "SELECT * FROM genre");
?>
<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="style.css">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Panel</title>
        <link href="style.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </head>
    <body class="bg-gray-900 text-white">
        <header class="montserrat bg-black h-15 md:h-20 text-white text-xs md:text-base px-5 md:px-10 lg:px-20">
            <div class="flex h-15 md:h-20 items-center">
                <div class="flex-1">
                    <i class="text-lg lg:text-2xl fa-solid fa-terminal"></i>
                </div>
                <div class="flex flex-1 justify-end gap-2 md:gap-5 lg:gap-10">
                    <a href="logout.php"><button class="nav-button">Logout</button></a>
                </div>
            </div>
        </header>

        <main class="p-6">
            <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-3xl font-bold">Admin Panel</h1>
                    <p class="text-gray-300">Hanya admin yang dapat menambah, mengedit, atau menghapus game.</p>
                </div>
                <a href="admin.php" class="inline-block bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-lg">Segarkan</a>
            </div>

            <section class="mb-8 bg-slate-900 p-6 rounded-xl shadow-lg">
                <h2 class="text-2xl font-semibold mb-4">Formulir Produk</h2>
                <form method="POST" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-2">
                    <?php if ($editMode && $editProduct): ?>
                        <input type="hidden" name="id_produk" value="<?= $editProduct['id_produk'] ?>">
                    <?php endif; ?>

                    <input type="text" name="nama_game" placeholder="Nama Game" required value="<?= $editMode && $editProduct ? htmlspecialchars($editProduct['nama_game']) : '' ?>" class="w-full border p-2 border-white bg-black text-white">
                    <input type="number" name="harga" placeholder="Harga" required value="<?= $editMode && $editProduct ? htmlspecialchars($editProduct['harga']) : '' ?>" class="w-full border p-2 border-white bg-black text-white">
                    <input type="number" name="stok" placeholder="Stok" required value="<?= $editMode && $editProduct ? htmlspecialchars($editProduct['stok']) : '' ?>" class="w-full border p-2 border-white bg-black text-white">
                    <input type="text" name="platform" placeholder="Platform" required value="<?= $editMode && $editProduct ? htmlspecialchars($editProduct['platform']) : '' ?>" class="w-full border p-2 border-white bg-black text-white">
                    <select name="genre_id" required class="w-full border p-2 border-white bg-black text-white">
                        <?php while ($g = mysqli_fetch_assoc($genres)): ?>
                            <option value="<?= $g['id_genre'] ?>" <?= $editMode && $editProduct && $editProduct['genre_id'] == $g['id_genre'] ? 'selected' : '' ?>><?= htmlspecialchars($g['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                    <input type="date" name="release_date" required value="<?= $editMode && $editProduct ? htmlspecialchars($editProduct['release_date']) : '' ?>" class="w-full border p-2 border-white bg-black text-white" onclick="this.showPicker?.()">                    <input type="file" name="img" class="w-full border p-2 border-white bg-black text-white">

                    <div class="md:col-span-2 flex gap-3">
                        <?php if ($editMode): ?>
                            <button type="submit" name="update" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg">Perbarui Produk</button>
                            <a href="admin.php" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">Batal</a>
                        <?php else: ?>
                            <button type="submit" name="save" class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-lg">Tambah Produk</button>
                        <?php endif; ?>
                    </div>
                </form>
            </section>
            <?php
            $notifikasi = $_SESSION['notifikasi'] ?? '';
            unset($_SESSION['notifikasi']);
            ?>

            <?php if ($notifikasi): ?>
                <p class="mb-4 text-white">
                    <?= htmlspecialchars($notifikasi) ?>
                </p>
            <?php endif; ?>
            <section class="bg-slate-900 p-6 rounded-xl shadow-lg">
                <h2 class="text-2xl font-semibold mb-4">Daftar Produk</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-700 text-sm">
                        <thead>
                            <tr class="text-left text-gray-400 uppercase tracking-wider">
                                <th class="px-4 py-2">ID</th>
                                <th class="px-4 py-2">Nama</th>
                                <th class="px-4 py-2">Genre</th>
                                <th class="px-4 py-2">Harga</th>
                                <th class="px-4 py-2">Stok</th>
                                <th class="px-4 py-2">Platform</th>
                                <th class="px-4 py-2">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            <?php while ($row = mysqli_fetch_assoc($products)): ?>
                                <tr>
                                    <td class="px-4 py-3"><?= $row['id_produk'] ?></td>
                                    <td class="px-4 py-3"><?= htmlspecialchars($row['nama_game']) ?></td>
                                    <td class="px-4 py-3"><?= htmlspecialchars($row['genre_name']) ?></td>
                                    <td class="px-4 py-3"><?= htmlspecialchars($row['harga']) ?></td>
                                    <td class="px-4 py-3"><?= htmlspecialchars($row['stok']) ?></td>
                                    <td class="px-4 py-3"><?= htmlspecialchars($row['platform']) ?></td>
                                    <td class="px-4 py-3 flex gap-2">
                                        <a href="admin.php?edit=<?= $row['id_produk'] ?>" class="bg-blue-600 hover:bg-blue-500 px-3 py-1 rounded-lg">Edit</a>
                                        <a href="admin.php?delete=<?= $row['id_produk'] ?>" class="bg-red-600 hover:bg-red-500 px-3 py-1 rounded-lg" onclick="return confirm('Yakin ingin menghapus produk ini?');">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </body>
</html>