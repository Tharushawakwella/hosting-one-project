<?php

function generate_qr_image($data, $path)
{
    // Generate QR Code via QRServer API
    $size = '300x300';
    // URL Encode the data
    $url = "https://api.qrserver.com/v1/create-qr-code/?size=$size&data=" . urlencode($data);

    // Download Image from API
    // Note: requires allow_url_fopen to be On in php.ini
    $image_data = @file_get_contents($url);

    if ($image_data) {
        // Save the image to path
        file_put_contents($path, $image_data);
    }
}
?>