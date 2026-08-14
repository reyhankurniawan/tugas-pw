<?php
// ============================================
// FILE: logout.php
// FUNGSI: Menghapus session dan logout
// ============================================

session_start();
session_destroy();
header('Location: index.php');
exit();
?>