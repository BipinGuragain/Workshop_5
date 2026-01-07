<?php
require"header.php";
if(!file_exists("students.txt"))die("nofile");
$lines=file("students.txt",FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES);
foreach($lines as $line){
$parts=explode("|",$line);
$name=$parts[0]??"";
$email=$parts[1]??"";
$skills=isset($parts[2])?explode(",",$parts[2]):[];
echo"<div>";
echo"<p>".$name."</p>";
echo"<p>".$email."</p>";
echo"<ul>";
foreach($skills as $skill){
echo"<li>".$skill."</li>";
}
echo"</ul>";
echo"</div>";
}
require"footer.php";
?>
