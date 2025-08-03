<?php
    function check_login(){
        if(!isset($_SESSION['user_id'])){
            header("Location: login.php");
        }
    }

    function role($role_id){
        if($role_id == 1){
            return '<span class="badge rounded-pill bg-primary">Master</span>';
        } else if($role_id == 2){
            return '<span class="badge rounded-pill bg-warning">Author</span>';
        } else {
            return 'N/A';
        }
    }

    function input($data){
        return htmlspecialchars(addslashes(trim($data)));
    }

    function get_category($cat_id = "", $bg = "bg-dark"){
        global $conn;
        $append = "";
        if($cat_id != ""){
            $append = ' AND id IN ('.$cat_id.') ';
        }
        $query = "SELECT * FROM blogcategory WHERE status='1' $append ORDER BY category ASC";
        $cat = mysqli_query($conn, $query);
        $options = "";
        if(mysqli_num_rows($cat) > 0){
            if($cat_id != ""){
                while($d = mysqli_fetch_assoc($cat)){
                    if($bg == 'text'){
                        $options .= '<span>'.$d['category'].'</span>, ';
                    } else {
                        $options .= '<span class="badge '.$bg.'">'.$d['category'].'</span> ';
                    }                    
                }
                return rtrim($options, ", ");
            } else {
                return mysqli_fetch_all($cat, MYSQLI_ASSOC);
            }
        }
    }

    function get_tags($tag_id = "", $bg = "bg-dark"){
        global $conn;
        $append = "";
        if($tag_id != ""){
            $append = ' AND id IN ('.$tag_id.') ';
        }
        $query = "SELECT * FROM tags WHERE status='1' $append ORDER BY tags ASC";
        $tag = mysqli_query($conn, $query);
        $options = "";
        if(mysqli_num_rows($tag) > 0){
            if($tag_id != ""){
                while($d = mysqli_fetch_assoc($tag)){
                     if($bg == 'text'){
                        $options .= '<span>'.$d['tags'].'</span>, ';
                    } else {
                     $options .= '<span class="badge bg-dark">'.$d['tags'].'</span> ';
                    }
                }
                return rtrim($options, ", ");
            } else {
                return mysqli_fetch_all($tag, MYSQLI_ASSOC);
            }
        }
    }

    function added_by($user_id){
        global $conn;
        $sql = "SELECT name FROM login WHERE user_id = '".$user_id."'";
        $data = mysqli_query($conn, $sql);
        if(mysqli_num_rows($data) > 0){
            return mysqli_fetch_assoc($data)['name'];            
        }
    }

    function blog_date($date){
        return date('d M, Y h:i A', strtotime($date));
    }


    function show_blog($catid = 0, $post_count = 0, $exclude = 0){
        global $conn;
        $append = "";
        $limit = "";
        if($catid > 0){
            $append .= " AND FIND_IN_SET(".$catid.", category) ";
        }

        if($post_count > 0){
            $limit .= " LIMIT ".$post_count;
        }

        if($exclude > 0){
            $append .= " AND id != '".$exclude."' ";
        }

        $sql = "SELECT * FROM blog WHERE status='1' $append ORDER BY id DESC $limit";
        $data = mysqli_query($conn, $sql);
        if(mysqli_num_rows($data) > 0){
            return mysqli_fetch_all($data, MYSQLI_ASSOC);
        }
    }

    function show_blog_tag($tag = 0, $post_count = 0, $exclude = 0){
        global $conn;
        $append = "";
        $limit = "";
        if($tag > 0){
            $append .= " AND FIND_IN_SET(".$tag.", tags) ";
        }

        if($post_count > 0){
            $limit .= " LIMIT ".$post_count;
        }

        if($exclude > 0){
            $append .= " AND id != '".$exclude."' ";
        }

        $sql = "SELECT * FROM blog WHERE status='1' $append ORDER BY id DESC $limit";
        $data = mysqli_query($conn, $sql);
        if(mysqli_num_rows($data) > 0){
            return mysqli_fetch_all($data, MYSQLI_ASSOC);
        }
    }

    function website_image($path){
        return str_replace("../","", $path);
    }
?>