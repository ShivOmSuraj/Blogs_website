<?php 
include_once("../includes/db_include.php");

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    if($username == '' || $password == ''){
        echo "* fields are required";
    } else {
        $query = "SELECT * FROM login WHERE username='".$username."' AND password='".md5($password)."' AND status='1'";
        $check_user = mysqli_query($conn, $query); 
        if(mysqli_num_rows($check_user) > 0){
            $data = mysqli_fetch_assoc($check_user);
            $_SESSION['user_id'] = $data['user_id'];
            $_SESSION['user_name'] = $data['name'];
            $_SESSION['role'] = $data['role'];
            header('Location: dashboard.php'); die();
        } else {
            echo "Invalid username or passowrd";
        }
    }
}

if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css"  href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css"  href="assets/css/style.css">
    <script type="text/javascript" src="assests/js/jquery-3.7.1.min.js"></script>
    <title>Login</title>
</head>
<body>
    <div class="container mt-3">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4 login">
                    <h4 class="text-center mb-4">Login</h4>
                    <div class="login-form shadow p-3 mb-5 bg-body rounded">
                        <form method="POST">
                            <div class="form-group">
                                <label >Username <span class="text-danger">*</span></label>
                                <input type="text" name="username" required placeholder="Username" class="form-control">
                            </div>
                            <div class="form-group mt-3">
                                <label >Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" required placeholder="******" class="form-control">
                            </div>
                            <div class="form-group mt-3"></div>
                            <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
                            </div>
                        </form>
                    </div>     
            </div>
        </div>
    </div>
    <script type="text/javascript" src="assests/js/popper.min.js"></script>
    <script type="text/javascript" src="assests/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>