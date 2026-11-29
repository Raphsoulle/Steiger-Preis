<?php

require_once __DIR__ . '/../config/paths.php';


file_put_contents(CAMERA_FILE, '');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['Username'];
    $url = $_POST['Email'];
    $coordinates = $_POST['Coordinates'];
    $nearest_ambulance_station = $_POST['CoordinatesAmbulance'];

    $data = "$username\n$url\n$coordinates\n$nearest_ambulance_station";
    
    file_put_contents(CAMERA_FILE, $data, FILE_APPEND | LOCK_EX);
}
?>