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
        <header class="montserrat bg-[#0E0D0D] h-15 md:h-20 text-white text-xs md:text-base px-5 md:px-10 lg:px-20">
            <div class="flex h-15 md:h-20 items-center">
                <div class="flex-1">
                    <a href="home.php" class="mouse:pointer"><i class="text-lg lg:text-2xl fa-solid fa-terminal"></i></a>
                </div>
                <div class="flex flex-1 justify-end gap-2 md:gap-5 lg:gap-10">
                    <a href = home.php><button class="nav-button">Home</button></a>
                    <a href="game.php"><button class="nav-button">Games</button></a>
                    <a href="checkout.php"><button class="nav-button"><i class="fa-solid fa-basket-shopping h"></i></button></a>
                    <a href="logout.php"><button class="nav-button">Logout</button></a>
                </div>
            </div>
        </header>
</body>
</html>