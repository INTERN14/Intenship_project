<html>
<head>
    <title>Voting Eligibility</title>
</head>
<body>

<form method="post">
    Enter Age:
    <input type="number" name="age" required>
    <input type="submit" value="Check">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $age = $_POST['age'];

    if ($age >= 18) {
        echo "<p>You are eligible to vote.</p>";
    } else {
        echo "<p>You are not eligible to vote.</p>";
    }
}
?>

</body>
</html>