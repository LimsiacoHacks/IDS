<?php
header('Content-Type: application/json');

$sensor = $_POST['sensor'] ?? 'PIR_LivingRoom';
$state = $_POST['state'] ?? 'off';


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "app_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "error" => "Database connection failed"]);
    exit();
}


$conn->query("CREATE TABLE IF NOT EXISTS sensors (
    sensor VARCHAR(50) PRIMARY KEY,
    state ENUM('on','off') DEFAULT 'off',
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");


$stmt = $conn->prepare("INSERT INTO sensors (sensor, state) VALUES (?, ?) 
                        ON DUPLICATE KEY UPDATE state = VALUES(state)");
$stmt->bind_param("ss", $sensor, $state);
$stmt->execute();
$stmt->close();
$conn->close();

if (!file_exists('sensor_states')) mkdir('sensor_states');
file_put_contents("sensor_states/$sensor.txt", $state);

$esp32_ip = '192.168.137.176'; // replace with your ESP32 IP address
file_get_contents("http://$esp32_ip/set?state=$state");

echo json_encode(['success' => true, 'sensor' => $sensor, 'state' => $state]);
?>
