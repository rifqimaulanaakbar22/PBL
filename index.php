<?php
include 'config/db_config.php';
include 'layout/header.php';
$page = $_GET['page'] ?? 'dashboard';
?>

<div id="dashboardTab" class="">
    <?php include 'pages/dashboard.php'; ?>
</div>

<?php include 'layout/footer.php'; ?>
