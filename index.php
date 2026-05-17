<?php session_start(); 
$error="";
if(isset($_SESSION['error'])){
    $error=$_SESSION['error'];
    unset($_SESSION['error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/admin.css?v=<?php echo time(); ?>">
    <title>Student Result</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        .login-card h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 2rem;
            font-weight: 600;
        }
        .error {
            color: #dc3545;
            background: #f8d7da;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 15px;
            display: <?php echo empty($error) ? 'none' : 'block'; ?>;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Exam Result</h2>
        <div class="error"><?php echo htmlspecialchars($error);?></div>
        <form action="includes/insert.php" method="post">
            <div class="input-group">
                <input type="text" name="firstName" id="firstName" placeholder="First Name" required>
            </div>
            <div class="input-group">
                <input type="text" name="admissionNo" id="admissionNo" placeholder="Admission Number" required>
            </div>
            <div class="input-group" style="margin-bottom: 0;">
                <input type="submit" name="examResult" id="examResult" value="Check Result" class="btn">
            </div>
        </form>
    </div>

    <div class="site-footer fixed-bottom">
        &copy; <?php echo date("Y"); ?> Yeroman Diriba. All rights reserved. | Contact: <a href="mailto:yeritti2017@gmail.com">yeritti2017@gmail.com</a>
    </div>
</body>
</html>
