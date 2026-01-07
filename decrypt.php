<?php
function decryptFileData($data, $password)
{
    $key = hash('sha256', $password, true);

    $iv  = substr($data, 0, 16);
    $enc = substr($data, 16);

    $dec = openssl_decrypt(
        $enc,
        'AES-256-CBC',
        $key,
        OPENSSL_RAW_DATA,
        $iv
    );

    if ($dec === false) {
        echo '<script>
            alert("Password salah atau file rusak");
            window.history.back();
        </script>';
        exit;

    }

    return $dec;
}

$file = $_FILES['file'];
$pass = $_POST['password'];

$data = file_get_contents($file['tmp_name']);
$decryptedData = decryptFileData($data, $pass);

$filename = str_replace('.enc', '', $file['name']);

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="'.$filename.'"');
header('Content-Length: ' . strlen($decryptedData));

echo $decryptedData;
exit;
