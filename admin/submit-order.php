<?php
include('../config/constants.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $customer_contact = mysqli_real_escape_string($conn, $_POST['customer_contact']);
    $order_details = mysqli_real_escape_string($conn, $_POST['order_details']);

    // Simpan customer jika belum ada
    $query_check = "SELECT * FROM customers WHERE customer_contact = '$customer_contact'";
    $result_check = mysqli_query($conn, $query_check);

    if (mysqli_num_rows($result_check) == 0) {
        $query_customer = "INSERT INTO customers (customer_name, customer_contact) 
                           VALUES ('$customer_name', '$customer_contact')";
        mysqli_query($conn, $query_customer);
    }

    // Simpan detail order
    $query_order = "INSERT INTO orders (customer_contact, order_details) 
                    VALUES ('$customer_contact', '$order_details')";
    mysqli_query($conn, $query_order);

    header('Location: thank_you.php');
    exit();
}
?>
