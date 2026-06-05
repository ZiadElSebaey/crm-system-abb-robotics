<?php
if (isset($_GET['password'])) {
    $password = $_GET['password'];
    $hash = password_hash($password, PASSWORD_DEFAULT);
    echo "<strong>Plain password:</strong> " . htmlspecialchars($password) . "<br>";
    echo "<strong>Hashed for MySQL:</strong><br><textarea style='width:400px; height:40px;'>$hash</textarea>";
} else {
    ?>
    <form>
        <label>Enter password to hash:</label><br>
        <input type="text" name="password" required>
        <button type="submit">Hash</button>
    </form>
    <?php
}
?>
