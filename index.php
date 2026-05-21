<?php
session_start();
include "config/db.php";

if(isset($_SESSION['user'])) {
    header("Location: pages/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cricket ODI Manager - Login</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="login-page">
        <div class="login-left">
            <div style="background: rgba(0,0,0,0.7); padding: 30px; border-radius: 10px;">
                <h1 style="color: #11f72fff; font-size: 36px; margin-bottom: 20px;">Cricket ODI Manager</h1>
                <p style="color: #fff; margin-bottom: 30px; font-size: 18px;">Professional cricket match management system for ODI tournaments</p>
                <div class="player-images">
                    <?php
                    $cricketImages = [
                        'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?w=800&q=80',
                        'https://cdn.britannica.com/94/261794-050-C392CD48/grant-elliott-of-new-zealand-during-the-icc-cricket-world-cup-match-between-south-africa-and-new-zealand-march-24-2015.jpg',
                        'https://startuppakistan.com.pk/wp-content/uploads/2025/12/images-2025-12-09T113021.622.jpeg',
                        'https://media.istockphoto.com/id/177427917/photo/close-up-of-red-cricket-ball-and-bat-sitting-on-grass.jpg?s=612x612&w=0&k=20&c=DcorerbBUeDNTfld3OclgHxCty4jih2yDCzipffX6zw='
                    ];
                    foreach ($cricketImages as $img) {
                        echo '<img src="'.$img.'" alt="Cricket Player" class="player-img">';
                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="login-right">
            <div class="login-box">
                <h2 class="login-title">Admin Login</h2>
                <form method="POST" action="auth/login.php" class="login-form">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" value="admin" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" value="admin123" required>
                    </div>
                    <button type="submit" class="login-btn">Login</button>
                </form>
                <div class="login-info">
                    Demo: admin / admin123
                </div>
            </div>
        </div>
    </div>
</body>
</html>