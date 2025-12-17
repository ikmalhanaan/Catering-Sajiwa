<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="header">
        <div class="date" id="current-time"></div>
    </div>

    <style>
        .header h1 {
            margin: 0; /* Menghilangkan margin pada header */
        }
        h1 {
            margin: 0; /* Menghilangkan margin pada h1 kedua */
        }
        .admin-table {
            margin-top: 20px; /* Memberikan jarak atas pada tabel */
        }
        .tbl-full {
            width: 100%; /* Memastikan tabel menggunakan lebar penuh */
            border-collapse: collapse; /* Menghilangkan jarak antara sel */
        }
        .tbl-full th, .tbl-full td {
            padding: 10px; /* Memberikan padding pada sel */
            text-align: left; /* Mengatur teks ke kiri */
            border: 1px solid #ddd; /* Menambahkan border pada sel */
        }
        .tbl-full th {
            background-color: #f4f4f4; /* Warna latar belakang untuk header */
            font-weight: bold; /* Menebalkan teks header */
        }
        .tbl-full tr:nth-child(even) {
            background-color: #f9f9f9; /* Warna latar belakang untuk baris genap */
        }
        .tbl-full tr:hover {
            background-color: #f1f1f1; /* Warna latar belakang saat hover */
        }
        .actions a {
            margin-right: 5px; /* Memberikan jarak antar tombol aksi */
        }
        .btn-primary, .btn-update, .btn-delete {
            padding: 5px 10px; /* Memberikan padding pada tombol */
            text-decoration: none; /* Menghilangkan garis bawah pada tautan */
            border-radius: 5px; /* Membuat sudut tombol melengkung */
        }
        .btn-primary {
            background-color: #007bff; /* Warna latar belakang untuk tombol tambah */
            color: white; /* Warna teks untuk tombol tambah */
        }
        .btn-update {
            background-color: #28a745; /* Warna latar belakang untuk tombol update */
            color: white; /* Warna teks untuk tombol update */
        }
        .btn-delete {
            background-color: #dc3545; /* Warna latar belakang untuk tombol delete */
            color: white; /* Warna teks untuk tombol delete */
        }

        /* Styling untuk status */
        .status-ordered {
            background-color: #f0ad4e; /* Yellow for Ordered */
            color: white;
            padding: 5px;
            border-radius: 3px;
        }
        .status-on-delivery {
            background-color: #5bc0de; /* Blue for On Delivery */
            color: white;
            padding: 5px;
            border-radius: 3px;
        }
        .status-delivered {
            background-color: #28a745; /* Green for Delivered */
            color: white;
            padding: 5px;
            border-radius: 3px;
        }
        .status-cancelled {
            background-color: #dc3545; /* Red for Cancelled */
            color: white;
            padding: 5px;
            border-radius: 3px;
        }
    </style>

    <div class="header">
        <h1>Manage Order</h1> <!-- Menggunakan <h1> untuk judul -->
        <br><br>

        <?php 
            if(isset($_SESSION['update']))
            {
                echo $_SESSION['update'];
                unset($_SESSION['update']);
            }
        ?>
        <br><br>
    </div>

    <div class="admin-table"> <!-- Div baru untuk tabel -->

        <table class="tbl-full">
            <tr>
                <th>S.N.</th>
                <th>Food</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Order Date</th>
                <th>Status</th>
                <th>Customer Name</th>
                <th>Customer Contact</th>
                <th>Email</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>

            <?php
                // Exclude orders that are cancelled
                $sql = "SELECT * FROM tbl_order WHERE status != 'Cancelled' ORDER BY id DESC";
                $res = mysqli_query($conn, $sql);
                $count = mysqli_num_rows($res);
                $sn = 1;

                if($count > 0) {
                    while($row = mysqli_fetch_assoc($res)) {
                        $id = $row['id'];
                        $food = $row['food'];
                        $price = $row['price'];
                        $qty = $row['qty'];
                        $total = $row['total'];
                        $order_date = $row['order_date'];
                        $status = $row['status'];
                        $customer_name = $row['customer_name'];
                        $customer_contact = $row['customer_contact'];
                        $customer_email = $row['customer_email'];
                        $customer_address = $row['customer_address'];

                        // Apply status styling
                        $status_class = '';
                        if($status == 'Ordered') {
                            $status_class = 'status-ordered';
                        } elseif($status == 'On Delivery') {
                            $status_class = 'status-on-delivery';
                        } elseif($status == 'Delivered') {
                            $status_class = 'status-delivered';
                        } elseif($status == 'Cancelled') {
                            $status_class = 'status-cancelled';
                        }
                        ?>
                        <tr>
                            <td><?php echo $sn++; ?></td>
                            <td><?php echo $food; ?></td>
                            <td><?php echo $price; ?></td>
                            <td><?php echo $qty; ?></td>
                            <td><?php echo $total; ?></td>
                            <td><?php echo $order_date; ?></td>
                            <td class="<?php echo $status_class; ?>"><?php echo $status; ?></td>
                            <td><?php echo $customer_name; ?></td>
                            <td><?php echo $customer_contact; ?></td>
                            <td><?php echo $customer_email; ?></td>
                            <td><?php echo $customer_address; ?></td>
                            <td class="actions">
                                <!-- Update Food Button -->
                                <a href="<?php echo SITEURL; ?>admin/update-order.php?id=<?php echo $id; ?>" class="btn-update">
                                    <i class="fas fa-pencil-alt"></i> Update
                                </a>
                                <!-- Delete Food Button -->
                                <a href="<?php echo SITEURL; ?>admin/delete-order.php?id=<?php echo $id; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this order?');">
                                    <i class="fas fa-trash" title="Delete Order"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='12' class='error'>Order Not Available</td></tr>";
                }
            ?>
        </table>
    </div>
</div>
