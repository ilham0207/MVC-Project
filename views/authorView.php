<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Author Buku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="assets/xampp.png">
    <style>
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-card {
            animation: fadeSlideUp 0.7s ease forwards;
        }
    </style>
</head>
<body class="font-sans bg-gradient-to-br from-sky-300 via-blue-400 to-cyan-500 min-h-screen">

    <!-- Navbar -->
<nav class="bg-white/20 backdrop-blur-md shadow-lg border-b border-white/30">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
        <a href="index.php?route=genres" class="text-white font-bold text-xl drop-shadow">
            MVC Booksales
        </a>
        <div class="space-x-6">
            <a href="index.php?route=genres" class="text-white font-semibold hover:underline">Genre Buku</a>
            <a href="index.php?route=authors" class="text-gray-100 hover:underline">Author</a>
        </div>
    </div>
</nav>



    <!-- Container -->
    <div class="max-w-6xl mx-auto mt-10 bg-white/20 backdrop-blur-md shadow-xl rounded-2xl p-8 border border-white/30">
        <h1 class="text-4xl font-bold text-center text-white drop-shadow mb-6">✍️Daftar Penulis Buku</h1>

        <!-- Search + Sort -->
        <div class="flex flex-col md:flex-row justify-between items-center gap-3 mb-6">
            <input type="text" id="searchAuthor" placeholder="Cari nama author..."
                class="w-full md:w-1/2 px-4 py-2 border rounded-lg shadow focus:outline-none focus:ring-2 focus:ring-sky-300">

            <div class="flex gap-2">
                <button id="sortAZ" class="bg-sky-500/70 text-white px-4 py-2 rounded-lg hover:bg-sky-600 transition">Urutkan A–Z</button>
                <button id="sortZA" class="bg-sky-500/70 text-white px-4 py-2 rounded-lg hover:bg-sky-600 transition">Urutkan Z–A</button>
            </div>
        </div>

        <!-- Card Grid -->
        <div id="authorList" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php 
            $colors = [
                'from-sky-400 to-blue-500',
                'from-cyan-400 to-sky-500',
                'from-blue-400 to-indigo-400',
                'from-teal-400 to-cyan-500',
                'from-indigo-400 to-sky-500'
            ];
            $i = 0;
            foreach ($authors as $author): 
                $color = $colors[$i % count($colors)];
                $i++;
            ?>
                <div class="author-card bg-gradient-to-br <?= $color ?> text-white p-5 rounded-xl shadow-lg transform transition duration-300 hover:scale-105 opacity-0">
                    <h2 class="text-lg font-semibold mb-2"><?= $author['name'] ?></h2>
                    <p class="text-sm opacity-90">ID: <?= $author['id'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-8">
            <a href="index.php?route=genres"
               class="inline-block bg-sky-500/70 text-white px-6 py-2 rounded-lg hover:bg-sky-600 transition">
               Lihat Daftar Genre
            </a>
        </div>
    </div>

    <!-- Script -->
    <script>
        const authorList = document.getElementById('authorList');
        const searchInput = document.getElementById('searchAuthor');
        const sortAZ = document.getElementById('sortAZ');
        const sortZA = document.getElementById('sortZA');

        function animateCards() {
            const cards = document.querySelectorAll('.author-card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('animate-card');
                    card.style.opacity = 1;
                }, index * 100);
            });
        }

        function filterAuthors() {
            const filter = searchInput.value.toLowerCase();
            const cards = document.querySelectorAll('.author-card');
            cards.forEach(card => {
                const name = card.querySelector('h2').textContent.toLowerCase();
                card.style.display = name.includes(filter) ? '' : 'none';
            });
        }

        function sortAuthors(ascending = true) {
            const cards = Array.from(document.querySelectorAll('.author-card'));
            cards.sort((a, b) => {
                const nameA = a.querySelector('h2').textContent.toLowerCase();
                const nameB = b.querySelector('h2').textContent.toLowerCase();
                return ascending ? nameA.localeCompare(nameB) : nameB.localeCompare(nameA);
            });
            authorList.innerHTML = '';
            cards.forEach(card => {
                card.style.opacity = 0;
                authorList.appendChild(card);
            });
            animateCards();
        }

        searchInput.addEventListener('keyup', filterAuthors);
        sortAZ.addEventListener('click', () => sortAuthors(true));
        sortZA.addEventListener('click', () => sortAuthors(false));

        window.onload = animateCards;
    </script>

</body>
</html>
