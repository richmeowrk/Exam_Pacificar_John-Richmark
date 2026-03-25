<?php
session_start();
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

$anime_titles = [
    "Kimetsu no yaiba Season 5",
    "Chainsaw Man Season 1",
    "Jojo's Bizzare Adventure Steel Ball run Part 7",
    "Initial D Season 1",
    "Ranking of Kings",
    "Kakegurui Season 3",
    "Hunter X Hunter Season 4",
    "The Secret World of Arrietty",
];

$anime_images = [
    "demonslayer.jpg",
    "csmdenji.jpg",
    "jjba.jpg",
    "ini d.jpg",
    "boji.jpg",
    "kake.jpg",
    "hxh.jpg",
    "arriety.jpg",
];

$anime_eps = [2, 3, 1, 3, 12, 7, 2, 5];

$anime_desc = [
    "Demon Slayer: Kimetsu no Yaiba (Kimetsu no Yaiba) is a popular anime about a kind-hearted boy named Tanjiro Kamado who becomes a demon slayer after his family is slaughtered by demons and his sister Nezuko Kamado is turned into one.",
    "Chainsaw Man is a dark action anime about a poor teenager named Denji who merges with his pet devil Pochita and gains the ability to transform parts of his body into chainsaws.",
    "JoJo's Bizarre Adventure Part 7: Steel Ball Run is the seventh part of the JoJo’s Bizarre Adventure series, set in an alternate universe. It follows Johnny Joestar, a former jockey who joins a cross-country horse race across America called the Steel Ball Run. Along the way, he teams up with the mysterious Gyro Zeppeli, who uses a unique fighting technique involving spinning steel balls.",
    "Initial D is a street racing anime about Takumi Fujiwara, a quiet high school student who unknowingly becomes an incredible driver through years of delivering tofu for his dad on mountain roads.",
    "Despite this, Bojji dreams of becoming a great king. With the help of his loyal friend Kage, he sets out on a journey to grow stronger and prove his worth. The story focuses on courage, kindness, and overcoming hardships, and is known for its emotional storytelling and unique art style.,",
    "Kakegurui is a psychological anime set in a prestigious school where students’ social status is determined by gambling skills. The story follows Yumeko Jabami, a mysterious transfer student who loves high-risk gambling not for money, but for the thrill itself. As she challenges top players, she disrupts the school’s strict hierarchy and exposes the darker side of its system.",
    "Hunter x Hunter is an adventure anime about a young boy named Gon Freecss who sets out to become a Hunter—an elite explorer with access to dangerous missions and hidden treasures—in order to find his long-lost father. Along the way, Gon befriends skilled companions like Killua Zoldyck, Kurapika, and Leorio Paradinight. Together, they face deadly exams, powerful enemies, and complex challenges. The series is known for its deep storytelling, smart battles, and unique power system called Nen.",
    "The Secret World of Arrietty is a gentle fantasy film about a tiny girl named Arrietty who lives secretly beneath the floorboards of a human house. She belongs to a family of “Borrowers,” who survive by quietly taking small items from humans. When Arrietty is discovered by a human boy, an unexpected friendship forms, but it also puts her family at risk of being exposed.",
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>HOMEPAGE</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <div class="video-bg-wrapper">
        <video class="video-bg" src="mikudance.mp4" autoplay muted loop playsinline></video>
        <div class="video-overlay"></div>


        <nav class="navbar">
            <a href="index.php" class="navbar-brand">
                <img
                    class="navbar-logo"
                    src="Pochita.jpg"
                    onerror="this.style.background='#e87c1e';this.src='';"
                    alt="Logo" />
                <span class="navbar-title">ANIFLIX
                </span>
            </a>
            <div class="navbar-actions">
                <span style="color:#aaa;font-size:.9rem;margin-right:8px;">
                    Hi, <?= htmlspecialchars($_SESSION['registered_name'] ?? 'User') ?>
                </span>

                <a href="logout.php" class="btn-outline btn-logout">Logout</a>
            </div>
        </nav>

        
        <main class="homepage-main">
            <h2>Latest Release</h2>

            <div class="anime-grid">
                <?php for ($i = 0; $i < count($anime_titles); $i++): ?>
                    <div class="anime-card">
                        <img
                            src="<?= htmlspecialchars($anime_images[$i]) ?>"
                            alt="<?= htmlspecialchars($anime_titles[$i]) ?>"
                            onerror="this.src='https://via.placeholder.com/300x220?text=No+Image';" />
                        <div class="anime-card-body">
                            <h3><?= htmlspecialchars($anime_titles[$i]) ?></h3>
                            <p><?= htmlspecialchars($anime_desc[$i]) ?></p>
                        </div>
                        <div class="anime-card-footer">
                            <span class="anime-ep">Ep. <?= $anime_eps[$i] ?></span>
                            <a href="#" class="btn-watch">Watch &#9654;</a>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </main>

    
        <footer>
            <div>Pacificar &copy; 2026. All rights reserved.</div>
          
        </footer>
    </div>
</body>

</html>