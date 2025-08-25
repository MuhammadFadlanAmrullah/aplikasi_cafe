  <x-app-layout>
    <x-slot name="header">
  
  <img  src="http://127.0.0.1:8000/images/logo_cafe.png " width="500" alt style="text-align:center">

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Table Pesanan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(90deg, #ff6b6b, #feca57);
            padding: 30px;
            text-align: center;
            color: white;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .form-container {
            padding: 30px;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }

        .form-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
        }

        .input-group label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #495057;
        }

        .input-group input,
        .input-group select {
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            outline: none;
        }

        .input-group input:focus,
        .input-group select:focus {
            border-color: #ff6b6b;
            box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.1);
        }

        .button-group {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: #ff6b6b;
            color: white;
        }

        .btn-primary:hover {
            background: #ff5252;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .table-container {
            padding: 30px;
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .table th {
            background: linear-gradient(90deg, #ff6b6b, #feca57);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table td {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
            font-size: 14px;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: #f8f9fa;
            transform: translateX(5px);
        }

        .table tbody tr:nth-child(even) {
            background: #fafafa;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 6px;
        }

        .total-section {
            padding: 20px 30px;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-info {
            font-size: 1.2rem;
            font-weight: 600;
            color: #495057;
        }

        .total-amount {
            color: #ff6b6b;
            font-size: 1.5rem;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #6c757d;
            display: none;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 20px;
            color: #dee2e6;
        }

        @media (max-width: 768px) {
            .form-group {
                grid-template-columns: 1fr;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .table {
                font-size: 12px;
            }
            
            .table th,
            .table td {
                padding: 10px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .total-section {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }

        .form-section {
            margin-bottom: 30px;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .form-section h3 {
            color: #ff6b6b;
            margin-bottom: 20px;
            font-size: 1.3rem;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            z-index: 1000;
            transform: translateX(100%);
            transition: transform 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .notification.success {
            background: #28a745;
            transform: translateX(0);
        }

        .notification.error {
            background: #dc3545;
            transform: translateX(0);
        }

        .currency {
            font-family: 'Courier New', monospace;
            font-weight: 600;
        }

        .food-name {
            font-weight: 600;
            color: #2d3436;
        }

        .customer-name {
            color: #495057;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 Sistem CRUD Pesanan Cafe</h1>
            <p>Kelola data pesanan pelanggan dengan lengkap</p>
        </div>

        <div class="form-container">
            <div class="form-section">
                <h3>📝 Form Input Pesanan Baru</h3>
                <form id="orderForm">
                    <div class="form-group">
                        <div class="input-group">
                            <label for="namaPelanggan">Nama Pelanggan</label>
                            <input type="text" id="namaPelanggan" placeholder="Masukkan nama pelanggan" required>
                        </div>
                        <div class="input-group">
                            <label for="namaPesanan">Nama Pesanan</label>
                            <input type="text" id="namaPesanan" placeholder="Masukkan nama pesanan" required>
                        </div>
                        <div class="input-group">
                            <label for="jenis">Jenis Pesanan</label>
                            <select id="jenis" required>
                                <option value="">Pilih jenis pesanan</option>
                                <option value="Makanan">🍽️ Makanan</option>
                                <option value="Minuman">🥤 Minuman</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label for="total">Total Bayar (Rp)</label>
                            <input type="number" id="total" placeholder="Masukkan total bayar" min="0" required>
                        </div>
                        <div class="input-group">
                            <label for="bayar">Jumlah Bayar (Rp)</label>
                            <input type="number" id="bayar" placeholder="Masukkan jumlah bayar" min="0" required>
                        </div>
                    </div>
                    <div class="button-group">
                        <button type="button" class="btn btn-secondary" onclick="resetForm()">
                            🔄 Reset Form
                        </button>
                        <button type="submit" class="btn btn-primary">
                            💾 Simpan Pesanan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pelanggan</th>
                        <th>Nama Pesanan</th>
                        <th>Jenis</th>
                        <th>Total Bayar</th>
                        <th>Jumlah Bayar</th>
                        <th>Kembalian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="orderTableBody">
                    <!-- Data akan diisi oleh JavaScript -->
                </tbody>
            </table>
            
            <div id="emptyState" class="empty-state">
                <div>📋</div>
                <h3>Belum ada data pesanan</h3>
                <p>Tambahkan pesanan pertama Anda menggunakan form di atas</p>
            </div>
        </div>

        <div class="total-section">
            <div class="total-info">
                Total Pesanan: <span id="totalOrders">0</span>
            </div>
            <div class="total-info">
                Total Pendapatan: <span class="total-amount" id="totalRevenue">Rp 0</span>
            </div>
            <div class="total-info">
                Pelanggan: <span id="totalCustomers">0</span>
            </div>
        </div>
    </div>

    <div id="notification" class="notification"></div>

    <script>
        // Inisialisasi variabel global
        let orders = [];
        let editIndex = -1;

        // Fungsi untuk memuat data dari localStorage
        function loadOrders() {
            try {
                const savedOrders = localStorage.getItem('orders');
                if (savedOrders) {
                    orders = JSON.parse(savedOrders);
                    console.log('Data berhasil dimuat:', orders);
                } else {
                    orders = [];
                    console.log('Tidak ada data tersimpan, menginisialisasi array kosong');
                }
            } catch (error) {
                console.error('Error loading orders:', error);
                orders = [];
            }
        }

        // Fungsi untuk menyimpan data ke localStorage
        function saveOrders() {
            try {
                localStorage.setItem('orders', JSON.stringify(orders));
                console.log('Data berhasil disimpan:', orders);
                return true;
            } catch (error) {
                console.error('Error saving orders:', error);
                showNotification('Gagal menyimpan data!', 'error');
                return false;
            }
        }

        // Format currency
        function formatCurrency(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(amount);
        }

        // Hitung kembalian
        function calculateChange(total, payment) {
            return Math.max(0, payment - total);
        }

        // Tampilkan notifikasi
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            notification.textContent = message;
            notification.className = `notification ${type}`;
            
            setTimeout(() => {
                notification.className = 'notification';
            }, 3000);
        }

        // Reset form
        function resetForm() {
            document.getElementById('orderForm').reset();
            editIndex = -1;
            document.querySelector('button[type="submit"]').textContent = '💾 Simpan Pesanan';
            
            // Hapus tampilan kembalian
            const changeDisplays = document.querySelectorAll('.change-display');
            changeDisplays.forEach(display => display.remove());
            
            showNotification('Form telah direset', 'success');
        }

        // Tampilkan data ke tabel
        function renderTable() {
            const tbody = document.getElementById('orderTableBody');
            const emptyState = document.getElementById('emptyState');
            const totalOrders = document.getElementById('totalOrders');
            const totalRevenue = document.getElementById('totalRevenue');
            const totalCustomers = document.getElementById('totalCustomers');
            
            tbody.innerHTML = '';
            
            if (orders.length === 0) {
                emptyState.style.display = 'block';
                totalOrders.textContent = '0';
                totalRevenue.textContent = 'Rp 0';
                totalCustomers.textContent = '0';
                return;
            }
            
            emptyState.style.display = 'none';
            totalOrders.textContent = orders.length;
            
            // Hitung total revenue dan unique customers
            let revenue = 0;
            const uniqueCustomers = new Set();
            
            orders.forEach((order, index) => {
                const change = calculateChange(order.total, order.bayar);
                revenue += order.total;
                uniqueCustomers.add(order.namaPelanggan);
                
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>
                        <div class="customer-name">${order.namaPelanggan}</div>
                    </td>
                    <td>
                        <div class="food-name">${order.namaPesanan}</div>
                        <small style="color: #6c757d;">${getEmojiByType(order.jenis)} ${order.jenis}</small>
                    </td>
                    <td>${getEmojiByType(order.jenis)} ${order.jenis}</td>
                    <td class="currency">${formatCurrency(order.total)}</td>
                    <td class="currency">${formatCurrency(order.bayar)}</td>
                    <td class="currency" style="color: ${change > 0 ? '#28a745' : '#6c757d'};">
                        ${formatCurrency(change)}
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-success btn-sm" onclick="editOrder(${index})">
                                ✏️ Edit
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="deleteOrder(${index})">
                                🗑️ Hapus
                            </button>
                        </div>
                    </td>
                `;
                tbody.appendChild(row);
            });
            
            totalRevenue.textContent = formatCurrency(revenue);
            totalCustomers.textContent = uniqueCustomers.size;
        }

        // Get emoji berdasarkan jenis
        function getEmojiByType(jenis) {
            const emojis = {
                'Makanan': '🍽️',
                'Minuman': '🥤',
            };
            return emojis[jenis] || '📝';
        }

        // Tambah/edit pesanan
        function saveOrder(event) {
            event.preventDefault();
            
            const namaPelanggan = document.getElementById('namaPelanggan').value.trim();
            const namaPesanan = document.getElementById('namaPesanan').value.trim();
            const jenis = document.getElementById('jenis').value;
            const total = parseInt(document.getElementById('total').value);
            const bayar = parseInt(document.getElementById('bayar').value);
            
            // Validasi input
            if (!namaPelanggan || !namaPesanan || !jenis || isNaN(total) || isNaN(bayar)) {
                showNotification('Semua field harus diisi dengan benar!', 'error');
                return;
            }
            
            if (total <= 0 || bayar <= 0) {
                showNotification('Total bayar dan jumlah bayar harus lebih dari 0!', 'error');
                return;
            }
            
            if (bayar < total) {
                showNotification('Jumlah bayar tidak boleh kurang dari total bayar', 'error');
                return;
            }
            
            const order = {
                namaPelanggan,
                namaPesanan,
                jenis,
                total,
                bayar,
                timestamp: new Date().toISOString()
            };
            
            if (editIndex === -1) {
                // Tambah baru
                orders.push(order);
                showNotification('Pesanan berhasil ditambahkan! 🎉');
            } else {
                // Edit existing
                orders[editIndex] = order;
                showNotification('Pesanan berhasil diperbarui! ✅');
                editIndex = -1;
            }
            
            // Simpan ke localStorage
            if (saveOrders()) {
                renderTable();
                resetForm();
            }
        }

        // Edit pesanan
        function editOrder(index) {
            const order = orders[index];
            document.getElementById('namaPelanggan').value = order.namaPelanggan;
            document.getElementById('namaPesanan').value = order.namaPesanan;
            document.getElementById('jenis').value = order.jenis;
            document.getElementById('total').value = order.total;
            document.getElementById('bayar').value = order.bayar;
            
            editIndex = index;
            document.querySelector('button[type="submit"]').textContent = '🔄 Update Pesanan';
            
            // Tampilkan kembalian
            const change = calculateChange(order.total, order.bayar);
            const bayarInput = document.getElementById('bayar');
            
            // Hapus tampilan kembalian sebelumnya
            const existingChange = bayarInput.parentNode.querySelector('.change-display');
            if (existingChange) {
                existingChange.remove();
            }
            
            const changeElement = document.createElement('div');
            changeElement.className = 'change-display';
            changeElement.style.marginTop = '8px';
            changeElement.style.fontSize = '14px';
            changeElement.style.color = change >= 0 ? '#28a745' : '#dc3545';
            changeElement.innerHTML = `<strong>Kembalian: ${formatCurrency(change)}</strong>`;
            bayarInput.parentNode.appendChild(changeElement);
            
            // Scroll ke form
            document.getElementById('orderForm').scrollIntoView({
                behavior: 'smooth'
            });
            
            showNotification('Silakan edit data pesanan', 'success');
        }

        // Hapus pesanan
        function deleteOrder(index) {
            if (confirm('Apakah Anda yakin ingin menghapus pesanan ini?')) {
                orders.splice(index, 1);
                if (saveOrders()) {
                    renderTable();
                    showNotification('Pesanan berhasil dihapus!');
                }
            }
        }

        // Event listener untuk form submit
        document.getElementById('orderForm').addEventListener('submit', saveOrder);

        // Auto-calculate change
        document.getElementById('bayar').addEventListener('input', function() {
            const total = parseInt(document.getElementById('total').value) || 0;
            const bayar = parseInt(this.value) || 0;
            const change = calculateChange(total, bayar);
            
            // Hapus tampilan kembalian sebelumnya
            const existingChange = this.parentNode.querySelector('.change-display');
            if (existingChange) {
                existingChange.remove();
            }
            
            if (bayar > 0) {
                const changeElement = document.createElement('div');
                changeElement.className = 'change-display';
                changeElement.style.marginTop = '8px';
                changeElement.style.fontSize = '14px';
                changeElement.style.color = change >= 0 ? '#28a745' : '#dc3545';
                changeElement.innerHTML = `<strong>Kembalian: ${formatCurrency(change)}</strong>`;
                this.parentNode.appendChild(changeElement);
            }
        });

        // Initialize aplikasi
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Aplikasi dimulai...');
            loadOrders();
            renderTable();
            
            // Tambahkan data contoh jika kosong
            if (orders.length === 0) {
                console.log('Menambahkan data contoh...');
                orders = [
                    { 
                        namaPelanggan: 'Ardian Zahy', 
                        namaPesanan: 'Croffle', 
                        jenis: 'Makanan', 
                        total: 35000, 
                        bayar: 50000,
                        timestamp: new Date().toISOString()
                    },
                  
                ];
                saveOrders();
                renderTable();
                showNotification('Data contoh telah dimuat!', 'success');
            }
        });

        // Fungsi untuk debugging - tampilkan semua data di console
        function debugData() {
            console.log('Data saat ini:', orders);
            console.log('LocalStorage:', localStorage.getItem('orders'));
        }

        // Ekspos fungsi ke global scope untuk debugging
        window.debugData = debugData;
        window.getOrders = () => orders;
    </script>
</body>
</html>

      </x-slot>
</x-app-layout>