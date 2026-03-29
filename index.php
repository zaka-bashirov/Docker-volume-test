<?php
$host = 'db'; $user = 'user'; $pass = 'pass'; $db = 'test_db';
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) die("Bağlantı xətası: " . $conn->connect_error);

// Cədvəl yoxdursa yarat
$conn->query("CREATE TABLE IF NOT EXISTS qeydler (id INT AUTO_INCREMENT PRIMARY KEY, mesaj VARCHAR(255))");

// Mesaj əlavə et
if (isset($_GET['mesaj'])) {
    $m = $_GET['mesaj'];
    $conn->query("INSERT INTO qeydler (mesaj) VALUES ('$m')");
}

// Qeydləri göstər
$result = $conn->query("SELECT * FROM qeydler");
while($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id'] . " - Mesaj: " . $row['mesaj'] . "<br>";
}
?>
<form>
  <input type="text" name="mesaj">
  <button type="submit">Göndər</button>
</form>
