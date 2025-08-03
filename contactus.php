<?php 
    include_once 'header.php';

    
    if (isset($_POST['contactus'])) {
    $name = input($_POST['name']);
    $email = input($_POST['email']);
    $enquiry = input($_POST['enquiry']);
    
    $query = "INSERT INTO contactus SET name='".$name."',email='".$email."',enquiry='".$enquiry."'";
    mysqli_query($conn, $query);
    $last_id = mysqli_insert_id($conn);
        if($last_id > 0){
            $_SESSION['type'] = 1;
            $_SESSION['message'] = "Contact successfully";
        } else {
            $_SESSION['type'] = 2;
            $_SESSION['message'] = "Contact not success.";
        }

        header("Location: contactus.php");
        exit();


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
                    <li><a href="contactus.php">Contact Us</a></li>
                    </ul>
            </div>
        </div>
    </div>
</div>
</div>





    <div class="container mt-3">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4 contactus">
                    <h4 class="text-center mb-4">Contact Us</h4>
                    <div class="contactus-form shadow p-3 mb-5 bg-body rounded">
                        <?php
                            if(isset($_SESSION['type']) && $_SESSION['type'] != ''){
                                ?>
                                <div class="alert alert-<?= $_SESSION['type']==1?'success':'danger' ?>"><?= $_SESSION['message'] ?></div>
                                <?php
                            }
                        ?>
                        <form method="POST">
                            <div class="form-group">
                                <label >Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" required placeholder="Name" class="form-control">
                            </div>
                            <div class="form-group mt-3">
                                <label >Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" required placeholder="abc@gmail.com" class="form-control">
                            </div>
                            <div class="form-group mt-3">
                                <label >Comments <span class="text-danger">*</span></label>
                            <input type="text" name="enquiry" required placeholder="Comments" class="form-control">
                            </div>
                            <div class="form-group mt-3"></div>
                            <button type="submit" name="contactus" class="btn btn-primary w-100">SEND</button>
                            </div>
                        </form>
                    </div>     
            </div>
        </div>
    </div>
    
</body>


<?php include_once 'footer.php'; ?>