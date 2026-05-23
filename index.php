<?php
include 'config/koneksi.php';
if(isset($_POST['send'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    mysqli_query($conn,
    "INSERT INTO contacts(name,email,message)
    VALUES('$name','$email','$message')");

    echo "
    <script>
    alert('Pesan berhasil dikirim');
    window.location='index.php';
    </script>
    ";
}
$projects = mysqli_query($conn,
"SELECT * FROM projects ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Portfolio Zana</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect"
    href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">

    <style>
        body{
            font-family:'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-pink-50 text-gray-800">
<!-- NAVBAR -->
<nav class="bg-white shadow-md">
    <div class="max-w-6xl mx-auto px-6 py-4
        flex justify-between items-center">
    <h1 class="text-2xl font-bold text-pink-500">
        Portfolio
    </h1>

        <div class="flex gap-6 font-medium">
        <a href="#home"class="hover:text-pink-500 duration-300">
            Home
        </a>

        <a href="#about"class="hover:text-pink-500 duration-300">
            About
        </a>

        <a href="#skills"class="hover:text-pink-500 duration-300">
            Skills
        </a>

        <a href="#project"class="hover:text-pink-500 duration-300">
            Project
        </a>
        </div>

    </div>
</nav>

<!-- HERO -->
<section id="home"class="py-20">
<div class="max-w-6xl mx-auto px-6 md:flex items-center gap-10">

<div class="md:w-1/2">
<img src="assets/uploads/zana.jpeg" class="rounded-3xl shadow-xl w-[350px] mx-auto">
</div>

<div class="md:w-1/2 mt-10 md:mt-0">
    <h1 class="text-5xl font-bold mb-5">
        Zana Anjalya Sukma
    </h1>

    <p class="text-lg text-gray-600 mb-6">
        Saya adalah mahasiswa UMNU Teknik Informatika
        yang memiliki ketertarikan dalam dunia
        web development.
    </p>

    <a href="#project"class="bg-pink-500 text-white px-6 py-3 rounded-xl hover:bg-pink-600 duration-300">
        Lihat Project
    </a>
</div>
</div>
</section>

<!-- ABOUT -->
<section id="about"class="py-20 bg-white">
<div class="max-w-4xl mx-auto px-6 text-center">
    <h2 class="text-4xl font-bold mb-6">
        About Me
    </h2>

    <p class="text-gray-600 text-lg leading-relaxed">
        I haven't arrived yet, but I haven't given up either.
    </p>

</div>
</section>

<!-- SKILLS -->
<section id="skills"class="py-20">
<div class="max-w-6xl mx-auto px-6">

    <h2 class="text-4xl font-bold text-center mb-12">
        Skills
    </h2>
<div class="grid md:grid-cols-4 gap-6">
    <div class="bg-white p-8 rounded-3xl shadow-lg text-center">

    <h3 class="text-2xl font-semibold mb-3">
        HTML
    </h3>

    <p class="text-gray-500">
        Advanced
    </p>
    </div>

<div class="bg-white p-8 rounded-3xl shadow-lg text-center">
    <h3 class="text-2xl font-semibold mb-3">
        CSS
    </h3>

    <p class="text-gray-500">
        Advanced
    </p>
</div>

<div class="bg-white p-8 rounded-3xl shadow-lg text-center">
    <h3 class="text-2xl font-semibold mb-3">
        PHP
    </h3>

    <p class="text-gray-500">
        Intermediate
    </p>
</div>

<div class="bg-white p-8 rounded-3xl shadow-lg text-center">
    <h3 class="text-2xl font-semibold mb-3">
        MySQL
    </h3>

    <p class="text-gray-500">
        Intermediate
    </p>
</div>
</div>
</div>
</section>

<!-- PROJECT -->
<section id="project"class="py-20 bg-white">
<div class="max-w-6xl mx-auto px-6">

    <h2 class="text-4xl font-bold text-center mb-12">
        My Projects
    </h2>

<div class="grid md:grid-cols-3 gap-8">

<?php while($row = mysqli_fetch_assoc($projects)) : ?>

<div class="bg-pink-50 rounded-3xl overflow-hidden shadow-lg">
<img src="assets/uploads/<?php echo $row['image']; ?>"class="w-full h-56 object-cover">

    <div class="p-6">
    <h3 class="text-2xl font-bold mb-3">
        <?php echo $row['title']; ?>
    </h3>

    <p class="text-gray-600">
        <?php echo $row['description']; ?>
    </p>
    </div>
</div>
<?php endwhile; ?>
</div>
</div>
</section>

<!-- CONTACT -->
<section class="py-20">
<div class="max-w-3xl mx-auto px-6">

    <h2 class="text-4xl font-bold text-center mb-10">
        Contact Me
    </h2>
    <form method="POST" class="bg-white p-10 rounded-3xl shadow-xl">

    <input type="text" name="name" placeholder="Nama" class="w-full border p-4 rounded-xl mb-5">

    <input type="email" name="email" placeholder="Email" class="w-full border p-4 rounded-xl mb-5">

    <textarea rows="5" name="message" placeholder="Pesan" class="w-full border p-4 rounded-xl mb-5">
    </textarea>

<button type="submit" name="send" class="bg-pink-500 text-white px-8 py-3 rounded-xl">
Kirim
</button>

</form>
</div>
</section>

<!-- FOOTER -->
<footer class="bg-white py-6 border-t">
<div class="text-center text-gray-500">

© 2026 Portfolio Website - Zana Anjalya

</div>
</footer>

</body>
</html>