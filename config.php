<?php
$host = 'localhost';
$db   = 'slot_uang_asli';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    throw new PDOException($e->getMessage(), (int)$e->getCode());
}

session_start();

// Global Game Data (Moved here so play.php can access it)
$games = [
    ['name' => 'Gates Of Pyroth', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/GatesofPyroth.webp', 'link' => 'https://nagaimam.xyz/pragmaticplay/gatesofpyroth'],
    ['name' => 'Fortune Of Olympus', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/FortuneofOlympus.webp', 'link' => 'https://nagaimam.xyz/pragmaticplay/fortuneofolympus'],
    ['name' => 'Sweet Craze', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/SweetCraze.webp', 'link' => 'https://nagaimam.xyz/pragmaticplay/sweetcraze'],
    ['name' => 'Bloody Dawn', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/BloodyDawn.webp', 'link' => 'https://nagaimam.xyz/pragmaticplay/bloodydawn'],
    ['name' => 'Starlight Archer 1000', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/StarlightArcher1000.webp', 'link' => 'https://nagaimam.xyz/pragmaticplay/starlightarcher1000'],
    ['name' => 'Wisdom Of Athena 1000 Xmas', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/WisdomofAthena1000Xmas.webp', 'link' => 'https://nagaimam.xyz/pragmaticplay/wisdomofathena1000xmas'],
    ['name' => 'Gates Of Gatot Kaca Super Scatter', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/GatesofGatotKacaSuperScatter.webp', 'link' => 'https://nagaimam.xyz/pragmaticplay/gatesofgatotkacasuperscatter'],
    ['name' => 'Zeus vs Typhon', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/ZeusvsTyphon.webp', 'link' => 'https://nagaimam.xyz/pragmaticplay/zeusvstyphon'],
    ['name' => 'Starlight Princess Super Scatter', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/StarlightPrincessSuperScatter.webp', 'link' => 'https://nagaimam.xyz/pragmaticplay/starlightprincesssuperscatter'],
    ['name' => 'Gates Of Olympus Super Scatter', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/vs20olympgold.png', 'link' => 'https://nagaimam.xyz/pragmaticplay/gatesofolympussuperscatter'],
    ['name' => 'Sweet Bonanza Super Scatter', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/SweetBonanzaSuperScatter.webp', 'link' => 'https://nagaimam.xyz/pragmaticplay/sweetbonanzasuperscatter'],
    ['name' => 'Spaceman', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/spaceman.jpg', 'link' => 'https://nagaimam.xyz/pragmaticplay/spaceman'],
    ['name' => 'Mahjong Wins 3', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/MahjongWins3BlackScatter.jpg', 'link' => 'https://nagaimam.xyz/pragmaticplay/mahjongwins3blackscatter'],
    ['name' => 'Sweet Bonanza 1000', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/vs20fruitswx.png', 'link' => 'https://nagaimam.xyz/pragmaticplay/sweetbonanza1000'],
    ['name' => 'Gates Of Olympus', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/vs20olympgate.png', 'link' => 'https://nagaimam.xyz/pragmaticplay/gatesofolympus'],
    ['name' => 'Sugar Rush 1000', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/vs20sugarrushx.png', 'link' => 'https://nagaimam.xyz/pragmaticplay/sugarrush1000'],
    ['name' => 'Starlight Princess', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/Starlight-Princess.jpg', 'link' => 'https://nagaimam.xyz/pragmaticplay/starlightprincess'],
    ['name' => 'Starlight Princess 1000', 'img' => 'https://pixel.gambar-lp.com/game-demo/pragmaticplay/StarlightPrincess1000.jpg', 'link' => 'https://nagaimam.xyz/pragmaticplay/starlightprincess1000'],
    ['name' => 'Mahjong Ways', 'img' => 'https://pixel.gambar-lp.com/game-demo/pgsoft/MahjongWays.jpg', 'link' => 'https://nagaimam.xyz/pgsoft/mahjongways'],
    ['name' => 'Mahjong Ways 2', 'img' => 'https://pixel.gambar-lp.com/game-demo/pgsoft/MahjongWays2.jpg', 'link' => 'https://nagaimam.xyz/pgsoft/mahjongways2'],
    ['name' => 'Wild Bounty Showdown', 'img' => 'https://pixel.gambar-lp.com/game-demo/pgsoft/WildBountyShowdown.jpg', 'link' => 'https://nagaimam.xyz/pgsoft/wildbountyshowdown'],
    ['name' => 'Lucky Neko', 'img' => 'https://pixel.gambar-lp.com/game-demo/pgsoft/LuckyNeko.jpg', 'link' => 'https://nagaimam.xyz/pgsoft/luckyneko'],
    ['name' => 'Wild Bandito', 'img' => 'https://pixel.gambar-lp.com/game-demo/pgsoft/WildBandito.jpg', 'link' => 'https://nagaimam.xyz/pgsoft/wildbandito'],
    ['name' => 'Treasures of Aztec', 'img' => 'https://pixel.gambar-lp.com/game-demo/pgsoft/TreasureOfAztec.jpg', 'link' => 'https://nagaimam.xyz/pgsoft/treasuresofaztec'],
    ['name' => 'Caishen Wins', 'img' => 'https://pixel.gambar-lp.com/game-demo/pgsoft/CaishenWins.jpg', 'link' => 'https://nagaimam.xyz/pgsoft/caishenwins'],
    ['name' => 'Ways of the Qilin', 'img' => 'https://pixel.gambar-lp.com/game-demo/pgsoft/WaysOfQilin.jpg', 'link' => 'https://nagaimam.xyz/pgsoft/waysoftheqilin']
];
?>