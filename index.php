<?php
    include_once 'header.php';
?>

<?php include_once 'menu.php'; ?>
    <div class="">
        
    <!-- Carousel -->
        <div id="slider" class="carousel slide" data-bs-ride="carousel">

        <!-- Indicators/dots -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#slider" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#slider" data-bs-slide-to="1" class=""></button>
            <button type="button" data-bs-target="#slider" data-bs-slide-to="2" class=""></button>
        </div>

        <!-- The slideshow/carousel -->
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?= BASE_URL ?>assets/images/slide1.jpg" alt="Slide 1" class="d-block w-100">
            </div>

            <div class="carousel-item">
                <img src="<?= BASE_URL ?>assets/images/slide2.jpg" alt="Slide 2" class="d-block w-100">
            </div>
            <div class="carousel-item">
                <img src="<?= BASE_URL ?>assets/images/slide3.jpg" alt="Slide 3" class="d-block w-100">
            </div>            
        </div>

        <!-- Left and right controls/icons -->
        <button  class="  carousel-control-prev" type="button" data-bs-target="#slider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="  carousel-control-next" type="button" data-bs-target="#slider" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
        </div>    
    </div>


    <div class="container col-12  mt-5">
        <div class="row">
            <div class=" box col-6 ">   
                <?php                    
                    $blog = show_blog(1,1);
                    if($blog){
                        foreach($blog as $b){
                        ?>
                        <a href="<?= BASE_URL ?>blog-details.php?blog_id=<?= $b['id'] ?>&cat_id=1" target="_blank">
                        <div class="image" style="position: relative; background-image: url('<?= BASE_URL.website_image($b['image']) ?>'); background-size: cover; min-height: 450px;">
                            <div style="height: 100%; width: 100%; position: absolute; background-color: #00000073;">    
                                <div style="position: absolute; bottom: 10px; padding: 10px; color: #fff;">
                                    <span class="category"><?= get_category($b['category'], "bg-danger") ?></span>
                                    <h2 class="blog-title"><?= $b['title'] ?></h2>
                                    <span class="auhtor"><?= added_by($b['added_by']) ?></span> - <span class="publish_date"><?= blog_date($b['created_at']) ?></span>
                                </div>
                            </div>
                        </div>
                        </a>
                        <?php
                        }
                    }
                ?>            
            </div>
            <div class=" box col-3 ">
                <?php                    
                    $blog = show_blog(2,1);
                    if($blog){
                        foreach($blog as $b){
                        ?>
                        <a class="text-decoration-none text-dark" href="<?= BASE_URL ?>blog-details.php?blog_id=<?= $b['id'] ?>&cat_id=2" target="_blank">
                        <div class="image" style="position: relative; background-image: url('<?= BASE_URL.website_image($b['image']) ?>'); background-size: cover; min-height: 450px;">
                            <div style="height: 100%; width: 100%; position: absolute; background-color: #00000073;">    
                                <div style="position: absolute; bottom: 10px; padding: 10px; color: #fff;">
                                    <span class="category"><?= get_category($b['category'], "bg-danger") ?></span>
                                    <h4 class="blog-title"><?= $b['title'] ?></h4>
                                    <span class="auhtor"><?= added_by($b['added_by']) ?></span> - <span class="publish_date"><?= blog_date($b['created_at']) ?></span>
                                </div>
                            </div>
                        </div>
                        </a>

                        <?php
                        }
                    }
                ?>
            </div>
            <div class=" box col-3 ">
                <?php                    
                    $blog = show_blog(3,1);
                    if($blog){
                        foreach($blog as $b){
                        ?>
                        <a class="text-decoration-none text-dark" href="<?= BASE_URL ?>blog-details.php?blog_id=<?= $b['id'] ?>&cat_id=3" target="_blank">
                        <div class="image" style="position: relative; background-image: url('<?= BASE_URL.website_image($b['image']) ?>'); background-size: cover; min-height: 450px;">
                            <div style="height: 100%; width: 100%; position: absolute; background-color: #00000073;">    
                                <div style="position: absolute; bottom: 10px; padding: 10px; color: #fff;">
                                    <span class="category"><?= get_category($b['category'], "bg-danger") ?></span>
                                    <h4 class="blog-title"><?= $b['title'] ?></h4>
                                    <span class="auhtor"><?= added_by($b['added_by']) ?></span> - <span class="publish_date"><?= blog_date($b['created_at']) ?></span>
                                </div>
                            </div>
                        </div>
                        </a>

                        <?php
                        }
                    }
                ?>
            </div>
        </div>
    </div>


    <div class="container col-12 mt-5">
        <div class="row">
                <?php                    
                    $blog = show_blog(3,3);
                    if($blog){
                        foreach($blog as $b){
                        ?>
                        <div class="box col-4">
                            <a class="text-decoration-none text-dark" href="<?= BASE_URL ?>blog-details.php?blog_id=<?= $b['id'] ?>&cat_id=3" target="_blank">
                            <div class="image" style="position: relative; background-image: url('<?= BASE_URL.website_image($b['image']) ?>'); background-size: cover; min-height: 250px;">
                                    <div style="position: absolute; bottom: 10px; padding: 10px; color: #fff;">
                                        <span class="category"><?= get_category($b['category'], "bg-danger") ?></span>
                                    </div>
                            </div>
                            <div>
                                <h4 class="blog-title"><?= $b['title'] ?></h4>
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


    <div class="container col-12 mt-5">
        <div class="row">
            <div class="container col-9">  
                <div class="conatiner col-12">
                    <div class="row">
                        <div class=" box col-6">
                            <h3>Technology</h3>
                            <?php                    
                                $blog = show_blog(2,1);
                                if($blog){
                                    foreach($blog as $b){
                                    ?>
                                    <a class="text-decoration-none text-dark" href="<?= BASE_URL ?>blog-details.php?blog_id=<?= $b['id'] ?>&cat_id=2" target="_blank">
                                        <div class="image" style="position: relative; background-image: url('<?= BASE_URL.website_image($b['image']) ?>'); background-size: cover; min-height: 250px;">
                                                <div style="position: absolute; bottom: 10px; padding: 10px; color: #fff;">
                                                    <span class="category"><?= get_category($b['category'], "bg-danger") ?></span>
                                                </div>
                                        </div>
                                        <div>
                                            <h4 class="blog-title"><?= $b['title'] ?></h4>
                                            <span class="auhtor"><?= added_by($b['added_by']) ?></span> - <span class="publish_date"><?= blog_date($b['created_at']) ?></span>
                                        </div>
                                        </a>

                                    <?php
                                    }
                                }
                            ?>

                        </div>
                        <div class="box col-6">
                            <h3>Business</h3>
                            <?php                    
                                $blog = show_blog(4,1);
                                if($blog){
                                    foreach($blog as $b){
                                    ?>
                                    <a class="text-decoration-none text-dark" href="<?= BASE_URL ?>blog-details.php?blog_id=<?= $b['id'] ?>&cat_id=4" target="_blank">
                                        <div class="image" style="position: relative; background-image: url('<?= BASE_URL.website_image($b['image']) ?>'); background-size: cover; min-height: 250px;">
                                                <div style="position: absolute; bottom: 10px; padding: 10px; color: #fff;">
                                                    <span class="category"><?= get_category($b['category'], "bg-danger") ?></span>
                                                </div>
                                        </div>
                                        <div>
                                            <h4 class="blog-title"><?= $b['title'] ?></h4>
                                            <span class="auhtor"><?= added_by($b['added_by']) ?></span> - <span class="publish_date"><?= blog_date($b['created_at']) ?></span>
                                        </div>
                                    </a>
                                    <?php
                                    }
                                }
                            ?>
                        </div>
                            <?php                    
                                $blog = show_blog(0, 4);
                                if($blog){
                                    foreach($blog as $b){
                                    ?>
                                    <a class="text-decoration-none text-dark" href="<?= BASE_URL ?>blog-details.php?blog_id=<?= $b['id'] ?>&cat_id=''" target="_blank">

                                        <div class="row mt-5">
                                            <div class="box col-4">
                                                <div class="image" style="position: relative; background-image: url('<?= BASE_URL.website_image($b['image']) ?>'); background-size: cover; min-height: 250px;">
                                                        <div style="position: absolute; bottom: 10px; padding: 10px; color: #fff;">
                                                            <span class="category"><?= get_category($b['category'], "bg-danger") ?></span>
                                                        </div>
                                                </div> 
                                            </div>
                                            <div class="col-8">
                                                <div>
                                                    <h4 class="blog-title"><?= $b['title'] ?></h4>
                                                    <span class="auhtor"><?= added_by($b['added_by']) ?></span> - <span class="publish_date"><?= blog_date($b['created_at']) ?></span>
                                                </div>                                  
                                            </div>
                                        </div> 
                                    </a>
                                    <?php
                                    }
                                }    
                            ?>
                    </div>
                </div>
            </div>



            <div class=" col-3">
                <h3>Follow Us</h3>
                <?php                    
                    $blog = show_blog(3,4);
                    if($blog){
                        foreach($blog as $b){
                        ?>
                        <div class="box">
                            <a class="text-decoration-none text-dark" href="<?= BASE_URL ?>blog-details.php?blog_id=<?= $b['id'] ?>&cat_id=3" target="_blank">
                                <div class="box image" style="position: relative; background-image: url('<?= BASE_URL.website_image($b['image']) ?>'); background-size: cover; min-height: 150px;">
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
                    }
                ?>
                <h3>CATEGORY</h3>
                <ul class="list-unstyled">
                        <?php
                            
                            $sql = "SELECT *, (SELECT COUNT(*) as t FROM blog WHERE blog.status= '1' AND FIND_IN_SET(blogcategory.id, blog.category)) as total_blogs FROM blogcategory WHERE status='1' ORDER BY id DESC";
                            $data = mysqli_query($conn, $sql);
                            if(mysqli_num_rows($data) > 0){
                                while($row = mysqli_fetch_assoc($data)){
                                    if($row['total_blogs'] > 0){
                                    ?>
                                        <li class="mt-1"><a class="dropdown-item" href="category.php?cat_id=<?= $row['id'] ?>"><?= get_category($row['id'],'text') ?> <span class="badge bg-dark float-end"><?= $row['total_blogs'] ?></span></a></li>
                                    <?php
                                    }
                                }
                            }
                        ?>
                </ul>



            </div>
        </div> 
    </div>



    <div class="container col-12 mt-5">
        <div class="row">
            <h3>Latest</h3>
            <div class="box col-4">
                <?php                    
                    $blog = show_blog(1,1);
                    if($blog){
                        foreach($blog as $b){
                        ?>
                        <a class="text-decoration-none text-dark" href="<?= BASE_URL ?>blog-details.php?blog_id=<?= $b['id'] ?>&cat_id=1" target="_blank">
                            <div class="image" style="position: relative; background-image: url('<?= BASE_URL.website_image($b['image']) ?>'); background-size: cover; min-height: 250px;">
                                    <div style="position: absolute; bottom: 10px; padding: 10px; color: #fff;">
                                        <span class="category"><?= get_category($b['category'], "bg-danger") ?></span>
                                    </div>
                            </div>
                            <div>
                                <h4 class="blog-title"><?= $b['title'] ?></h4>
                                <span class="auhtor"><?= added_by($b['added_by']) ?></span> - <span class="publish_date"><?= blog_date($b['created_at']) ?></span>
                            </div>
                                                    </a>

                        <?php
                        }
                    }
                ?>

            </div>
            <div class="box col-4">
                <?php                    
                    $blog = show_blog(3,1);
                    if($blog){
                        foreach($blog as $b){
                        ?>
                        <a class="text-decoration-none text-dark" href="<?= BASE_URL ?>blog-details.php?blog_id=<?= $b['id'] ?>&cat_id=3" target="_blank">
                                <div class="image" style="position: relative; background-image: url('<?= BASE_URL.website_image($b['image']) ?>'); background-size: cover; min-height: 250px;">
                                        <div style="position: absolute; bottom: 10px; padding: 10px; color: #fff;">
                                            <span class="category"><?= get_category($b['category'], "bg-danger") ?></span>
                                        </div>
                                </div>
                                <div>
                                    <h4 class="blog-title"><?= $b['title'] ?></h4>
                                    <span class="auhtor"><?= added_by($b['added_by']) ?></span> - <span class="publish_date"><?= blog_date($b['created_at']) ?></span>
                                </div>
                                                        </a>

                        <?php
                        }
                    }
                ?>
            </div>

            <div class="box col-4">
                <?php                    
                    $blog = show_blog(2,1);
                    if($blog){
                        foreach($blog as $b){
                        ?>
                        <a class="text-decoration-none text-dark" href="<?= BASE_URL ?>blog-details.php?blog_id=<?= $b['id'] ?>&cat_id=2" target="_blank">
                            <div class="image" style="position: relative; background-image: url('<?= BASE_URL.website_image($b['image']) ?>'); background-size: cover; min-height: 250px;">
                                    <div style="position: absolute; bottom: 10px; padding: 10px; color: #fff;">
                                        <span class="category"><?= get_category($b['category'], "bg-danger") ?></span>
                                    </div>
                            </div>
                            <div>
                                <h4 class="blog-title"><?= $b['title'] ?></h4>
                                <span class="auhtor"><?= added_by($b['added_by']) ?></span> - <span class="publish_date"><?= blog_date($b['created_at']) ?></span>
                            </div>
                                                        </a>

                        <?php
                        }
                    }
                ?>
            </div>     
        </div>
    </div>


<?php
    include_once 'footer.php';
?>