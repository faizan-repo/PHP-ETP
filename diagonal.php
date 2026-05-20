<?php
// Create a 200x200 image
$width = 200;
$height = 200;
$image = imagecreatetruecolor($width, $height);

// Allocate colors
$background = imagecolorallocate($image, 255, 255, 255);
$lineColor = imagecolorallocate($image, 0, 0, 0);

// Fill background
imagefilledrectangle($image, 0, 0, $width, $height, $background);

// Draw diagonal line from top-left to bottom-right
imageline($image, 0, 0, $width - 1, $height - 1, $lineColor);

// Output image
header('Content-Type: image/png');
imagepng($image);

// Free memory
imagedestroy($image);