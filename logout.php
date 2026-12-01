<?php
session_start();

if (isset($_GET['confirm']) && $_GET['confirm'] === 'true') {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

echo "<script>
if (confirm('Apakah yakin ingin log out?')) {
    window.location = 'logout.php?confirm=true';
} else {
    window.history.back();
}
</script>";
?>