<?php
session_start();
include "db.php";
include "allheader.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$name = $_SESSION['user_name'];
?>
<div class="container">
    <h2>Welcome, <?= htmlspecialchars($name) ?>!</h2>
    <p>Use the menu above to manage your blog posts and categories.</p>
</div>
</body>
</html>
