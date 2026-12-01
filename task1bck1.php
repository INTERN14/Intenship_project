<html>
    <head>
        <title>Student feedback form:</title>
    </head>
    <body>
        <form action="feedback.php" method="POST">
            Name:<input type="text" name="name"><br><br>
            Email:<input type="text" name="email"><br><br>
            <label for="">cource:</label>
            <select name="cource">
                 <option value="PHP">PHP</option><br>
                 <option value="HTML">HTML</option><br>
                 <option value="CSS">CSS</option><br>
                 <option value="javascript">javascript</option><br>
            </select><br><br>
            Rating:<input type="radio" value="1" name="rating">1
            <input type="radio" value="2" name="rating">2
            <input type="radio" value="3" name="rating">3
            <input type="radio" value="4" name="rating">4
            <input type="radio" value="5" name="rating">5<br><br>
            comments:<input type="textarea" name="comments"><br><br>
            <input type="checkbox" name="c1">I Agree To The terms<br><br>
            <input type="submit" value="submit">
        </form>
</body>
</html>