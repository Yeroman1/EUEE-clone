<?php
include('connect.php');
session_start();

if(isset($_POST['student'])){
    $an=$_POST['admissionNo'];
    $firstName=$_POST['firstName'];
    $middleName=$_POST['middleName'];
    $lastName=$_POST['lastName'];
    $sex=$_POST['sex'];
    $age=$_POST['age'];
    $stream=$_POST['stream'];
    $schoolCode=$_POST['schoolCode'];
    $fileName=$_FILES['image']['name'];
    $ext=pathinfo($fileName, PATHINFO_EXTENSION);
    $allowedTypes=array("jpg","jpeg","png","gif");
    $tempName=$_FILES['image']['tmp_name'];
    $targetPath="../assets/images/".$fileName;
    
    $check="SELECT * From student where admissionNo='$an'";
    $result=$conn->query($check);
    if($result->num_rows>0){
        echo "<script> alert('The Student alreay exists!'); </script>";   
    }
    else{ 
        if(in_array($ext,$allowedTypes)){
            if(move_uploaded_file($tempName,$targetPath)){
                $insertQuery="INSERT INTO student (admissionNo,firstName,middleName,lastName,sex,age,stream,schoolCode,image) VALUES('$an','$firstName','$middleName','$lastName','$sex','$age','$stream','$schoolCode','$fileName')";
                if($conn->query($insertQuery)==TRUE){
                    echo "<script> alert('Successfully inserted!'); </script>";
                }
                else{
                    echo "ERROR:". $conn->error;
                }
            }else{
                echo "<script> alert('File is not uploaded!'); </script>"; 
            }
        }else{
            echo "<script> alert('Invalid file!'); </script>";
        }
}
}


if(isset($_POST['school'])){
    $schoolCode=$_POST['schoolCode'];
    $schoolName=$_POST['schoolName'];
    $city=$_POST['city'];
    $state=$_POST['state'];

    $check="SELECT * From school where schoolCode='$schoolCode'";
    $result=$conn->query($check);
    if($result->num_rows>0){
        echo "<script> alert('The School alreay exists!'); </script>";   
    }
    else{ 
        $insertQuery="INSERT INTO school (schoolCode,schoolName,city,state) VALUES('$schoolCode','$schoolName','$city','$state')";
        if($conn->query($insertQuery)==TRUE){
            echo "<script> alert('Successfully inserted!'); </script>";
        }
        else{
            echo "ERROR:". $conn->error;
        }
}
}


if(isset($_POST['result'])){
    $an=$_POST['admissionNo'];
    $biology=$_POST['biology'];
    $english=$_POST['english'];
    $math=$_POST['math'];
    $chemistry=$_POST['chemistry'];
    $physics=$_POST['physics'];
    $sat=$_POST['sat'];

    $check="SELECT * From result where admissionNo='$an'";
    $result=$conn->query($check);
    if($result->num_rows>0){
        echo "<script> alert('The Result alreay exists!'); </script>";   
    }
    else{ 
        $insertQuery="INSERT INTO result (admissionNo,biology,english,math,chemistry,physics,sat) VALUES('$an','$biology','$english','$math','$chemistry','$physics','$sat')";
        if($conn->query($insertQuery)==TRUE){
            echo "<script> alert('Successfully inserted!'); </script>";
        }
        else{
            echo "ERROR:". $conn->error;
        }
}
}

if(isset($_POST['examResult'])){
    $firstName=$_POST['firstName'];
    $admissionNo=$_POST['admissionNo'];
        
    $sql="SELECT * From student where firstName='$firstName' and admissionNo='$admissionNo'";
    $result=$conn->query($sql);
    if($result->num_rows>0){
        session_start();
        $row=$result->fetch_assoc();
        $_SESSION['admissionNo']=$row['admissionNo'];
        header("location: ../result.php");
        }
    else{
        $_SESSION['error']="*Incorrec First Name or Admission Number!";
        header("location: ../index.php");
        exit;
        }
}
if(isset($_POST['login'])){
    $email=$_POST['email'];
    $password=$_POST['password'];
        
    $sql="SELECT * From admin where email='$email' and password='$password'";
    $result=$conn->query($sql);
    if($result->num_rows>0){
        session_start();
        $row=$result->fetch_assoc();
        $_SESSION['email']=$row['email'];
        header("location: ../admin/index.php");
        }
    else{
        $_SESSION['error']="*Incorrec Email or Password!";
        header("location: ../admin/login.php");
        exit;
        }
}


?>


