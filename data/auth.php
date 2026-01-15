<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // في المشاريع الحقيقية نستخدم password_verify

    // البحث عن المستخدم (كلمة المرور في قاعدة البيانات مخزنة بـ md5 بناءً على كود الـ SQL السابق)
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '".md5($password)."' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // تخزين بيانات المستخدم في الجلسة
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        
        header("Location: ../views/index.php");
    } else {
        header("Location: ../views/login.php?error=1");
    }
}
?>