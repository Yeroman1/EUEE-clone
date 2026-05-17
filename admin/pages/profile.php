<?php
            session_start();
            include('../../includes/connect.php');            
            $email=$_SESSION['email'];
            $sqlResult="SELECT * From admin where email='$email'";
            $resultResult=$conn->query($sqlResult);
            $info=$resultResult->fetch_assoc();   
            
?>
<h1>Admin Profile</h1>

        <h2><?php echo "<div>"."Full Name: ". $info['fullName'] ."</div" ?> </h2>
    
        <h2><?php echo "<div>" ."Email: ". $info['email'] ."</div" ?> </h2>