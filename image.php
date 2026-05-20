Q. Create a Simple Image
write a program to create a 200X100 image with a blue background and display it in browser.

<?php

header("Content-Type: image/png");
$image = imageCreate(200, 300);
$bg = imagecolorallocate($image, 255, 0, 0);
$textcolor = imagecolorallocate($image, 255, 0, 0);

imagestring($image, 2, 40, 40, "my name is Faizan", $textcolor);

imagepng($image);
imagedestroy($image);
?>