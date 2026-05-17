<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="container">
        <div style="text-align: right; margin-bottom: 15px;">
            <a href="logout.php" class="btn" style="padding: 8px 15px; font-size: 14px; text-decoration: none; display: inline-block; width: auto; color: white; background: #dc3545;">Logout</a>
        </div>
        <?php
            session_start();
            include('includes/connect.php');            

            $admissionNo=$_SESSION['admissionNo'];
            $sqlResult="SELECT * From result where admissionNo='$admissionNo'";
            $resultResult=$conn->query($sqlResult);
            $score=$resultResult->fetch_assoc();   
            $total=$score['english']+$score['math']+$score['biology']+$score['chemistry']+$score['physics']+$score['sat'];
            if ($total>=300){
                $status="Passed";
            }
            else{
                $status="Failed";
            }

            $sqlStudent="SELECT * From student where admissionNo='$admissionNo'";
            $resultStudent=$conn->query($sqlStudent);
            $student=$resultStudent->fetch_assoc();
            $schoolCode=$student['schoolCode']; 
            $image="assets/images/".$student['image'];

            $sqlSchool="SELECT * From school where schoolCode='$schoolCode'";
            $resultSchool=$conn->query($sqlSchool);
            $school=$resultSchool->fetch_assoc();
            echo "<div class='profile'>";
            echo "<div class='pp'>";
            echo "<img src='$image'>";
            echo "</div>";

            echo "<div id='sas'>";
            echo $student['firstName']." ".$student['middleName']." ".$student['lastName'];
            echo "<br>" . "<span id='school'>".$school['schoolName'];
            echo "</span>";
            echo "</div>";
            
            echo "<table border-buttom='1' class='infoTable'><tr><th>Admission Number:</th>";
            echo "<td>" . $student['admissionNo'] . "</td>";
            echo "<tr><th>Sex:</th>"; 
            echo "<td>" . $student['sex']. "</td>";
            echo "<tr>"; 
            echo "<tr><th>Stream:</th>"; 
            echo "<td>" . $student['stream'] . "</td>";
            echo "<tr>";
            echo "<tr><th>Year:</th>"; 
            echo "<td>2018</td>";
            echo "<tr>";
            echo "</table>"; 

            echo "<div id='total'>";
            echo "TOTAL SCORE"."<br>"."<span id='score'>$total</span>";
            echo "</div>";
            
            echo "</div>";


            echo "<h3 class='form-title'>Result</h3>";
            echo "<table border-buttom='1' class='resultTable'><tr><th>English</th>";
            echo "<td>" . "<span class='subject'>" . $score['english'] . "</span>" . "</td>";
            echo "<tr><th>Mathematics</th>";
            echo "<td>" . "<span class='subject'>" . $score['math'] . "</span>" . "</td>";
            echo "<tr><th>Biology</th>";
            echo "<td>" . "<span class='subject'>" . $score['biology'] . "</span>" . "</td>";
            echo "<tr><th>Chemisry</th>";
            echo "<td>" . "<span class='subject'>" . $score['chemistry'] . "</span>" . "</td>";
            echo "<tr><th>Physics</th>";
            echo "<td>" . "<span class='subject'>" . $score['physics'] . "</span>" . "</td>";
            echo "<tr><th>SAT</th>"; 
            echo "<td>" . "<span class='subject'>" . $score['sat'] . "</span>" . "</td>";
            echo "<tr><th>Status</th>"; 
            echo "<td>" . "<span class='subject'>" . $status . "</span>" . "</td>";
            echo "</table>"; 
        ?>           
    </div>

    <div class="site-footer">
        &copy; <?php echo date("Y"); ?> Yeroman Diriba. All rights reserved. | Contact: <a href="mailto:yeritti2017@gmail.com">yeritti2017@gmail.com</a>
    </div>
    </body>
</html>