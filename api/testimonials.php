<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, PATCH, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$dataFile  = __DIR__ . '/../data/testimonials.json';
$uploadDir = __DIR__ . '/../assets/img/testimonials/';
$publicDir = 'assets/img/testimonials/';
$secret    = 'admin123'; // same secret as api/projects.php

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

function loadTestimonials($file) {
    if (!file_exists($file)) return [];
    $data = json_decode(file_get_contents($file), true);
    return is_array($data) ? $data : [];
}

function saveTestimonials($file, $items) {
    return file_put_contents($file, json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) !== false;
}

function fail($code, $msg) {
    http_response_code($code);
    echo json_encode(["error" => $msg]);
    exit;
}

// ---------- GET: list all ----------
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode(loadTestimonials($dataFile));
    exit;
}

// ---------- POST: upload one or more images ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['secret'] ?? '') !== $secret) fail(401, "Unauthorized");

    if (empty($_FILES['images']) || !is_array($_FILES['images']['name'])) {
        fail(400, "No images uploaded");
    }

    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    $allowed  = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $maxSize  = 5 * 1024 * 1024; // 5MB
    $clientName = trim($_POST['clientName'] ?? '');

    $items = loadTestimonials($dataFile);
    $maxId = 0;
    foreach ($items as $t) $maxId = max($maxId, (int)$t['id']);

    $added  = [];
    $errors = [];
    $count  = count($_FILES['images']['name']);

    for ($i = 0; $i < $count; $i++) {
        $origName = $_FILES['images']['name'][$i];
        if ($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) {
            $errors[] = "$origName: upload error";
            continue;
        }
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed) || @getimagesize($_FILES['images']['tmp_name'][$i]) === false) {
            $errors[] = "$origName: not a valid image";
            continue;
        }
        if ($_FILES['images']['size'][$i] > $maxSize) {
            $errors[] = "$origName: larger than 5MB";
            continue;
        }

        // Safe, unique file name
        $fileName = time() . '_' . $i . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($_FILES['images']['tmp_name'][$i], $uploadDir . $fileName)) {
            $errors[] = "$origName: failed to save";
            continue;
        }

        $maxId++;
        $item = [
            "id"         => (string)$maxId,
            "image"      => $publicDir . $fileName,
            "clientName" => $clientName,
            "isActive"   => true,
            "createdAt"  => date('c'),
        ];
        array_unshift($items, $item);
        $added[] = $item;
    }

    if (!$added) fail(400, $errors ? implode("; ", $errors) : "Nothing uploaded");
    if (!saveTestimonials($dataFile, $items)) fail(500, "Failed to save testimonials");

    echo json_encode(["status" => "success", "added" => $added, "errors" => $errors]);
    exit;
}

// ---------- DELETE: remove one ----------
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $input = json_decode(file_get_contents("php://input"), true) ?: [];
    if (($input['secret'] ?? '') !== $secret) fail(401, "Unauthorized");

    $id = (string)($input['id'] ?? '');
    $items = loadTestimonials($dataFile);
    $kept = [];
    $removed = null;
    foreach ($items as $t) {
        if ($t['id'] === $id) $removed = $t;
        else $kept[] = $t;
    }
    if (!$removed) fail(404, "Testimonial not found");

    // Delete the file too (only inside the testimonials folder)
    $path = realpath(__DIR__ . '/../' . $removed['image']);
    $base = realpath($uploadDir);
    if ($path && $base && strpos($path, $base) === 0 && is_file($path)) @unlink($path);

    saveTestimonials($dataFile, $kept);
    echo json_encode(["status" => "success"]);
    exit;
}

// ---------- PATCH: toggle visibility ----------
if ($_SERVER['REQUEST_METHOD'] === 'PATCH') {
    $input = json_decode(file_get_contents("php://input"), true) ?: [];
    if (($input['secret'] ?? '') !== $secret) fail(401, "Unauthorized");

    $id = (string)($input['id'] ?? '');
    $items = loadTestimonials($dataFile);
    $found = false;
    foreach ($items as &$t) {
        if ($t['id'] === $id) {
            $t['isActive'] = (bool)($input['isActive'] ?? true);
            $found = true;
            break;
        }
    }
    unset($t);
    if (!$found) fail(404, "Testimonial not found");

    saveTestimonials($dataFile, $items);
    echo json_encode(["status" => "success"]);
    exit;
}

fail(405, "Method not allowed");
