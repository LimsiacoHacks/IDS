<?php
session_start();
require 'conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$query = $conn->prepare("SELECT FULLNAME, EMAIL, CONTACT_NUM FROM users WHERE id = ?");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();

$fullname = htmlspecialchars($user['FULLNAME']);
$email = htmlspecialchars($user['EMAIL']);
$contact = htmlspecialchars($user['CONTACT_NUM']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IDS - Intrusion Detection System</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #333;
    margin: 0;
    color: #fff;
}

.header {
    display: flex;
    align-items: center;
    padding: 20px;
    background-color: #222;
    justify-content: space-between;
}

.header img { width: 100px; }
.header h1 { font-size: 20px; }

.container {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    width: 80%;
    max-width: 1000px;
    margin: 30px auto;
}

.box {
    background-color: #222;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    transition: transform 0.3s;
    cursor: pointer;
    min-height: 90px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
}

.box:hover { transform: translateY(-10px); background-color: #f57c00; }
.box i { font-size: 40px; color: #FFA500; margin-bottom: 8px; }
.box p { margin: 0; font-size: 16px; }

button {
    width: 10%;
    padding: 12px;
    background-color: #FFA500;
    color: white;
    border: none;
    border-radius: 5px;
    margin: 10px;
    cursor: pointer;
    font-size: 16px;
    box-sizing: border-box;
}
button:hover { background-color: #e87e00; }

.modal {
    display: none;
    position: fixed;
    z-index: 1;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
    overflow: auto;
    padding-top: 60px;
}

.modal-content {
    background-color: #222;
    margin: 5% auto;
    padding: 20px;
    border-radius: 10px;
    width: 80%;
    max-width: 800px;
    text-align: center;
    color: white;
    border: 2px solid #f57c00;
}

.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}
.close:hover { color: #f57c00; }

.modal h2 { margin-top: 0; color: #f57c00; }
.modal p { font-size: 18px; }

.sensor-status-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 8px;
    color: white;
}
.sensor-status-table th, .sensor-status-table td { padding: 12px; text-align: left; }
.sensor-status-table th { background-color: #444; border-radius: 8px; }
.sensor-status-table tr { background-color: #222; }
.sensor-status-table tr:hover { background-color: #333; }

.switch {
    position: relative;
    display: inline-block;
    width: 60px;
    height: 34px;
    margin-top: 15px;
}
.switch input { opacity: 0; width: 0; height: 0; }
.slider {
    position: absolute;
    cursor: pointer;
    top: 0; left: 0; right: 0; bottom: 0;
    background-color: #ccc;
    transition: .4s;
    border-radius: 34px;
}
.slider:before {
    position: absolute;
    content: "";
    height: 26px;
    width: 26px;
    left: 4px;
    bottom: 4px;
    background-color: white;
    border-radius: 50%;
    transition: .4s;
}
input:checked + .slider { background-color: #2196F3; }
input:checked + .slider:before { transform: translateX(26px); }

.modal-center { text-align: center; }

.profile-button-wrapper { text-align: center; margin-top: 8px; }
.profile-button-wrapper .btn-inline {
    display: inline-block; margin: 0 6px; padding: 8px 14px;
    background: #FFA500; color: #fff; border-radius: 6px;
    border: none; cursor: pointer; font-size: 14px;
}
.profile-button-wrapper .btn-inline:hover { background: #e87e00; }

.settings-separator {
    width: 50%; height: 1px;
    background: #555;
    margin: 18px auto;
    border: none;
}

.hidden { display: none; }

.left-nav { display: flex; align-items: center; gap: 20px; }

.profile-dropdown { position: relative; }
.profile-btn {
    background: none; border: none; color: #FFA500;
    font-size: 16px; cursor: pointer;
    display: flex; align-items: center; gap: 6px;
    font-weight: bold; transition: color 0.3s;
}
.profile-btn:hover { color: #fff; }
.profile-menu {
    display: none; position: absolute; top: 30px; left: 0;
    background-color: #222; border: 1px solid #444; border-radius: 8px;
    min-width: 160px; z-index: 10;
    box-shadow: 0px 4px 8px rgba(0,0,0,0.3);
}
.profile-menu a {
    display: block; padding: 10px 14px; color: #fff;
    text-decoration: none; font-size: 14px; transition: background 0.3s;
}
.profile-menu a:hover { background-color: #f57c00; }
.profile-dropdown:hover .profile-menu { display: block; }

/* Responsive Modals */
@media (max-width: 768px) {
    .modal-content { width: 90%; margin: 10% auto; padding: 15px; font-size: 14px; }
    .box { min-height: 80px; font-size: 14px; padding: 15px; }
    .box i { font-size: 32px; margin-bottom: 6px; }
    button, .modal-content button { width: 80%; padding: 10px; font-size: 14px; }
    input[type="tel"] { width: 100%; padding: 8px; font-size: 14px; }
}
@media (max-width: 480px) {
    .container { grid-template-columns: 1fr; width: 95%; margin: 20px auto; }
    .header h1 { font-size: 18px; }
    .profile-btn { font-size: 14px; }
    .modal-content { width: 95%; padding: 10px; }
    .switch { width: 50px; height: 28px; }
    .switch .slider:before { height: 22px; width: 22px; left: 3px; bottom: 3px; }
}
</style>
</head>
<body>
<div class="header">
    <div class="left-nav">
        <img src="img/logo2.png" alt="Logo">
        <div class="profile-dropdown">
            <button class="profile-btn">
                <i class="fas fa-user-circle"></i> <?= $fullname ?>
            </button>
            <div class="profile-menu">
                <hr>
                <a href="profile.php"><i class="fas fa-id-badge"></i> View Profile</a>
            </div>
        </div>
    </div>
    <h1>Intrusion Detection Tracker</h1>
</div>

<div class="container">
    <div class="box" onclick="openModal('dialModal')"><i class="fas fa-phone-alt"></i><p>Dial</p></div>
    <div class="box" onclick="openModal('motionHistoryModal')"><i class="fas fa-history"></i><p>Motion History</p></div>
    <div class="box" onclick="openModal('sensorHealthModal')"><i class="fas fa-heartbeat"></i><p>Sensor Status</p></div>
    <div class="box" onclick="openModal('settingsModal')"><i class="fas fa-cogs"></i><p>Settings</p></div>
    <div class="box" onclick="openModal('logOutModal')"><i class="fas fa-sign-out-alt"></i><p>Log Out</p></div>
</div>

<!-- Dial Modal -->
<div id="dialModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('dialModal')">&times;</span>
        <span class="back-button" onclick="backToIntruderAlert()">&larr;</span>
        <h2>Dial</h2>
        <p>Enter a custom phone number:</p>
        <form action="dial_num.php" method="POST">
            <input type="tel" id="phoneNumber" name="phoneNumber" placeholder="Enter phone number" required>
            <button type="submit" class="modal-button">Call</button>
        </form>
        <button class="modal-button" style="margin-top:20px;" onclick="window.location.href='tel:911'">Call 911</button>
    </div>
</div>

<!-- Motion History Modal -->
<div id="motionHistoryModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('motionHistoryModal')">&times;</span>
        <h2>Motion History</h2>
        <div style="max-height: 400px; overflow-y: auto; border-radius: 8px;">
            <table border="1" style="width: 100%; color: white; border-collapse: collapse;">
                <tr>
                    <th>ID</th><th>Location</th><th>Timestamp</th><th>Action</th>
                </tr>
                <tbody id="motionHistoryBody">
                    <?php
                    $conn = new mysqli("localhost", "root", "", "app_db");
                    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
                        $delete_id = intval($_POST["delete_id"]);
                        $conn->query("DELETE FROM motion_alerts WHERE id = $delete_id");
                    }
                    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["clear_all"])) {
                        $conn->query("DELETE FROM motion_alerts");
                    }
                    $sql = "SELECT id, location, timestamp FROM motion_alerts ORDER BY timestamp DESC";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>" . $row["id"] . "</td>
                                    <td>" . htmlspecialchars($row["location"]) . "</td>
                                    <td>" . $row["timestamp"] . "</td>
                                    <td style='text-align:center; vertical-align:middle;'>
                                        <form method='POST' style='margin:0;' onsubmit='return confirm(\"Delete this record?\");'>
                                            <input type='hidden' name='delete_id' value='" . $row["id"] . "'>
                                            <button type='submit' style='background-color:#FF0000;color:white;padding:10px 45px;border:none;border-radius:6px;cursor:pointer;font-size:14px;margin:auto;'>Delete</button>
                                        </form>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No Motion Alerts</td></tr>";
                    }
                    $conn->close();
                    ?>
                </tbody>
            </table>
            <form method="POST" style="text-align:center; margin-top:20px;" onsubmit="return confirm('Are you sure you want to delete all motion history?');">
                <button type="submit" name="clear_all" style="background-color:#FF0000;color:white;padding:10px 20px;border:none;border-radius:8px;cursor:pointer;font-size:16px;">Clear All</button>
            </form>
        </div>
    </div>
</div>

<!-- Sensor Status Modal -->
<div id="sensorHealthModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('sensorHealthModal')">&times;</span>
        <h2>Sensor Status</h2>
        <table class="sensor-status-table">
            <thead>
                <tr><th>Sensor</th><th>Status</th><th>Last Response</th></tr>
            </thead>
            <tbody>
                <?php
                $conn = new mysqli("localhost", "root", "", "app_db");
                $sensors = ["PIR_LivingRoom" => "PIR Sensor (Living Room)"];
                foreach ($sensors as $id => $name) {
                    $sql = "SELECT status, last_ping FROM sensor_status WHERE sensor='" . $conn->real_escape_string($id) . "'";
                    $result = $conn->query($sql);
                    if ($result && $row = $result->fetch_assoc()) {
                        $status = $row['status']; $last_ping = $row['last_ping'];
                        $status_display = ($status=='online'||$status=='connected') ? "<span style='color:#0f0;font-weight:bold;'>🟢 $status</span>" : "<span style='color:#c00;font-weight:bold;'>🔴 Offline</span>";
                        $last_response = $last_ping ? floor((time()-strtotime($last_ping))/60) . " min ago" : "No Response";
                        echo "<tr><td>$name</td><td>$status_display</td><td>$last_response</td></tr>";
                    } else { echo "<tr><td>$name</td><td><span style='color:#c00;font-weight:bold;'>🔴 Offline</span></td><td>No Response</td></tr>"; }
                }
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Settings Modal -->
<div id="settingsModal" class="modal">
    <div class="modal-content modal-center">
        <span class="close" onclick="closeModal('settingsModal')">&times;</span>
        <h2>Settings</h2>
        <hr class="settings-separator">
        <div style="text-align:center;">
            <label class="switch">
                <input type="checkbox" id="sensorToggle" onchange="toggleSensor(this)">
                <span class="slider"></span>
            </label>
            <p id="sensorStatusText" style="margin-top:10px;">Sensor is OFF</p>
        </div>
    </div>
</div>

<!-- Log Out Modal -->
<div id="logOutModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('logOutModal')">&times;</span>
        <h2>Log Out</h2>
        <p>Are you sure you want to log out?</p>
        <button><a href="login.php" style="color:white;text-decoration:none;">Logout</a></button>
        <button onclick="closeModal('logOutModal')">Cancel</button>
    </div>
</div>

<!-- Intruder Alert Modal -->
<div id="intruderAlertModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('intruderAlertModal')">&times;</span>
        <h2>🚨INTRUDER ALERT!🚨</h2>
        <p>New motion detected!</p>
        <p id="alertLocation"></p>
        <p id="alertTimestamp"></p>
        <button class="modal-button" onclick="handleDialClick()">Dial</button>
    </div>
</div>

<script>
let lastAlertId = null;
function openModal(id){document.getElementById(id).style.display="block";}
function closeModal(id){document.getElementById(id).style.display="none";}
function handleDialClick(){closeModal('intruderAlertModal'); openModal('dialModal');}
function backToIntruderAlert(){closeModal('dialModal'); openModal('intruderAlertModal');}

function toggleSensor(cb){
    const state = cb.checked ? 'on':'off';
    document.getElementById('sensorStatusText').innerText='Sensor is '+state.toUpperCase();
    fetch('toggle_sensor.php',{method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'state='+encodeURIComponent(state)+'&sensor=PIR_LivingRoom'}).then(r=>r.json()).then(j=>console.log(j)).catch(e=>console.error(e));
}

window.addEventListener('load', ()=>{
    fetch('get_sensor_state.php?sensor=PIR_LivingRoom').then(r=>r.json()).then(d=>{
        const cb=document.getElementById('sensorToggle'); if(cb) cb.checked=(d.state==='on');
        const txt=document.getElementById('sensorStatusText'); if(txt) txt.innerText='Sensor is '+(d.state||'OFF').toUpperCase();
    }).catch(e=>console.error(e));
});

function fetchMotionAlerts(){
    fetch('motion_alerts.php').then(r=>r.json()).then(data=>{
        if(data.id && data.id!==lastAlertId){
            lastAlertId=data.id;
            document.getElementById('alertLocation').innerText='Location: '+data.location;
            document.getElementById('alertTimestamp').innerText='Timestamp: '+data.timestamp;
            openModal('intruderAlertModal');
            if(navigator.vibrate) navigator.vibrate(200);
        }
    }).catch(e=>console.error(e));
}
setInterval(fetchMotionAlerts,3000);
</script>
</body>
</html>
