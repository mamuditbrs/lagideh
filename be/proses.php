<?php

header("Content-Type: application/json; charset=UTF-8");
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'msg' => 'Method salah cuy !'
    ]);
    exit;
}

$errors = [];
if (!isset($_POST['nama'])) {
    $errors['nama'] = 'nama tidak dikirim';
} else {
    if ($_POST['nama'] == '') {
        $errors['nama'] = "nama jangan kosong cuy";
    }
}
if (!isset($_POST['nim'])) {
    $errors['nim'] = 'nim tidak dikirim';
} else {
    if ($_POST['nim'] == '') {
        $errors['nim'] = "nim nya jangan kosong cuy";
    }
}


if (count($errors) > 0) {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'msg' => 'Data tidak valid cuy!',
        'errors' => $errors
    ]);
    exit;
}

echo json_encode([
        'status' => 'success',
        'msg' => 'berhasil hore'
    ]);
    exit;

    // punya mamud ya
