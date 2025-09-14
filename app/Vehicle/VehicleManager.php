<?php
    namespace App\Vehicle;

    class VehicleManager {

        private $dataFile = __DIR__ . "/../../data/vehicles.json";

        // Add Vehicle
        public function addVehicle($data) {
            $vehicles = $this->getVehicles();
            $vehicles[] = $data;
            $DataStore = file_put_contents($this->dataFile, json_encode($vehicles, JSON_PRETTY_PRINT));
            if(!empty($DataStore)){
                // Vehicle successfully added.
                header("Location: ../../../index.php");
                exit;
            }
        }

        // Edit Vehicle
        public function editVehicle($id, $data) {
            $vehicles = $this->getVehicles();
            if (isset($vehicles[$id])) {
                $vehicles[$id] = $data;
                $DataUpdateStore = file_put_contents($this->dataFile, json_encode($vehicles, JSON_PRETTY_PRINT));
                if(!empty($DataUpdateStore)){
                    // Vehicle successfully update.
                    header("Location: ../../../index.php");
                    exit;
                }
            }
        }

        // Delete Vehicle 
        public function deleteVehicle($id) {
            $vehicles = $this->getVehicles();
            if (isset($vehicles[$id])) {
                unset($vehicles[$id]);
                $DataDelete = file_put_contents($this->dataFile, json_encode(array_values($vehicles), JSON_PRETTY_PRINT));
                if(!empty($DataDelete)){
                    // Vehicle successfully update.
                    header("Location: ../../../index.php");
                    exit;
                }
            }
        }

        // View Vehicle  
        public function getVehicles() {
            if (!file_exists($this->dataFile)) {
                return [];
            }
            $json = file_get_contents($this->dataFile);
            return json_decode($json, true) ?? [];
        }

        // Implement abstract method
        public function getDetails() {
            return "Vehicle details implementation.";
        }
    }
