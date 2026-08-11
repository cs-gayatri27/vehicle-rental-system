<?php
require_once('connection.php');

/**
 * Fetch vehicle by ID.
 */
function getVehicleById($con, int $id): ?array {
    $stmt = $con->prepare("SELECT * FROM vehicle WHERE VEHICLE_ID = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows === 1 ? $result->fetch_assoc() : null;
}

/**
 * Update vehicle details.
 * If $imageFilename is null, image won't be updated.
 */
function updateVehicle($con, int $id, string $name, string $fuel, int $capacity, float $price, string $available, ?string $imageFilename = null): bool {
    if ($imageFilename !== null) {
        $stmt = $con->prepare("UPDATE vehicle SET VEHICLE_NAME = ?, FUEL_TYPE = ?, CAPACITY = ?, PRICE = ?, AVAILABLE = ?, IMAGE = ? WHERE VEHICLE_ID = ?");
        $stmt->bind_param('ssidssi', $name, $fuel, $capacity, $price, $available, $imageFilename, $id);
    } else {
        $stmt = $con->prepare("UPDATE vehicle SET VEHICLE_NAME = ?, FUEL_TYPE = ?, CAPACITY = ?, PRICE = ?, AVAILABLE = ? WHERE VEHICLE_ID = ?");
        $stmt->bind_param('ssidsi', $name, $fuel, $capacity, $price, $available, $id);
    }
    return $stmt->execute();
}

$errors = [];
$vehicle = null;

// Validate and fetch vehicle ID from GET
if (empty($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid vehicle ID.");
}

$vehicle_id = (int)$_GET['id'];

// Fetch existing vehicle data
$vehicle = getVehicleById($con, $vehicle_id);
if (!$vehicle) {
    die("Vehicle not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['vehicle_name'] ?? '');
    $fuel = trim($_POST['fuel_type'] ?? '');
    $capacity = filter_var($_POST['capacity'] ?? '', FILTER_VALIDATE_INT);
    $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
    $available = ($_POST['available'] ?? '') === 'Y' ? 'Y' : 'N';

    // Validate inputs
    if ($name === '') $errors[] = "Vehicle name is required.";
    if ($fuel === '') $errors[] = "Fuel type is required.";
    if ($capacity === false || $capacity < 1) $errors[] = "Capacity must be a positive integer.";
    if ($price === false || $price < 0) $errors[] = "Price must be a non-negative number.";

    // Handle image upload
    $imageFilename = null;
    if (isset($_FILES['vehicle_image']) && $_FILES['vehicle_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $fileTmpPath = $_FILES['vehicle_image']['tmp_name'];
        $fileName = basename($_FILES['vehicle_image']['name']);
        $fileType = mime_content_type($fileTmpPath);
        $fileSize = $_FILES['vehicle_image']['size'];

        if (!in_array($fileType, $allowedTypes)) {
            $errors[] = "Only JPG, PNG, and GIF images are allowed.";
        } elseif ($fileSize > 2 * 1024 * 1024) { // 2MB max
            $errors[] = "Image size must be less than 2MB.";
        } else {
            $ext = pathinfo($fileName, PATHINFO_EXTENSION);
            $newFileName = 'vehicle_' . $vehicle_id . '_' . time() . '.' . $ext;
            $uploadDir = __DIR__ . '/uploads/vehicles/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $destPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $imageFilename = $newFileName;

                // Delete old image if exists and different
                if (!empty($vehicle['IMAGE']) && file_exists($uploadDir . $vehicle['IMAGE']) && $vehicle['IMAGE'] !== $imageFilename) {
                    unlink($uploadDir . $vehicle['IMAGE']);
                }
            } else {
                $errors[] = "Failed to upload image.";
            }
        }
    }

    if (empty($errors)) {
        if (updateVehicle($con, $vehicle_id, $name, $fuel, $capacity, $price, $available, $imageFilename)) {
            header("Location: adminvehicle.php");
            exit();
        } else {
            $errors[] = "Failed to update vehicle. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Edit Vehicle</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: #f1f5f9;
            padding: 20px;
        }
        form {
            max-width: 450px;
            margin: 0 auto;
            background: #1e293b;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #38bdf8;
            user-select: none;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
        }
        input, select {
            width: 100%;
            padding: 10px 12px;
            margin-top: 5px;
            border-radius: 6px;
            border: none;
            font-size: 16px;
            background: #334155;
            color: #f1f5f9;
        }
        input:focus, select:focus {
            outline: 2px solid #38bdf8;
            background: #475569;
        }
        button {
            margin-top: 25px;
            padding: 12px;
            width: 100%;
            background: #38bdf8;
            border: none;
            color: #0f172a;
            font-weight: 700;
            font-size: 18px;
            cursor: pointer;
            border-radius: 6px;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background: #0ea5e9;
            color: #e0f2fe;
        }
        a.back-link {
            display: block;
            margin: 20px auto 0;
            width: max-content;
            color: #38bdf8;
            text-decoration: none;
            font-weight: 600;
            user-select: none;
            text-align: center;
        }
        a.back-link:hover {
            text-decoration: underline;
        }
        .error-list {
            background: #ef4444;
            color: #fff;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .error-list ul {
            margin: 0;
            padding-left: 20px;
        }
        img.current-image {
            max-width: 200px;
            display: block;
            margin-top: 10px;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(56, 189, 248, 0.7);
        }
    </style>
</head>
<body>

<h1>Edit Vehicle</h1>

<?php if (!empty($errors)): ?>
    <div class="error-list" role="alert">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="" enctype="multipart/form-data">
    <label for="vehicle_name">Vehicle Name:</label>
    <input type="text" name="vehicle_name" id="vehicle_name" value="<?= htmlspecialchars($_POST['vehicle_name'] ?? $vehicle['VEHICLE_NAME']) ?>" required />

    <label for="fuel_type">Fuel Type:</label>
    <input type="text" name="fuel_type" id="fuel_type" value="<?= htmlspecialchars($_POST['fuel_type'] ?? $vehicle['FUEL_TYPE']) ?>" required />

    <label for="capacity">Capacity (people):</label>
    <input type="number" name="capacity" id="capacity" value="<?= htmlspecialchars($_POST['capacity'] ?? $vehicle['CAPACITY']) ?>" min="1" required />

    <label for="price">Price (NPR):</label>
    <input type="number" step="0.01" name="price" id="price" value="<?= htmlspecialchars($_POST['price'] ?? $vehicle['PRICE']) ?>" min="0" required />

    <label for="available">Available:</label>
    <select name="available" id="available" required>
        <option value="Y" <?= (($_POST['available'] ?? $vehicle['AVAILABLE']) === 'Y') ? 'selected' : '' ?>>Yes</option>
        <option value="N" <?= (($_POST['available'] ?? $vehicle['AVAILABLE']) === 'N') ? 'selected' : '' ?>>No</option>
    </select>

    <label for="vehicle_image">Vehicle Image:</label>
    <input type="file" name="vehicle_image" id="vehicle_image" accept="image/*" />
    <?php if (!empty($vehicle['IMAGE'])): ?>
        <img src="uploads/vehicles/<?= htmlspecialchars($vehicle['IMAGE']) ?>" alt="Current Vehicle Image" class="current-image" />
    <?php endif; ?>

    <button type="submit">Update Vehicle</button>
</form>

<a href="adminvehicle.php" class="back-link">← Back to Vehicle List</a>

</body>
</html>
