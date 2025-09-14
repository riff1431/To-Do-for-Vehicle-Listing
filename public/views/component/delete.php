<?php
    require_once "../../../autoload.php";
    
    include '../include/header.php';

    use App\Vehicle\VehicleManager;

    $manager = new VehicleManager();

    $id = $_GET['id'] ?? null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm']) && $_POST['confirm'] === 'yes' && $id !== null) {
        $manager->deleteVehicle($id);
        
    }


?>

        <div class="container my-4">
            <h1>Delete Vehicle</h1>
            <p>Are you sure you want to delete <strong></strong>?</p>
            <form action="<?php htmlspecialchars($_SERVER['PHP_SELF'])?>" method="POST">
                <button type="submit" name="confirm" value="yes" class="btn btn-danger">Yes, Delete</button>
                <a href="../index.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>

    </body>
</html>