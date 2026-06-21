<?php
require_once 'connect.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id === false || $id === null || !korisnik_prijavljen()) {
    header('Location: login.php');
    exit;
}

// Provjera da je javni članak stvarno dostupan za lajk.
$stmt = mysqli_prepare($dbc, 'SELECT id FROM articles WHERE id = ? AND arhiva = 0 LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$rezultat = mysqli_stmt_get_result($stmt);
$clanakPostoji = mysqli_fetch_assoc($rezultat);
mysqli_stmt_close($stmt);

if (!$clanakPostoji) {
    header('Location: index.php');
    exit;
}

$korisnikId = (int) $_SESSION['user_id'];
$stmt = mysqli_prepare($dbc, 'SELECT article_id FROM article_likes WHERE article_id = ? AND user_id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'ii', $id, $korisnikId);
mysqli_stmt_execute($stmt);
$rezultat = mysqli_stmt_get_result($stmt);
$vecLajkano = mysqli_fetch_assoc($rezultat);
mysqli_stmt_close($stmt);

if ($vecLajkano) {
    // Ako lajk postoji, uklanja se; inače se dodaje.
    $stmt = mysqli_prepare($dbc, 'DELETE FROM article_likes WHERE article_id = ? AND user_id = ?');
} else {
    $stmt = mysqli_prepare($dbc, 'INSERT INTO article_likes (article_id, user_id) VALUES (?, ?)');
}

mysqli_stmt_bind_param($stmt, 'ii', $id, $korisnikId);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
mysqli_close($dbc);

header('Location: clanak.php?id=' . $id);
exit;
?>