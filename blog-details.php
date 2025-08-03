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
            <div class="sub-nav ">
                <ul>
                    
                    <li><a href="index.php">Home</a></li>
                    <li><a href="blog.php">Blogs</a></li>
                    <li><a href="#"><?= get_category($_GET['cat_id'], 'text') ?></a> / <?= $blog['title'] ?></li>
                    </ul>
            </div>
        </div>
    </div>
</div>
</div>




<div class="container">
    <div class="row">
        <div class="col-9">
            <div class="blog-details text-center">
                <h2 class="blog-title mb-3"><?= $blog['title'] ?></h2>
                <img src="<?= BASE_URL.website_image($blog['image']) ?>" style="margin: 0px auto; display: block;" class="img-fluid mb-3">
                <span class="auhtor"><?= added_by($blog['added_by']) ?></span> - <span class="publish_date"><?= blog_date($blog['created_at']) ?></span>
                <div class="mt-4">
                    <?= html_entity_decode($blog['description']) ?>
                </div>
            </div>
               
        </div>
        <div class="col-3 ">
            <h4>Related posts</h4>
                <?php                    
                    $blog = show_blog($_GET['cat_id'],5, $_GET['blog_id']);
                    if($blog){
                        foreach($blog as $b){
                        ?>
                            <div class="box">
                                <a class="text-decoration-none text-dark" href="<?= BASE_URL ?>blog-details.php?blog_id=<?= $b['id'] ?>&cat_id=1" target="_blank">
                                    <div class="image" style="position: relative; background-image: url('<?= BASE_URL.website_image($b['image']) ?>'); background-size: cover; min-height: 250px;">
                                            <div style="position: absolute; bottom: 10px; padding: 10px; color: #fff;">
                                                <span class="category"><?= get_category($b['category'], "bg-danger") ?></span>
                                            </div>
                                    </div>
                                    <div class="mb-4">
                                        <h6 class="blog-title mt-2 mb-0"><?= $b['title'] ?></h6>
                                        <span class="auhtor" style="font-size: 12px;"><?= added_by($b['added_by']) ?></span> - <span style="font-size: 12px;" class="publish_date"><?= blog_date($b['created_at']) ?></span>
                                    </div>
                                </a>
                            </div>
                        
                        <?php
                        }
                    } else {
                        echo "No related post";
                    }
                ?>
        </div>
    </div>
</div>




<?php include_once 'footer.php'; ?>