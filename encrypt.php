<?php
function encryptFile($src, $password)
{
    $data = file_get_contents($src);
    $key  = hash('sha256', $password, true);
    $iv   = random_bytes(16);

    $enc = openssl_encrypt(
        $data,
        'AES-256-CBC',
        $key,
        OPENSSL_RAW_DATA,
        $iv
    );

    return $iv . $enc;
}

$file = $_FILES['file'];
$pass = $_POST['password'];

$encryptedData = encryptFile($file['tmp_name'], $pass);
$filename = $file['name'] . '.enc';

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="'.$filename.'"');
header('Content-Length: ' . strlen($encryptedData));

echo $encryptedData;
exit;
