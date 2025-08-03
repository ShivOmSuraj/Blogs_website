<?php
    include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-2 sidebar p-0">
            <?php include_once 'sidebar.php'; ?>
        </div>
        <div class="col-10">
            <div class="row">
            <div class="container col-12">
                <div class="row">
                    <div class="container col-3 mt-3 ">
                        <h3>CATEGORY</h3>
                            <ul class="list-unstyled">
                                    <?php
                                        
                                        $sql = "SELECT *, (SELECT COUNT(*) as t FROM blog WHERE blog.status= '1' AND FIND_IN_SET(blogcategory.id, blog.category)) as total_blogs FROM blogcategory WHERE status='1' ORDER BY id DESC";
                                        $data = mysqli_query($conn, $sql);
                                        if(mysqli_num_rows($data) > 0){
                                            while($row = mysqli_fetch_assoc($data)){
                                                if($row['total_blogs'] > 0){
                                                ?>
                                                    <li class="mt-1"><a class="dropdown-item" href="?cat_id=<?= $row['id'] ?>"><?= get_category($row['id'],'text') ?> <span class="badge bg-dark float-end"><?= $row['total_blogs'] ?></span></a></li>
                                                <?php
                                                }
                                            }
                                        }
                                    ?>
                            </ul>
                    </div>

                    <div class="container col-3 mt-3 ">
                        <h3>Tags</h3>
                            <ul class="list-unstyled">
                                    <?php
                                        
                                        $sql = "SELECT *, (SELECT COUNT(*) as t FROM blog WHERE blog.status= '1' AND FIND_IN_SET(tags.id, blog.tags)) as total_blogs FROM tags WHERE status='1' ORDER BY id DESC";
                                        $data = mysqli_query($conn, $sql);
                                        if(mysqli_num_rows($data) > 0){
                                            while($row = mysqli_fetch_assoc($data)){
                                                if($row['total_blogs'] > 0){
                                                ?>
                                                    <li class="mt-1"><a class="dropdown-item" href="?tag_id=<?= $row['id'] ?>"><?= get_tags($row['id'],'text') ?> <span class="badge bg-dark float-end"><?= $row['total_blogs'] ?></span></a></li>
                                                <?php
                                                }
                                            }
                                        }
                                    ?>
                            </ul>
                    </div>

                    <div class="container col-3 mt-3 ">
                        <h3>Posts</h3>
                            <ul class="list-unstyled">
                                    <?php
                                        
                                        $sql = "SELECT COUNT(*) as t FROM blog";
                                        $data = mysqli_query($conn, $sql);
                                        if(mysqli_num_rows($data) > 0){
                                            while($row = mysqli_fetch_assoc($data)){
                                                if( $row > 0){
                                                ?>
                                                    <li class="mt-1">Total blogs  <span class="badge bg-dark float-end"><?= $row['t'] ?></span></li>
                                                <?php
                                                }
                                            }
                                        }
                                    ?>
                            </ul>
                    </div>

                    <div class="container col-3 mt-3 ">
                        <h3>Users</h3>
                            <ul class="list-unstyled">
                                    <?php
                                        
                                        $sql = "SELECT COUNT(*) as t FROM login";
                                        $data = mysqli_query($conn, $sql);
                                        if(mysqli_num_rows($data) > 0){
                                            while($row = mysqli_fetch_assoc($data)){
                                                if( $row > 0){
                                                ?>
                                                    <li class="mt-1">Total users  <span class="badge bg-dark float-end"><?= $row['t'] ?></span></li>
                                                <?php
                                                }
                                            }
                                        }
                                    ?>
                            </ul>                        
                    </div>

                </div>
            </div>
            </div>
        </div>
    </div>
</div>
<?php
    include_once 'footer.php';
?>