<!DOCTYPE html>
<html>
<head>
    <title>Search Form</title>
</head>
<body>

<h2>Search Form Using POSTs</h2>

<form method="post">
    Search:
    <input type="text" name="keyword">
    <input type="submit" value="Search">
</form>

<?php
if(isset($_POST['keyword']))
{
    echo "<h3>You searched for: " . $_GET['keyword'] . "</h3>";
}
?>

</body>
</html>