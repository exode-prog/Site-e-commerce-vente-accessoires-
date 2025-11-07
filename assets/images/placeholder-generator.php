<?php
// Simple image placeholder generator
header('Content-Type: image/svg+xml');
$width = $_GET['w'] ?? 300;
$height = $_GET['h'] ?? 300;
$text = $_GET['t'] ?? 'Image';

echo "<?xml version='1.0' encoding='UTF-8'?>
<svg width='$width' height='$height' xmlns='http://www.w3.org/2000/svg'>
    <rect width='100%' height='100%' fill='#4A90E2' opacity='0.1'/>
    <rect width='100%' height='100%' fill='none' stroke='#4A90E2' stroke-width='2'/>
    <text x='50%' y='50%' font-family='Arial' font-size='16' fill='#4A90E2' 
          text-anchor='middle' dy='.3em'>$text</text>
</svg>";
?>
