<?php
function sample($file) {
    $path = __DIR__ . '/' . $file;
    if (!file_exists($path)) {
        echo "$file missing\n";
        return;
    }
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    if ($ext === 'png') {
        $img = imagecreatefrompng($path);
    } else {
        $img = imagecreatefromjpeg($path);
    }
    $w = imagesx($img);
    $h = imagesy($img);
    $color = imagecolorat($img, (int)($w/2), (int)($h/2));
    $r = ($color >> 16) & 0xFF;
    $g = ($color >> 8) & 0xFF;
    $b = $color & 0xFF;
    echo basename($file) . " center RGB: $r,$g,$b\n";
}

sample('public/images/icon_soalanlazim2.png');
sample('public/images/icon_aduan2.png');
sample('public/images/icon_hubungikami2.png');
sample('public/images/jata_login.jpg');
