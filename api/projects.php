<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, PATCH, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$dataFile = '../data/projects.json';

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// GET all projects
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!file_exists($dataFile)) {
        echo json_encode([]);
        exit;
    }
    $json = file_get_contents($dataFile);
    echo $json;
    exit;
}

// Check admin auth for POST/DELETE (very simple via header or post param, but let's just use POST for simplicity here)
// Realistically, for an admin panel, we'll verify via a secret
$secret = 'admin123'; // The default secret

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $providedSecret = $_POST['secret'] ?? '';
    if ($providedSecret !== $secret) {
        http_response_code(401);
        echo json_encode(["error" => "Unauthorized"]);
        exit;
    }

    $title = $_POST['title'] ?? '';
    $category = $_POST['category'] ?? 'category4';
    $githubLink = $_POST['githubLink'] ?? '';
    $previewLink = $_POST['previewLink'] ?? '';
    $isActive = isset($_POST['isActive']) && $_POST['isActive'] === 'true';
    $isFeatured = isset($_POST['isFeatured']) && $_POST['isFeatured'] === 'true';
    $isInProgress = isset($_POST['isInProgress']) && $_POST['isInProgress'] === 'true';
    $hasIssue = isset($_POST['hasIssue']) && $_POST['hasIssue'] === 'true';
    $country = $_POST['country'] ?? '';
    
    
    // Parse technologies (comma separated)
    $techs = array_map('trim', explode(',', $_POST['technologies'] ?? ''));
    $techs = array_filter($techs); // remove empty
    
    // Default colors for common techs
    $techColors = [];
    $colorMap = [
        "html" => "#e44d25",
        "css" => "#264de4",
        "javascript" => "#fed600",
        "js" => "#fed600",
        "react" => "#60d8f1",
        "vite" => "#a052f3",
        "tailwind" => "#39bcf9",
        "bootstrap" => "#7511f7",
        "php" => "#7377ad",
        ".net" => "#4e2acd",
        "spring" => "#77bc1f"
    ];
    
    foreach ($techs as $tech) {
        $lowerTech = strtolower($tech);
        $techColors[] = $colorMap[$lowerTech] ?? "#000000";
    }

    $idToEdit = $_POST['id'] ?? '';
    
    // Load existing projects first so we can find the project we're editing
    $projects = [];
    if (file_exists($dataFile)) {
        $projects = json_decode(file_get_contents($dataFile), true);
        if (!is_array($projects)) $projects = [];
    }

    $existingProject = null;
    $existingIndex = -1;
    if ($idToEdit) {
        foreach ($projects as $index => $p) {
            if ($p['id'] === $idToEdit) {
                $existingProject = $p;
                $existingIndex = $index;
                break;
            }
        }
        if (!$existingProject) {
            http_response_code(404);
            echo json_encode(["error" => "Project to edit not found"]);
            exit;
        }
    }

    // ---------- Images (gallery) ----------
    // keepImages = JSON array of existing image paths to keep, in the order chosen in the dashboard.
    // images[]   = new uploaded files, appended after the kept ones.
    // The first image is the cover (also saved in "image" for backward compatibility).
    $existingImages = [];
    if ($existingProject) {
        $existingImages = !empty($existingProject['images']) && is_array($existingProject['images'])
            ? $existingProject['images']
            : (!empty($existingProject['image']) ? [$existingProject['image']] : []);
    }

    $images = [];
    if (isset($_POST['keepImages'])) {
        $keep = json_decode($_POST['keepImages'], true);
        if (is_array($keep)) {
            foreach ($keep as $path) {
                // only allow paths that really belong to this project
                if (in_array($path, $existingImages, true) && !in_array($path, $images, true)) $images[] = $path;
            }
        }
    } else {
        $images = $existingImages; // old clients that don't send keepImages
    }

    // Normalise uploads: supports images[] (multiple) and legacy single "image"
    $uploads = [];
    if (!empty($_FILES['images']) && is_array($_FILES['images']['name'])) {
        foreach ($_FILES['images']['name'] as $i => $name) {
            $uploads[] = [
                'name' => $name,
                'tmp'  => $_FILES['images']['tmp_name'][$i],
                'err'  => $_FILES['images']['error'][$i],
                'size' => $_FILES['images']['size'][$i],
            ];
        }
    }
    if (!empty($_FILES['image']) && !is_array($_FILES['image']['name'])) {
        $uploads[] = [
            'name' => $_FILES['image']['name'],
            'tmp'  => $_FILES['image']['tmp_name'],
            'err'  => $_FILES['image']['error'],
            'size' => $_FILES['image']['size'],
        ];
    }

    $uploadDir = '../assets/img/projects/';
    if ($uploads && !is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $newPaths = [];

    foreach ($uploads as $i => $up) {
        if ($up['err'] === UPLOAD_ERR_NO_FILE) continue;
        if ($up['err'] !== UPLOAD_ERR_OK) {
            http_response_code(400);
            echo json_encode(["error" => "Failed to upload " . $up['name']]);
            exit;
        }
        $ext = strtolower(pathinfo($up['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt) || @getimagesize($up['tmp']) === false) {
            http_response_code(400);
            echo json_encode(["error" => $up['name'] . " is not a valid image"]);
            exit;
        }
        $fileName = time() . '_' . $i . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
        if (!move_uploaded_file($up['tmp'], $uploadDir . $fileName)) {
            http_response_code(500);
            echo json_encode(["error" => "Failed to save " . $up['name']]);
            exit;
        }
        $newPaths[$i] = 'assets/img/projects/' . $fileName;
    }

    // imageOrder = JSON array mixing kept paths and "__new__:<index>" tokens → final order
    $order = isset($_POST['imageOrder']) ? json_decode($_POST['imageOrder'], true) : null;
    if (is_array($order)) {
        $ordered = [];
        foreach ($order as $token) {
            if (is_string($token) && strpos($token, '__new__:') === 0) {
                $idx = (int)substr($token, 8);
                if (isset($newPaths[$idx])) { $ordered[] = $newPaths[$idx]; unset($newPaths[$idx]); }
            } elseif (in_array($token, $images, true) && !in_array($token, $ordered, true)) {
                $ordered[] = $token;
            }
        }
        // anything not mentioned in the order goes at the end
        foreach ($images as $p) if (!in_array($p, $ordered, true)) $ordered[] = $p;
        foreach ($newPaths as $p) $ordered[] = $p;
        $images = $ordered;
    } else {
        foreach ($newPaths as $p) $images[] = $p;
    }

    if (!$images) {
        http_response_code(400);
        echo json_encode(["error" => "At least one image is required"]);
        exit;
    }
    $imagePath = $images[0];

    if ($existingProject) {
        // Update existing project
        $newProject = [
            "id" => $existingProject['id'],
            "title" => $title,
            "image" => $imagePath,
            "images" => array_values($images),
            "category" => $category,
            "technologies" => array_values($techs),
            "techColors" => $techColors,
            "githubLink" => $githubLink,
            "previewLink" => $previewLink,
            "isActive" => $isActive,
            "isFeatured" => $isFeatured,
            "isInProgress" => $isInProgress,
            "hasIssue" => $hasIssue,
            "country" => $country
        ];
        $projects[$existingIndex] = $newProject;
    } else {
        // Generate new ID
        $maxId = 0;
        foreach ($projects as $p) {
            if ((int)$p['id'] > $maxId) $maxId = (int)$p['id'];
        }

        $newProject = [
            "id" => (string)($maxId + 1),
            "title" => $title,
            "image" => $imagePath,
            "images" => array_values($images),
            "category" => $category,
            "technologies" => array_values($techs),
            "techColors" => $techColors,
            "githubLink" => $githubLink,
            "previewLink" => $previewLink,
            "isActive" => $isActive,
            "isFeatured" => $isFeatured,
            "isInProgress" => $isInProgress,
            "hasIssue" => $hasIssue,
            "country" => $country
        ];
        array_unshift($projects, $newProject); // Add to beginning
    }

    if (file_put_contents($dataFile, json_encode($projects, JSON_PRETTY_PRINT))) {
        echo json_encode(["status" => "success", "project" => $newProject]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Failed to save project"]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Read input stream
    $input = json_decode(file_get_contents("php://input"), true);
    $providedSecret = $input['secret'] ?? '';
    if ($providedSecret !== $secret) {
        http_response_code(401);
        echo json_encode(["error" => "Unauthorized"]);
        exit;
    }

    $id = $input['id'] ?? '';
    
    $projects = [];
    if (file_exists($dataFile)) {
        $projects = json_decode(file_get_contents($dataFile), true);
        if (!is_array($projects)) $projects = [];
    }
    
    $initialCount = count($projects);
    $projects = array_filter($projects, function($p) use ($id) {
        return $p['id'] !== $id;
    });
    
    // Re-index array
    $projects = array_values($projects);

    if (count($projects) < $initialCount) {
        file_put_contents($dataFile, json_encode($projects, JSON_PRETTY_PRINT));
        echo json_encode(["status" => "success"]);
    } else {
        http_response_code(404);
        echo json_encode(["error" => "Project not found"]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'PATCH') {
    $input = json_decode(file_get_contents("php://input"), true);
    if (($input['secret'] ?? '') !== $secret) {
        http_response_code(401);
        echo json_encode(["error" => "Unauthorized"]);
        exit;
    }

    $id = $input['id'] ?? '';
    $field = $input['field'] ?? '';
    $value = $input['value'] ?? false;
    
    if (!in_array($field, ['isActive', 'isFeatured', 'isInProgress', 'hasIssue'])) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid field"]);
        exit;
    }

    $projects = [];
    if (file_exists($dataFile)) {
        $projects = json_decode(file_get_contents($dataFile), true);
        if (!is_array($projects)) $projects = [];
    }

    $found = false;
    foreach ($projects as &$p) {
        if ($p['id'] === $id) {
            $p[$field] = $value;
            $found = true;
            break;
        }
    }

    if ($found) {
        file_put_contents($dataFile, json_encode($projects, JSON_PRETTY_PRINT));
        echo json_encode(["status" => "success"]);
    } else {
        http_response_code(404);
        echo json_encode(["error" => "Project not found"]);
    }
    exit;
}
