<?php
$src = 'C:/Users/PC/.gemini/antigravity/brain/6baaa323-d446-429e-ad67-f905ef6ae43e/arabic_header_1778903743715.png';
$dst = 'e:/younes/easyclinique/arabic_b64.txt';
file_put_contents($dst, base64_encode(file_get_contents($src)));
echo "Done: " . filesize($dst) . " bytes\n";
