<?php
// Start the PHP session. This is required for session variables like 'admin'.
session_start();

// Check if the 'admin' session variable is not set.
// If not, redirect the user to the login page and exit the script.
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// Define the path to the data file where link information is stored.
$dataFile = 'data.json';
// Define the directory where uploaded assets (images for content items) will be stored.
$uploadDir = 'uploads/';

// Ensure the upload directory exists. If not, attempt to create it.
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true); // Create directory with read/write/execute permissions for all
}

// Check if the data file does not exist.
// If it doesn't, create it with a basic JSON structure for mainContent and subContent.
// JSON_PRETTY_PRINT makes the output human-readable with indentation.
if (!file_exists($dataFile)) {
    file_put_contents($dataFile, json_encode([
        'mainContent' => [],
        'subContent' => []
    ], JSON_PRETTY_PRINT));
}

// Decode the JSON content of the data file into a PHP associative array.
$data = json_decode(file_get_contents($dataFile), true);

/**
 * Handles file uploads and returns the new file path.
 * Deletes the old file if a new one is successfully uploaded.
 *
 * @param array $fileData The $_FILES array for the specific input.
 * @param string $uploadDirectory The directory to save the file.
 * @param string $oldFilePath The path to the old file to delete.
 * @return string|false New file path on success, false on failure.
 */
function handleFileUpload($fileData, $uploadDirectory, $oldFilePath = '') {
    // Check if a file was actually uploaded for this input
    if (isset($fileData['error']) && $fileData['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $fileData['tmp_name'];
        $fileName = $fileData['name'];
        $fileType = $fileData['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
        $destPath = $uploadDirectory . $newFileName;

        $allowedFileTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];

        if (in_array($fileType, $allowedFileTypes)) {
            if (move_uploaded_file($fileTmpPath, $destPath)) {
                // Delete old file if provided, exists, and is different from the new one
                if (!empty($oldFilePath) && file_exists($oldFilePath) && $oldFilePath != $destPath) {
                    unlink($oldFilePath);
                }
                return $destPath;
            } else {
                return false; // Failed to move file
            }
        } else {
            return false; // Invalid file type
        }
    }
    return false; // No file uploaded or upload error
}


// Check if the current request method is POST (i.e., the form has been submitted).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newMainContent = [];
    $newSubContent = [];

    // --- Process Main Content Items ---
    if (isset($_POST['main_title'])) {
        foreach ($_POST['main_title'] as $index => $title) {
            // REMOVED htmlspecialchars from here. Data is already escaped when read from form.
            $subtitle = $_POST['main_subtitle'][$index] ?? '';
            $link = $_POST['main_link'][$index] ?? '';
            $status = $_POST['main_status'][$index] ?? 'modal_error';
            $note = $_POST['main_note'][$index] ?? '';

            $currentImagePath = $data['mainContent'][$index]['image'] ?? ''; // Get existing image path for deletion

            $uploadedImage = $_FILES['main_image_upload']['name'][$index] ?? null;
            $newImagePath = $currentImagePath; // Assume old path unless new file uploaded

            if ($uploadedImage && $_FILES['main_image_upload']['error'][$index] === UPLOAD_ERR_OK) {
                // Prepare file data for handleFileUpload
                $fileDataForUpload = [
                    'name' => $_FILES['main_image_upload']['name'][$index],
                    'type' => $_FILES['main_image_upload']['type'][$index],
                    'tmp_name' => $_FILES['main_image_upload']['tmp_name'][$index],
                    'error' => $_FILES['main_image_upload']['error'][$index],
                    'size' => $_FILES['main_image_upload']['size'][$index],
                ];
                $uploadedPath = handleFileUpload($fileDataForUpload, $uploadDir, $currentImagePath);
                if ($uploadedPath !== false) {
                    $newImagePath = $uploadedPath;
                } else {
                    // Handle specific upload error for this item
                    echo "<p class='text-danger'>Terjadi kesalahan saat mengunggah gambar untuk item '{$title}'.</p>";
                }
            } elseif (isset($_POST['main_image_current_path'][$index]) && empty($_FILES['main_image_upload']['name'][$index])) {
                // If no new file uploaded, but old path was submitted (meaning user didn't clear it)
                $newImagePath = $_POST['main_image_current_path'][$index]; // REMOVED htmlspecialchars
            } else {
                // If image was explicitly removed (e.g., input was cleared and no new file selected)
                if (!empty($currentImagePath) && file_exists($currentImagePath)) {
                    unlink($currentImagePath); // Delete the old image file
                }
                $newImagePath = ''; // Clear the image path
            }

            $newMainContent[] = [
                'title' => $title,
                'subtitle' => $subtitle,
                'image' => $newImagePath,
                'link' => $link,
                'status' => $status,
                'note' => $note
            ];
        }
    }
    $data['mainContent'] = $newMainContent;

    // --- Process Sub Content Items ---
    if (isset($_POST['sub_title'])) {
        foreach ($_POST['sub_title'] as $index => $title) {
            // REMOVED htmlspecialchars from here. Data is already escaped when read from form.
            $subtitle = $_POST['sub_subtitle'][$index] ?? '';
            $link = $_POST['sub_link'][$index] ?? '';
            $status = $_POST['sub_status'][$index] ?? 'modal_error';
            $note = $_POST['sub_note'][$index] ?? '';

            $currentImagePath = $data['subContent'][$index]['image'] ?? ''; // Get existing image path for deletion

            $uploadedImage = $_FILES['sub_image_upload']['name'][$index] ?? null;
            $newImagePath = $currentImagePath; // Assume old path unless new file uploaded

            if ($uploadedImage && $_FILES['sub_image_upload']['error'][$index] === UPLOAD_ERR_OK) {
                // Prepare file data for handleFileUpload
                $fileDataForUpload = [
                    'name' => $_FILES['sub_image_upload']['name'][$index],
                    'type' => $_FILES['sub_image_upload']['type'][$index],
                    'tmp_name' => $_FILES['sub_image_upload']['tmp_name'][$index],
                    'error' => $_FILES['sub_image_upload']['error'][$index],
                    'size' => $_FILES['sub_image_upload']['size'][$index],
                ];
                $uploadedPath = handleFileUpload($fileDataForUpload, $uploadDir, $currentImagePath);
                if ($uploadedPath !== false) {
                    $newImagePath = $uploadedPath;
                } else {
                    // Handle specific upload error for this item
                    echo "<p class='text-danger'>Terjadi kesalahan saat mengunggah gambar untuk item '{$title}'.</p>";
                }
            } elseif (isset($_POST['sub_image_current_path'][$index]) && empty($_FILES['sub_image_upload']['name'][$index])) {
                // If no new file uploaded, but old path was submitted (meaning user didn't clear it)
                $newImagePath = $_POST['sub_image_current_path'][$index]; // REMOVED htmlspecialchars
            } else {
                // If image was explicitly removed (e.g., input was cleared and no new file selected)
                if (!empty($currentImagePath) && file_exists($currentImagePath)) {
                    unlink($currentImagePath); // Delete the old image file
                }
                $newImagePath = ''; // Clear the image path
            }

            $newSubContent[] = [
                'title' => $title,
                'subtitle' => $subtitle,
                'image' => $newImagePath,
                'link' => $link,
                'status' => $status,
                'note' => $note
            ];
        }
    }
    $data['subContent'] = $newSubContent;

    // Encode the updated $data array back into JSON format (pretty printed)
    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));

    // Redirect to the admin page to prevent form resubmission on refresh
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin</title>
    <link rel="stylesheet" href="dist/css/bootstrap.min.css">
    <link rel="icon" type="image/x-icon" href="dist/pictures/PINTO.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Sortable.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            padding-top: 70px; /* Adjust padding-top to account for fixed navbar */
            padding-bottom: 2rem;
        }
        .navbar {
            background-color: #343a40; /* Dark background for navbar */
            position: fixed; /* Make it sticky */
            top: 0;
            width: 100%;
            z-index: 1050; /* Ensure it's above other content */
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            padding: 0.8rem 1rem;
        }
        .navbar .container-fluid {
            justify-content: space-between; /* Space between brand and buttons */
        }
        .navbar .navbar-brand {
            color: #ffffff;
            font-weight: bold;
        }
        .navbar .btn {
            margin-left: 0.5rem;
        }
        .admin-container {
            background-color: #ffffff;
            padding: 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        }
        .form-label {
            font-weight: bold;
        }
        .content-item { /* Unified class for main and sub content items */
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1rem;
            background-color: #fcfcfc;
            display: flex; /* Use flex for internal layout */
            align-items: center; /* Vertically align items */
            position: relative; /* Needed for drag handle positioning */
        }
        .content-item.sortable-ghost { /* Style for the ghost element when dragging */
            opacity: 0.4;
            background-color: #e2f0e9; /* Lighter green hint */
            border: 1px dashed #28a745;
        }
        .content-item .row {
            flex-grow: 1; /* Allow the row to take available space */
            margin-right: 0.5rem; /* Space before drag handle/remove button */
        }
        .content-item .row > div {
            margin-bottom: 0.5rem;
        }
        .content-item .row > div:last-child {
            margin-bottom: 0;
        }
        .content-item .form-control, .content-item .form-select {
            width: 100%;
        }
        .image-preview-container { /* Renamed from icon-preview-container */
            display: flex;
            align-items: center;
            justify-content: center;
            height: 60px; /* Larger preview for images */
            width: 60px;
            border: 1px solid #ddd;
            border-radius: 0.25rem;
            overflow: hidden;
            flex-shrink: 0;
            margin-left: 0.5rem; /* Space from input */
        }
        .image-preview-container img { /* Renamed from .img-icon-preview */
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        .btn-remove {
            align-self: center; /* Vertically center remove button */
            margin-left: 0.5rem; /* Space between image preview and remove button */
        }
        .logo-preview-container { /* Kept for general logo upload if needed later */
            margin-bottom: 1rem;
            text-align: center;
        }
        .logo-preview { /* Kept for general logo upload if needed later */
            max-width: 150px;
            height: auto;
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            padding: 5px;
            background-color: #fff;
        }
        /* Drag handle style */
        .drag-handle {
            cursor: grab;
            font-size: 1.5rem;
            color: #6c757d;
            margin-right: 1rem;
            padding: 0.5rem;
            background-color: #e9ecef;
            border-radius: 0.25rem;
            flex-shrink: 0; /* Prevent from shrinking */
        }
        .drag-handle:active {
            cursor: grabbing;
        }
        @media (max-width: 767.98px) {
            .content-item {
                flex-direction: column; /* Stack items vertically on small screens */
                align-items: flex-start; /* Align to start when stacked */
            }
            .content-item .row {
                width: 100%; /* Full width for the row */
                margin-right: 0;
            }
            .content-item .drag-handle {
                width: 100%;
                text-align: center;
                margin-bottom: 0.5rem;
                margin-right: 0;
            }
            .content-item .btn-remove {
                width: 100%;
                margin-left: 0;
                margin-top: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark">
        <div class="container-fluid">
            <span class="navbar-brand">Panel Admin</span>
            <div>
                <!-- Form submission button -->
                <button type="submit" form="adminForm" class="btn btn-success me-2">Simpan Perubahan</button>
                <a href="logout.php" class="btn btn-outline-danger">Keluar</a>
            </div>
        </div>
    </nav>

    <div class="container admin-container mt-4">
        <!-- Assign an ID to the form to link with the sticky submit button -->
        <form id="adminForm" method="post" enctype="multipart/form-data">

            <h3 class="mt-4 mb-3">Daftar Konten Utama (Main Content):</h3>
            <div id="main-content-list">
                <?php foreach ($data['mainContent'] as $index => $item): ?>
                    <div class="content-item">
                        <span class="drag-handle bi bi-grip-vertical"></span> <!-- Drag handle -->
                        <div class="row g-2 align-items-center flex-grow-1">
                            <div class="col-md-4">
                                <label class="form-label visually-hidden">Judul</label>
                                <input type="text" class="form-control" name="main_title[]" placeholder="Judul Item" value="<?= htmlspecialchars($item['title'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label visually-hidden">Sub Judul</label>
                                <textarea class="form-control" name="main_subtitle[]" placeholder="Sub Judul/Deskripsi" rows="2" required><?= htmlspecialchars($item['subtitle'] ?? '') ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label visually-hidden">URL Tautan</label>
                                <input type="url" class="form-control" name="main_link[]" placeholder="URL Tautan (kosongkan jika modal)" value="<?= htmlspecialchars($item['link'] ?? '') ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label visually-hidden">Status Tautan</label>
                                <select class="form-select" name="main_status[]">
                                    <option value="active" <?= ($item['status'] ?? '') === 'active' ? 'selected' : '' ?>>Tautan Aktif</option>
                                    <option value="modal_error" <?= ($item['status'] ?? '') === 'modal_error' ? 'selected' : '' ?>>Tampilkan Modal Error</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label visually-hidden">Catatan (Opsional)</label>
                                <input type="text" class="form-control" name="main_note[]" placeholder="Catatan (Opsional)" value="<?= htmlspecialchars($item['note'] ?? '') ?>">
                            </div>
                            <div class="col-md-12 d-flex align-items-center">
                                <label class="form-label mb-0 me-2">Gambar:</label>
                                <input type="file" class="form-control flex-grow-1" name="main_image_upload[]" accept="image/*" onchange="previewItemImage(this, event)">
                                <input type="hidden" name="main_image_current_path[]" value="<?= htmlspecialchars($item['image'] ?? '') ?>">
                                <div class="image-preview-container">
                                    <?php if (!empty($item['image'])): ?>
                                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="Image Preview" onerror="this.src='https://placehold.co/60x60/ccc/333?text=Gambar';" />
                                    <?php endif; ?>
                                </div>
                                <button type="button" class="btn btn-danger btn-sm ms-2" onclick="removeItem(this)">Hapus</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-primary mt-3" onclick="addMainContentItem()">Tambah Item Utama</button><br /><br />

            <h3 class="mt-4 mb-3">Daftar Konten Sub (Sub Content):</h3>
            <div id="sub-content-list">
                <?php foreach ($data['subContent'] as $index => $item): ?>
                    <div class="content-item">
                        <span class="drag-handle bi bi-grip-vertical"></span> <!-- Drag handle -->
                        <div class="row g-2 align-items-center flex-grow-1">
                            <div class="col-md-4">
                                <label class="form-label visually-hidden">Judul</label>
                                <input type="text" class="form-control" name="sub_title[]" placeholder="Judul Item" value="<?= htmlspecialchars($item['title'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label visually-hidden">Sub Judul</label>
                                <textarea class="form-control" name="sub_subtitle[]" placeholder="Sub Judul/Deskripsi" rows="2" required><?= htmlspecialchars($item['subtitle'] ?? '') ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label visually-hidden">URL Tautan</label>
                                <input type="url" class="form-control" name="sub_link[]" placeholder="URL Tautan (kosongkan jika modal)" value="<?= htmlspecialchars($item['link'] ?? '') ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label visually-hidden">Status Tautan</label>
                                <select class="form-select" name="sub_status[]">
                                    <option value="active" <?= ($item['status'] ?? '') === 'active' ? 'selected' : '' ?>>Tautan Aktif</option>
                                    <option value="modal_error" <?= ($item['status'] ?? '') === 'modal_error' ? 'selected' : '' ?>>Tampilkan Modal Error</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label visually-hidden">Catatan (Opsional)</label>
                                <input type="text" class="form-control" name="sub_note[]" placeholder="Catatan (Opsional)" value="<?= htmlspecialchars($item['note'] ?? '') ?>">
                            </div>
                            <div class="col-md-12 d-flex align-items-center">
                                <label class="form-label mb-0 me-2">Gambar:</label>
                                <input type="file" class="form-control flex-grow-1" name="sub_image_upload[]" accept="image/*" onchange="previewItemImage(this, event)">
                                <input type="hidden" name="sub_image_current_path[]" value="<?= htmlspecialchars($item['image'] ?? '') ?>">
                                <div class="image-preview-container">
                                    <?php if (!empty($item['image'])): ?>
                                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="Image Preview" onerror="this.src='https://placehold.co/60x60/ccc/333?text=Gambar';" />
                                    <?php endif; ?>
                                </div>
                                <button type="button" class="btn btn-danger btn-sm ms-2" onclick="removeItem(this)">Hapus</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-info mt-3" onclick="addSubContentItem()">Tambah Item Sub</button><br /><br />

            <!-- The submit button is now in the nav bar and linked by form="adminForm" -->
        </form>
    </div>

    <script>
        // Function to create or update an image preview for an item
        function previewItemImage(fileInputElement, event) {
            const containerElement = fileInputElement.closest('.col-md-12');
            let previewContainer = containerElement.querySelector('.image-preview-container');
            if (!previewContainer) {
                previewContainer = document.createElement('div');
                previewContainer.className = 'image-preview-container';
                // Insert it before the remove button or at the end of the flex container
                const removeButton = containerElement.querySelector('.btn-danger');
                if (removeButton) {
                    containerElement.insertBefore(previewContainer, removeButton);
                } else {
                    containerElement.appendChild(previewContainer);
                }
            }
            previewContainer.innerHTML = ''; // Clear previous content

            const reader = new FileReader();
            reader.onload = function(){
                const img = document.createElement('img');
                img.src = reader.result;
                img.alt = 'Image Preview';
                img.onerror = function() { this.src = 'https://placehold.co/60x60/ccc/333?text=Gambar'; }; // Fallback for broken image
                previewContainer.appendChild(img);
            };

            if (event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            } else {
                // If file is cleared, show placeholder or nothing
                const currentPathInput = fileInputElement.nextElementSibling; // The hidden input with current path
                if (currentPathInput && currentPathInput.value) {
                    const img = document.createElement('img');
                    img.src = currentPathInput.value;
                    img.alt = 'Image Preview';
                    img.onerror = function() { this.src = 'https://placehold.co/60x60/ccc/333?text=Gambar'; };
                    previewContainer.appendChild(img);
                } else {
                    // Show placeholder if no image and no current path
                    const img = document.createElement('img');
                    img.src = 'https://placehold.co/60x60/ccc/333?text=Gambar';
                    img.alt = 'Placeholder Image';
                    previewContainer.appendChild(img);
                }
            }
        }


        // Function to add a new MAIN CONTENT item input group dynamically
        function addMainContentItem() {
            const container = document.getElementById('main-content-list');
            const newIndex = container.children.length;
            const div = document.createElement('div');
            div.className = 'content-item';

            div.innerHTML = `
                <span class="drag-handle bi bi-grip-vertical"></span>
                <div class="row g-2 align-items-center flex-grow-1">
                    <div class="col-md-4">
                        <label class="form-label visually-hidden">Judul</label>
                        <input type="text" class="form-control" name="main_title[]" placeholder="Judul Item" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label visually-hidden">Sub Judul</label>
                        <textarea class="form-control" name="main_subtitle[]" placeholder="Sub Judul/Deskripsi" rows="2" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label visually-hidden">URL Tautan</label>
                        <input type="url" class="form-control" name="main_link[]" placeholder="URL Tautan (kosongkan jika modal)">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label visually-hidden">Status Tautan</label>
                        <select class="form-select" name="main_status[]">
                            <option value="active">Tautan Aktif</option>
                            <option value="modal_error" selected>Tampilkan Modal Error</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label visually-hidden">Catatan (Opsional)</label>
                        <input type="text" class="form-control" name="main_note[]" placeholder="Catatan (Opsional)">
                    </div>
                    <div class="col-md-12 d-flex align-items-center">
                        <label class="form-label mb-0 me-2">Gambar:</label>
                        <input type="file" class="form-control flex-grow-1" name="main_image_upload[]" accept="image/*" onchange="previewItemImage(this, event)">
                        <input type="hidden" name="main_image_current_path[]" value="">
                        <div class="image-preview-container">
                            <img src="https://placehold.co/60x60/ccc/333?text=Gambar" alt="Placeholder Image" />
                        </div>
                        <button type="button" class="btn btn-danger btn-sm ms-2" onclick="removeItem(this)">Hapus</button>
                    </div>
                </div>
            `;
            container.appendChild(div);
        }

        // Function to add a new SUB CONTENT item input group dynamically
        function addSubContentItem() {
            const container = document.getElementById('sub-content-list');
            const newIndex = container.children.length;
            const div = document.createElement('div');
            div.className = 'content-item';

            div.innerHTML = `
                <span class="drag-handle bi bi-grip-vertical"></span>
                <div class="row g-2 align-items-center flex-grow-1">
                    <div class="col-md-4">
                        <label class="form-label visually-hidden">Judul</label>
                        <input type="text" class="form-control" name="sub_title[]" placeholder="Judul Item" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label visually-hidden">Sub Judul</label>
                        <textarea class="form-control" name="sub_subtitle[]" placeholder="Sub Judul/Deskripsi" rows="2" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label visually-hidden">URL Tautan</label>
                        <input type="url" class="form-control" name="sub_link[]" placeholder="URL Tautan (kosongkan jika modal)">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label visually-hidden">Status Tautan</label>
                        <select class="form-select" name="sub_status[]">
                            <option value="active">Tautan Aktif</option>
                            <option value="modal_error" selected>Tampilkan Modal Error</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label visually-hidden">Catatan (Opsional)</label>
                        <input type="text" class="form-control" name="sub_note[]" placeholder="Catatan (Opsional)">
                    </div>
                    <div class="col-md-12 d-flex align-items-center">
                        <label class="form-label mb-0 me-2">Gambar:</label>
                        <input type="file" class="form-control flex-grow-1" name="sub_image_upload[]" accept="image/*" onchange="previewItemImage(this, event)">
                        <input type="hidden" name="sub_image_current_path[]" value="">
                        <div class="image-preview-container">
                            <img src="https://placehold.co/60x60/ccc/333?text=Gambar" alt="Placeholder Image" />
                        </div>
                        <button type="button" class="btn btn-danger btn-sm ms-2" onclick="removeItem(this)">Hapus</button>
                    </div>
                </div>
            `;
            container.appendChild(div);
        }

        // Function to remove a content item input group (generic for both types)
        function removeItem(buttonElement) {
            const contentItemDiv = buttonElement.closest('.content-item');
            contentItemDiv.remove();
        }

        // Initialize image previews and Sortable for existing items on page load
        document.addEventListener('DOMContentLoaded', () => {
            // Initialize previews for existing main content images
            document.querySelectorAll('#main-content-list .content-item').forEach(item => {
                const imgElement = item.querySelector('.image-preview-container img');
                const currentPathInput = item.querySelector('input[name="main_image_current_path[]"]');
                if (imgElement && currentPathInput && currentPathInput.value) {
                    imgElement.src = currentPathInput.value;
                    imgElement.onerror = function() { this.src = 'https://placehold.co/60x60/ccc/333?text=Gambar'; };
                } else if (imgElement) {
                    imgElement.src = 'https://placehold.co/60x60/ccc/333?text=Gambar';
                }
            });

            // Initialize previews for existing sub content images
            document.querySelectorAll('#sub-content-list .content-item').forEach(item => {
                const imgElement = item.querySelector('.image-preview-container img');
                const currentPathInput = item.querySelector('input[name="sub_image_current_path[]"]');
                if (imgElement && currentPathInput && currentPathInput.value) {
                    imgElement.src = currentPathInput.value;
                    imgElement.onerror = function() { this.src = 'https://placehold.co/60x60/ccc/333?text=Gambar'; };
                } else if (imgElement) {
                    imgElement.src = 'https://placehold.co/60x60/ccc/333?text=Gambar';
                }
            });


            // Initialize Sortable for both lists
            const mainContentList = document.getElementById('main-content-list');
            const subContentList = document.getElementById('sub-content-list');

            if (mainContentList) {
                new Sortable(mainContentList, {
                    animation: 150,
                    handle: '.drag-handle', // Specify which element is the drag handle
                    ghostClass: 'sortable-ghost', // Class name for the drop placeholder
                    forceFallback: true, // Use fallback for all browsers
                    onEnd: function (evt) {
                        // This reorders elements in the DOM, which matches how PHP will receive them
                        // when the form is submitted. No explicit index update needed on client-side.
                    }
                });
            }

            if (subContentList) {
                new Sortable(subContentList, {
                    animation: 150,
                    handle: '.drag-handle', // Specify which element is the drag handle
                    ghostClass: 'sortable-ghost', // Class name for the drop placeholder
                    forceFallback: true, // Use fallback for all browsers
                    onEnd: function (evt) {
                        // Same as above, DOM order reflects POST order
                    }
                });
            }
        });
    </script>
</body>
</html>
