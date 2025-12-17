<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        /* CSS untuk Footer */
        .footer {
            background-color: #333; /* Warna latar belakang gelap */
            color: #fff; /* Warna teks putih */
            text-align: center; /* Teks di tengah */
            padding: 20px 0; /* Ruang di atas dan bawah */
            position: relative; /* Posisi relatif untuk footer */
            bottom: 0; /* Menempel di bagian bawah */
            width: 100%; /* Lebar penuh */
        }

        .footer-link {
            color: #4CAF50; /* Warna link hijau */
            text-decoration: none; /* Menghilangkan garis bawah */
        }

        .footer-link:hover {
            text-decoration: underline; /* Garis bawah saat hover */
        }
    </style>
</head>
<body>
    <!-- Konten lainnya di sini -->

    <!-- Footer Section -->
    <div class="footer">
        <p>Developed By - <a href="#" class="footer-link">Ikmal Hanaan Zikri</a></p>
    </div>

    <script>
        // Fungsi untuk menampilkan waktu saat ini
        function updateTime() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0'); // Menambahkan nol di depan jika perlu
            const minutes = String(now.getMinutes()).padStart(2, '0'); // Menambahkan nol di depan jika perlu
            const seconds = String(now.getSeconds()).padStart(2, '0'); // Menambahkan nol di depan jika perlu
            const timeString = `${hours}:${minutes}:${seconds}`; // Format waktu

            // Mengatur teks di elemen dengan id 'current-time'
            document.getElementById('current-time').textContent = timeString;
        }

        // Memperbarui waktu setiap detik
        setInterval(updateTime, 1000);
        updateTime(); // Memanggil fungsi sekali untuk menampilkan waktu segera

        // Ambil semua item di sidebar
        const sidebarItems = document.querySelectorAll('.sidebar ul li');

        sidebarItems.forEach(item => {
            item.addEventListener('click', () => {
                // Hapus kelas 'active' dari semua item
                sidebarItems.forEach(i => i.classList.remove('active'));
                // Tambahkan kelas 'active' pada item yang diklik
                item.classList.add('active');
            });
        });
    </script>
</body>
</html>