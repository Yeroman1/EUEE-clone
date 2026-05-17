<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Exam Admin</title>
</head>
<body>
    <div class="container" id="schoolForm">
        <form action="../includes/insert.php" method="post">
            <h2 class="form-title">School Inforamation</h2>
            <div class="input-group">
                <input type="text" name="schoolCode" id="schoolCode" placeholder="School Code" required>
            </div>
            <div class="input-group">
                <input type="text" name="schoolName" id="schoolName" placeholder="School Name" required>
            </div>
            <div class="input-group">
                <input type="text" name="city" id="city" placeholder="City" required>
            </div>
            <div class="input-group">
                <input type="text" name="state" id="state" placeholder="State" required>
            </div>
            <div class="input-group">
                <input type="submit" name="school" id="school" value="Insert" class="btn">
            </div>
        </form>
    </div>
</body>
</html>