<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['addcar'])) {
    require_once('connection.php');

    echo "<pre>";
    print_r($_FILES['image']);
    echo "</pre>";

    $img_name = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $error = $_FILES['image']['error'];

    if ($error === 0) {
        $img_ex = pathinfo($img_name, PATHINFO_EXTENSION);
        $img_ex_lc = strtolower($img_ex);

        $allowed_exs = array("jpg", "jpeg", "png", "webp", "svg");

        if (in_array($img_ex_lc, $allowed_exs)) {
            $new_img_name = uniqid("IMG-", true) . '.' . $img_ex_lc;
            $img_upload_path = 'images/' . $new_img_name;

            if (move_uploaded_file($tmp_name, $img_upload_path)) {
                // Get form data
                $vehiclename = mysqli_real_escape_string($con, $_POST['vehiclename']);
                $ftype = mysqli_real_escape_string($con, $_POST['ftype']);
                $capacity = (int) $_POST['capacity'];
                $price = (int) $_POST['price'];
                $available = "Y";

                // Insert query
                $query = "INSERT INTO vehicle (VEHICLE_NAME, FUEL_TYPE, CAPACITY, PRICE, VEHICLE_IMG, AVAILABLE)
                          VALUES ('$vehiclename', '$ftype', $capacity, $price, '$new_img_name', '$available')";

                $res = mysqli_query($con, $query);

                if ($res) {
                    echo '<script>alert("New Vehicle Added Successfully!!")</script>';
                    echo '<script>window.location.href = "adminvehicle.php";</script>';
                } else {
                    echo "Database Error: " . mysqli_error($con);
                }
            } else {
                echo '<script>alert("Image upload failed!")</script>';
                echo '<script>window.location.href = "addcar.php";</script>';
            }

        } else {
            echo '<script>alert("Unsupported image format. Only jpg, jpeg, png, webp, svg allowed.")</script>';
            echo '<script>window.location.href = "addcar.php";</script>';
        }
    } else {
        $em = "Unknown file upload error";
        header("Location: addcar.php?error=$em");
    }

} else {
    echo "Form not submitted correctly.";
}
?>
