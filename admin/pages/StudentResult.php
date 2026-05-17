<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Exam Admin</title>
</head>
<body>
    <div class="container" id="resultForm">
        <form action="../includes/insert.php" method="post" >
            <h2 class="form-title">Student Result</h2>
            <div class="input-group">
                <input type="text" name="admissionNo" id="admissionNo" placeholder="Admission Number" required>
            </div>
            <div class="input-group">
                <input type="text" name="biology" id="biology" placeholder="Biology" required>
            </div>
            <div class="input-group">
                <input type="text" name="english" id="english" placeholder="English" required>
            </div>
            <div class="input-group">
                <input type="text" name="math" id="math" placeholder="Mathematics" required>
            </div>
            <div class="input-group">
                <input type="text" name="chemistry" id="chemistry" placeholder="Chemistry" required>
            </div>
            <div class="input-group">
                <input type="text" name="physics" id="physics" placeholder="Physics" required>
            </div>
            <div class="input-group">
                <input type="text" name="sat" id="sat" placeholder="SAT" required>
            </div>
            <div class="input-group">
                <input type="submit" name="result" id="result" value="Insert" class="btn">
            </div>
        </form>
    </div>

    
   

</body>
</html>