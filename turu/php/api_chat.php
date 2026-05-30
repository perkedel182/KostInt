<?php
$host = 'localhost';
$user = 'root'; 
$pass = '';
$db = 'db_kostint';

error_reporting(0);
$conn = @new mysqli($host, $user, $pass, $db);

if (isset($_GET['api']) && $_GET['api'] === 'chat') {
    header('Content-Type: application/json');
    $method = $_SERVER['REQUEST_METHOD'];
    
  if ($conn->connect_error) {
        echo json_encode(['status' => 'error', 'message' => 'Koneksi database gagal.']);
        exit;
    }

    if ($method === 'GET') {
        $result = @$conn->query("SELECT * FROM chats ORDER BY id ASC");
        $chats = [];
        if ($result) {
            while($row = $result->fetch_assoc()) {
                $chats[] = $row;
            }
        }
        echo json_encode(['status' => 'success', 'data' => $chats]);
        
    } elseif ($method === 'POST') {
        $input_data = json_decode(file_get_contents('php://input'), true);
        
        date_default_timezone_set('Asia/Jakarta'); 
        $time = date('H:i');
        $sender = 'Pemilik'; 
        
        $stmt = @$conn->prepare("INSERT INTO chats (sender, text, time) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sss", $sender, $input_data['text'], $time);
            if($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Pesan terkirim']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal mengirim pesan']);
            }
        }
    } elseif ($method === 'PUT') {
        $input_data = json_decode(file_get_contents('php://input'), true);
        $id = $_GET['id'];
        $stmt = @$conn->prepare("UPDATE chats SET text=? WHERE id=?");
        if ($stmt) {
            $stmt->bind_param("si", $input_data['text'], $id);
            if($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Pesan diperbarui']);
            }
        }
    } elseif ($method === 'DELETE') {
        $id = $_GET['id'];
        $stmt = @$conn->prepare("DELETE FROM chats WHERE id=?");
        if ($stmt) {
            $stmt->bind_param("i", $id);
            if($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Pesan dihapus']);
            }
        }
    } 
    exit; 
}
?>
