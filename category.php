<?php
    include_once 'header.php';
     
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
                        <li><a href="#">Category</a></li>
                        <li><a href="#"><?= get_category($_GET['cat_id'], 'text') ?></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="container col-12 mt-5">
        <div class="row">
            <h2 class="text-center mb-4">Category</h2>
                <?php                    
                    $blog = show_blog($_GET['cat_id']);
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