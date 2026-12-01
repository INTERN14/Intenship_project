<?php
 $name=$_POST["name"];
 $email=$_POST["email"];
 $cource=$_POST["cource"];
 $rating=$_POST["rating"];
 $comments=$_POST["comments"];
 $c1=isset($_POST["c1"]);
 if(empty($name) || empty($email) || !$c1)
{
     echo "please enter info";
}
else
{
 echo "name:".$name. "<br>";
 echo "email:".$email. "<br>";
 echo "cource:".$cource. "<br>";
 echo "rating:".$rating. "<br>";
 echo "comments:".$comments."<br>";
 echo $c1;
 }
 ?>