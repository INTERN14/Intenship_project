<html>
<head>
    <title>Student Form</title>
</head>
<body>

<h1>Student Form</h1>

<form action="student_backend.php" method="POST">

    <label>Name</label>
    <input type="text" name="name" required>
    <br><br>

    <label>City</label>
    <input type="text" name="city" required>
    <br><br>

    <label>Address</label>
    <textarea name="address" required></textarea>
    <br><br>

    <label>Password</label>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">Submit Data</button>

</form>

</body>
</html>