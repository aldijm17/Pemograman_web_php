<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>POST Method</h1>
    <form action="post.php" method="POST">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required><br><br>
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br><br>
        <input type="submit" value="Submit">
    </form>

    <p>Name: <?php echo $_POST['name']; ?></p>
    <p>Email: <?php echo $_POST['email']; ?></p>
</body>
</html>