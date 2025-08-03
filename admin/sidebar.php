<ul>
    <li><a href="<?= ADMIN_BASE_URL ?>dashboard.php">Dashboard</a></li>
    <li><a href="<?= ADMIN_BASE_URL ?>blogs.php">Blogs</a></li>
    <?php if($_SESSION['role'] == 1){ ?>
        <li><a href="<?= ADMIN_BASE_URL ?>category.php">Category</a></li>
        <li><a href="<?= ADMIN_BASE_URL ?>tags.php">Tags</a></li>
        <li><a href="<?= ADMIN_BASE_URL ?>users.php">Users</a></li>
        <li><a href="<?= ADMIN_BASE_URL ?>enquiry.php">Enquiry</a></li>
    <?php } ?>
</ul>