

<nav  class="header navbar navbar-expand-lg " style="background-color: #deded5;">
        <div class="container-fluid "  style="background-color: #deded5;">
            <div class="container col-3 ">
                <a class="navbar-brand" href="index.php">LOGO</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
            </div>
            <div class="container col-6">
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item h5">
                            <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                        </li>
                        <li class="nav-item h5">
                            <a class="nav-link" href="aboutus.php">About Us</a>
                        </li>
                        <li class="nav-item dropdown h5">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Category 
                            </a>
                            <ul class="dropdown-menu">
                                <?php
                                    
                                    $sql = "SELECT * FROM blogcategory WHERE status='1' ORDER BY id DESC";
                                    $data = mysqli_query($conn, $sql);
                                    if(mysqli_num_rows($data) > 0){
                                        while($row = mysqli_fetch_assoc($data)){
                                            ?>
                                                <li class="mt-1"><a class="dropdown-item" href="category.php?cat_id=<?= $row['id'] ?>"><?= get_category($row['id'],'text') ?></a></li>
                                            <?php
                                        }
                                    }
                                ?>
                            </ul>
                        </li>
                        <li class="nav-item dropdown h5">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Tags 
                            </a>
                            <ul class="dropdown-menu">
                                <?php
                                    
                                    $sql = "SELECT * FROM tags WHERE status='1' ORDER BY id DESC";
                                    $data = mysqli_query($conn, $sql);
                                    if(mysqli_num_rows($data) > 0){
                                        while($row = mysqli_fetch_assoc($data)){
                                            ?>
                                                <li class="mt-1"><a class="dropdown-item" href="tags.php?tag_id=<?= $row['id'] ?>"><?= get_tags($row['id'],'text') ?></a></li>
                                            <?php
                                        }
                                    }
                                ?>
                            </ul>
                        </li>
                        <li class="nav-item h5">
                            <a class="nav-link" href="blog.php">Blogs</a>
                        </li>                                
                        <li class="nav-item h5">
                            <a class="nav-link" href="contactus.php">Contact Us</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="container col-3 ">
                <form class="d-flex" action="search.php" role="search" method="GET">
                    <input class="form-control me-2 " name="keyword" type="search" placeholder="Search" aria-label="Search"/>
                    <button class="btn btn-primary "  type="submit">Search</button>
                </form>
            </div>
        <div>    
    </nav>