<?php
include "../config.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
$filters = [];
$params = [];

// Optional filters
if(isset($_GET['artist'])) { $filters[] = "artist LIKE ?"; $params[] = "%".$_GET['artist']."%"; }
if(isset($_GET['genre'])) { $filters[] = "genre=?"; $params[] = $_GET['genre']; }
if(isset($_GET['album'])) { $filters[] = "album LIKE ?"; $params[] = "%".$_GET['album']."%"; }
if(isset($_GET['release_year'])) { $filters[] = "release_year=?"; $params[] = $_GET['release_year']; }

// Single song
if($id){
    $stmt = $conn->prepare("SELECT * FROM songs WHERE id=? AND is_deleted=0");
    $stmt->execute([$id]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    exit;
}

// Multiple songs with filters and pagination
$sql = "SELECT * FROM songs WHERE is_deleted=0";
if($filters) $sql .= " AND " . implode(" AND ", $filters);
$sql .= " ORDER BY created_at DESC LIMIT $limit OFFSET $offset";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
