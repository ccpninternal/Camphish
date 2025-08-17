<?php
$data = json_decode(file_get_contents("php://input"), true);

if ($data && isset($data['image'])) {
    $img = $data['image'];
    $label = isset($data['label']) ? $data['label'] : 'unknown';
    $img = str_replace('data:image/png;base64,', '', $img);
    $img = str_replace(' ', '+', $img);
    $data = base64_decode($img);
    $filename = 'images/' . $label . '_' . uniqid() . '.png';

    file_put_contents($filename, $data);
}
?>
