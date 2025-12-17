<?php
include('constants.php');

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['message']) && isset($data['sender'])) {
    $message = $data['message'];
    $sender = $data['sender'];

    $sql = "INSERT INTO messages (sender, message) VALUES ('$sender', '$message')";
    $res = mysqli_query($conn, $sql);

    if ($res) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to send message']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
}
?>
