<?php
$open_connect = 1;
require('connection.php');

if(isset($_POST['username_account']) && isset($_POST['email_account']) && isset($_POST['password_account1']) && isset($_POST['password_account2'])){
    // แก้ไขตัวสะกดจาก username_accouint เป็น username_account (เอาตัว i ออก)
    $username_account = htmlspecialchars(mysqli_real_escape_string($conn, $_POST['username_account']));
    $email_account = htmlspecialchars(mysqli_real_escape_string($conn, $_POST['email_account']));
    $password_account1 = $_POST['password_account1'];
    $password_account2 = $_POST['password_account2'];

    // ตอนนี้ $username_account จะมีค่าแล้ว ไม่ติด empty อีกต่อไป
    if(empty($username_account) || empty($email_account) || empty($password_account1) || empty($password_account2)){
        die(header('Location: form_register.php?error=empty_fields'));
    } elseif($password_account1 !== $password_account2) {
        die(header('Location: form_register.php?error=password_not_match'));
    } else {
        $query_check_email_account = "SELECT email_account FROM account WHERE email_account ='$email_account'";
        $call_back_query_check_email_account = mysqli_query($conn, $query_check_email_account);
        
        if(mysqli_num_rows($call_back_query_check_email_account) > 0 ){
            die(header('Location: form_register.php?error=email_exists'));
        } else {
            $salt_account = bin2hex(random_bytes(16)); 
            $password_combined = $password_account1 . $salt_account;
            $password_hashed = password_hash($password_combined, PASSWORD_DEFAULT);
            
            // ตรวจสอบชื่อ Column ในวงเล็บแรกให้ตรงกับในฐานข้อมูล (ปกติมักจะไม่มีตัว i)
            $query_create_account = "INSERT INTO account (username_account, email_account, password_account, salt_account, role_account, image_account) 
                                     VALUES ('$username_account', '$email_account', '$password_hashed', '$salt_account', 'member', 'default_images_account.jpg')";
            
            $call_back_create_account = mysqli_query($conn, $query_create_account);
            
            if($call_back_create_account){
                header('Location: form_login.php?success=registered');
                exit();
            } else {
                // หากยังสมัครไม่ได้ จะแสดงข้อความ Error จาก MySQL ออกมาตรงๆ เพื่อให้รู้สาเหตุ
                echo "MySQL Error: " . mysqli_error($conn); 
                exit();
            }
        }
    }
} else {
    die(header('Location: form_register.php?error=isset_failed'));
}
?>