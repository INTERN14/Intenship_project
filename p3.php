<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? '';

    echo "<h2>Student Details</h2>";
    echo "Name: " . htmlspecialchars($name) . "<br>";
    echo "Age: " . htmlspecialchars($age);

} else {
    echo "Please submit the form.";
}

?>