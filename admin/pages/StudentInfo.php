<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Exam Admin</title>
</head>
<body>
    <div class="container" id="studentForm">
        <form action="../includes/insert.php" method="post" enctype="multipart/form-data">
            <h2 class="form-title">Student Inforamation</h2>
            <div class="input-group">
                <input type="text" name="admissionNo" id="admissionNo" placeholder="Admission Number" required>
            </div>
            <div class="input-group">
                <input type="text" name="firstName" id="firstName" placeholder="First Name" required>
            </div>
            <div class="input-group">
                <input type="text" name="middleName" id="middleName" placeholder="Middle Name" required>
            </div>
            <div class="input-group">
                <input type="text" name="lastName" id="lastName" placeholder="Last Name" required>
            </div>
            <div class="input-group">
            <label for="sex">Sex:</label>
            <select name="sex">
                <option value="">Select...</option>
                <option value="M">Male</option>
                <option value="F">Female</option>
            </select>            
            </div> 
            <div class="input-group">
                <input type="text" name="age" id="age" placeholder="Age" required>
            </div>
            <div class="input-group">
            <label for="stream">Stream:</label>
            <select name="stream">
                <option value="">Select...</option>
                <option value="Natural SC.">Natural Sc.</option>
                <option value="Social Sc.">Social Sc.</option>
            </select>            
            </div> 
            <div class="input-group">
                <input type="text" name="schoolCode" id="schoolCode" placeholder="School Code" required>
            </div>
            <div class="input-group">
            <label for="image" style="font-weight: bold;">Upload the student's image</label><input type="file" name="image" id="image" placeholder="i" required>
            </div>
            <div class="input-group">
                <input type="submit" name="student" id="student" value="Insert" class="btn">
            </div>           
        </form>
    </div>
</body>
</html>
