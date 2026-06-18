<?php
session_start(); // 

$open_conn = 1;
require('connection.php');

if (isset($_POST['email_account']) && isset($_POST['password_account'])) {

    $email_account = mysqli_real_escape_string($conn, $_POST['email_account']);
    $password_from_form = $_POST['password_account'];

    $query_check_account = "SELECT * FROM account WHERE email_account = '$email_account'";
    $call_back_check_account = mysqli_query($conn, $query_check_account);

    if (mysqli_num_rows($call_back_check_account) == 1) {

        $result_check_account = mysqli_fetch_assoc($call_back_check_account);

        $hash = $result_check_account['password_account'];
        $salt = $result_check_account['salt_account'];
        $password_combined = $password_from_form . $salt;

        if (password_verify($password_combined, $hash)) {

            // ✅ SET SESSION
            $_SESSION['account_id']   = $result_check_account['account_id'];
            $_SESSION['email']        = $result_check_account['email_account'];
            $_SESSION['role']         = $result_check_account['role_account']; // admin | member
            $_SESSION['login']        = true;

            // ✅ redirect ตาม role
            if ($_SESSION['role'] === 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: index.php');
            }
            exit();

        } else {
            header('Location: form_login.php?error=wrong_password');
            exit();
        }

    } else {
        header('Location: form_login.php?error=no_user');
        exit();
    }

} else {
    header('Location: form_login.php');
    exit();
}
?>