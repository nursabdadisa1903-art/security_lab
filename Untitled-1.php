<?php include 'config.php'; ?>
<h2>Profile User</h2>
<?php
$id = $_GET['id'] ?? 1; // VULNERABLE IDOR
$stmt = $pdo->query("SELECT * FROM users WHERE id = $id");
$user = $stmt->fetch();

if ($user) {
    echo "ID: " . $user['id'] . "<br>";
    echo "Nama: " . htmlspecialchars($user['name']) . "<br>";
    echo "Email: " . htmlspecialchars($user['email']) . "<br>";
} else {
    echo "User tidak ditemukan";
}
?>
<p><strong>Coba:</strong> ganti ?id=2, ?id=3, dll</p>