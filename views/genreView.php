<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Genre Buku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="assets/xampp.png">
    <style>
        /* Animasi Fade + Slide */
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-card {
            animation: fadeSlideUp 0.7s ease forwards;
        }
    </style>
</head>
<body class="font-sans bg-gradient-to-br from-sky-200 via-sky-400 to-blue-500 min-h-screen">

    <!-- Navbar -->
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
    <div class="max-w-6xl mx-auto mt-10 bg-white/25 backdrop-blur-md shadow-lg rounded-2xl p-8 border border-white/40">
        <h1 class="text-4xl font-bold text-center text-white drop-shadow mb-6">📚Daftar Genre Buku</h1>

        <!-- Search + Sort -->
        <div class="flex flex-col md:flex-row justify-between items-center gap-3 mb-6">
            <input type="text" id="searchGenre" placeholder="Cari genre buku..."
                class="w-full md:w-1/2 px-4 py-2 border rounded-lg shadow focus:outline-none focus:ring-2 focus:ring-sky-300">

            <div class="flex gap-2">
                <button id="sortAZ" class="bg-sky-500/70 text-white px-4 py-2 rounded-lg hover:bg-sky-600 transition">Urutkan A–Z</button>
                <button id="sortZA" class="bg-sky-500/70 text-white px-4 py-2 rounded-lg hover:bg-sky-600 transition">Urutkan Z–A</button>
            </div>
        </div>

        <!-- Card Grid -->
        <div id="genreList" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php 
            $colors = [
                'from-sky-400 to-blue-500',
                'from-cyan-400 to-sky-500',
                'from-teal-400 to-cyan-500',
                'from-indigo-400 to-sky-500',
                'from-blue-400 to-cyan-400'
            ];
            $i = 0;
            foreach ($genres as $genre): 
                $color = $colors[$i % count($colors)];
                $i++;
            ?>
                <div class="genre-card bg-gradient-to-br <?= $color ?> text-white p-5 rounded-xl shadow-lg transform transition duration-300 hover:scale-105 opacity-0">
                    <h2 class="text-lg font-semibold mb-2"><?= $genre['name'] ?></h2>
                    <p class="text-sm opacity-90">ID: <?= $genre['id'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-8">
            <a href="index.php?route=authors"
               class="inline-block bg-sky-500/70 text-white px-6 py-2 rounded-lg hover:bg-sky-600 transition">
               Lihat Daftar Author
            </a>
        </div>
    </div>

    <!-- Script -->
    <script>
        const genreList = document.getElementById('genreList');
        const searchInput = document.getElementById('searchGenre');
        const sortAZ = document.getElementById('sortAZ');
        const sortZA = document.getElementById('sortZA');

        // Animasi muncul saat load
        function animateCards() {
            const cards = document.querySelectorAll('.genre-card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('animate-card');
                    card.style.opacity = 1;
                }, index * 100);
            });
        }

        // Filter berdasarkan pencarian
        function filterGenres() {
            const filter = searchInput.value.toLowerCase();
            const cards = document.querySelectorAll('.genre-card');
            cards.forEach(card => {
                const name = card.querySelector('h2').textContent.toLowerCase();
                card.style.display = name.includes(filter) ? '' : 'none';
            });
        }

        // Sorting
        function sortGenres(ascending = true) {
            const cards = Array.from(document.querySelectorAll('.genre-card'));
            cards.sort((a, b) => {
                const nameA = a.querySelector('h2').textContent.toLowerCase();
                const nameB = b.querySelector('h2').textContent.toLowerCase();
                return ascending ? nameA.localeCompare(nameB) : nameB.localeCompare(nameA);
            });
            genreList.innerHTML = '';
            cards.forEach(card => {
                card.style.opacity = 0;
                genreList.appendChild(card);
            });
            animateCards();
        }

        searchInput.addEventListener('keyup', filterGenres);
        sortAZ.addEventListener('click', () => sortGenres(true));
        sortZA.addEventListener('click', () => sortGenres(false));

        // Jalankan animasi saat halaman dimuat
        window.onload = animateCards;
    </script>

</body>
</html>
