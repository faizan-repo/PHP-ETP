<?php
header('Content-Type: image/png');
$image = imagecreate(400, 200);
$bg = imagecolorallocate($image, 0, 0, 0);
$red = imagecolorallocate($image, 255, 0, 0);
imageellipse($image, 100, 100, 100, 180, $red);
imagepng($image);
imagedestroy($image);
?>