<?php
    require_once "../../../autoload.php";
    include '../include/header.php';


    use App\Vehicle\VehicleManager;

    $manager = new VehicleManager();

    // Initialize or configure anything before handling POST request if needed
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name  = $_POST['name'] ?? '';
        $type  = $_POST['type'] ?? '';
        $price = $_POST['price'] ?? '';
        $image = $_POST['image'] ?? '';

        if ($name && $type && $price && $image) {
            $manager->addVehicle([
                'name'  => $name,
                'type'  => $type,
                'price' => $price,
                'image' => $image
            ]);

        }
    }
?>

        <div class="container my-4">
            <h1>Add Vehicle</h1>
            <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST">
                <div class="mb-3">
                    <label class="form-label">Vehicle Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Vehicle Type</label>
                    <input type="text" name="type" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" name="price" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Image URL</label>
                    <input type="text" name="image" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Add Vehicle</button>
            </form>
        </div>
    </body>
</html>
