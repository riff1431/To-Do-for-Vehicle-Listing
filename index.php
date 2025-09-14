<?php
    require_once __DIR__."/autoload.php";

    include './public/views/include/header.php';


    use App\Vehicle\VehicleManager;

    $manager = new VehicleManager();

    $vehicles = $manager->getVehicles();
?>

<div class="container my-4">
    <h1 class="mb-5 pb-4 border-bottom">Vehicle Listing</h1>
    <a href="./public/views/component/add.php" class="btn btn-success mb-5">Add Vehicle</a>
    <div class="row">
        <?php 
            if (!empty($vehicles)):
            
                foreach ($vehicles as $id => $vehicle): 
        ?>
                <div class="col-md-4">
                    <div class="card">
                        <img src="<?= htmlspecialchars($vehicle['image']) ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($vehicle['name']) ?></h5> 
                            <p class="card-text">Type: <?= htmlspecialchars($vehicle['type']) ?></p>
                            <p class="card-text">Price: $<?= htmlspecialchars($vehicle['price']) ?></p>
                            <a href="./public/views/component/edit.php?id=<?= $id ?>" class="btn btn-primary">Edit</a>
                            <a href="./public/views/component/delete.php?id=<?= $id ?>" class="btn btn-danger">Delete</a>
                        </div>
                    </div>
                </div>
        <?php 
                endforeach; 
            else: 
        ?>
            <p class="text-danger">No vehicles added yet.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
