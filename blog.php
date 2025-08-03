<?php
    include_once 'header.php';
    if(isset($_GET['blog_id']) && $_GET['blog_id'] > 0){
        $sql = "SELECT * FROM blog WHERE status='1' AND id='".$_GET['blog_id']."' LIMIT 1";
        $data = mysqli_query($conn, $sql);
        if(mysqli_num_rows($data) > 0){
            $blog = mysqli_fetch_all($data, MYSQLI_ASSOC)[0];
        }
    }    
?>

<?php include_once 'menu.php'; ?>

<div class="breadcrumb">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="sub-nav">
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="blog.php">Blogs</a></li>
                        </ul>
                </div>
            </div>
        </div>
    </div>
</div>



<div class="container col-12 mt-5">
        <div class="row">
            <h2 class="text-center mb-4">BLOGS</h2>
                <?php                    
                    $blog = show_blog();
                    if($blog){
                        foreach($blog as $b){
                        ?>
                        <div class="box col-3 mb-5">
                            <a class="text-decoration-none text-dark" href="<?= BASE_URL ?>blog-details.php?blog_id=<?= $b['id'] ?>&cat_id=<?= $b['category'] ?>" target="_blank">
                            <div class="image" style="position: relative; background-image: url('<?= BASE_URL.website_image($b['image']) ?>'); background-size: cover; min-height: 200px;">
                                    <div style="position: absolute; bottom: 10px; padding: 10px; color: #fff;">
                                        <span class="category"><?= get_category($b['category'], "bg-danger") ?></span>
                                    </div>
                            </div>
                            <div class="mt-3">
                                <h6 class="blog-title"><?= $b['title'] ?></h6>
                                <span class="auhtor"><?= added_by($b['added_by']) ?></span> - <span class="publish_date"><?= blog_date($b['created_at']) ?></span>
                            </div>
                            </a>

                        </div>
                        <?php
                        }
                    }
                ?>
        </div>
    </div>

<?php include_once 'footer.php'; ?>