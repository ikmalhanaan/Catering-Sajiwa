<?php
include('constants.php');

$sql = "SELECT * FROM messages ORDER BY created_at ASC";
$res = mysqli_query($conn, $sql);

$messages = [];
if (mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        $messages[] = $row;
    }
}

echo json_encode($messages);
?>
