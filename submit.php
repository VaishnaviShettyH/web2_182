<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Success</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">
    <h2 class="title" style="font-size:30px; color:#fff;">Application Submitted Successfully</h2>

    <div class="output">
        <p><strong>Name:</strong> <?php echo $_POST['name']; ?></p>
        <p><strong>Email:</strong> <?php echo $_POST['email']; ?></p>
        <p><strong>Phone:</strong> <?php echo $_POST['phone']; ?></p>
        <p><strong>Address:</strong> <?php echo $_POST['address']; ?></p>
        <p><strong>Course Selected:</strong> <?php echo $_POST['course']; ?></p>
    </div>

    <a href="index.html">
        <button class="btn-glow">Back to Form</button>
    </a>
</div>

</body>
</html>
