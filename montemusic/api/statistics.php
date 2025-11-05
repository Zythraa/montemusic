<?php
include "config.php";

// Total songs
$totalSongs = $conn->query("SELECT COUNT(*) as total FROM songs WHERE is_deleted=0")->fetch(PDO::FETCH_ASSOC)['total'];

// Total users
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch(PDO::FETCH_ASSOC)['total'];

// Songs per genre
$stmtGenre = $conn->query("SELECT genre, COUNT(*) as count FROM songs WHERE is_deleted=0 GROUP BY genre");
$songsPerGenre = $stmtGenre->fetchAll(PDO::FETCH_ASSOC);

// Songs per user
$stmtUser = $conn->query("SELECT users.username, COUNT(songs.id) as count FROM songs
    LEFT JOIN users ON songs.user_id = users.id
    WHERE songs.is_deleted=0
    GROUP BY users.id");
$songsPerUser = $stmtUser->fetchAll(PDO::FETCH_ASSOC);

// Return JSON
echo json_encode([
    "total_songs" => (int)$totalSongs,
    "total_users" => (int)$totalUsers,
    "songs_per_genre" => $songsPerGenre,
    "songs_per_user" => $songsPerUser
]);
?>
