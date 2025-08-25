<x-app-layout>
    <x-slot name="header">

<img  src="http://127.0.0.1:8000/images/logo_cafe.png " width="500" alt >

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Food & Drink</title>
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
            max-width: 1200px;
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

        .search-container {
            padding: 30px;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }

        .search-box {
            position: relative;
            max-width: 600px;
            margin: 0 auto;
        }

        .search-input {
            width: 100%;
            padding: 18px 60px 18px 24px;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            outline: none;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        .search-button {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: #ff6b6b;
            border: none;
            border-radius: 50%;
            width: 46px;
            height: 46px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .search-button:hover {
            background: #ff5252;
            transform: translateY(-50%) scale(1.05);
        }

        .catalogs {
            display: flex;
            flex-wrap: wrap;
            padding: 30px;
            gap: 30px;
        }

        .catalog {
            flex: 1;
            min-width: 300px;
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }

        .catalog:hover {
            transform: translateY(-5px);
        }

        .food-catalog {
            border-top: 5px solid #ff6b6b;
        }

        .drink-catalog {
            border-top: 5px solid #4ecdc4;
        }

        .catalog-title {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
            color: #2d3436;
        }

        .food-catalog .catalog-title {
            color: #ff6b6b;
        }

        .drink-catalog .catalog-title {
            color: #4ecdc4;
        }

        .catalog-items {
            list-style: none;
        }

        .catalog-item {
            padding: 15px;
            margin: 10px 0;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .food-catalog .catalog-item {
            border-left-color: #ff6b6b;
        }

        .drink-catalog .catalog-item {
            border-left-color: #4ecdc4;
        }

        .catalog-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }

        .item-name {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .item-price {
            color: #6c757d;
            font-size: 14px;
        }

        .item-description {
            color: #868e96;
            font-size: 14px;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .catalogs {
                flex-direction: column;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .search-input {
                padding: 15px 50px 15px 20px;
            }
            
            .search-button {
                width: 40px;
                height: 40px;
            }
        }

        .food-item {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .food-image {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
            flex-shrink: 0;
        }
        
        .cafe-badge1 {
            display: inline-block;
            background: #ff6b6b;
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 500;
            margin-top: 10px;
        }

         .cafe-badge2 {
            display: inline-block;
            background: #4ecdc4;
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 500;
            margin-top: 10px;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🍽️ Delicious Catalog</h1>
            <p>Temukan makanan dan minuman terbaik</p>
        </div>

        <div class="search-container">
            <div class="search-box">
                <input type="text" class="search-input" placeholder="Cari makanan atau minuman...">
                <button class="search-button">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div class="catalogs">
            <!-- Food Catalog - Left Side -->
            <div class="catalog food-catalog">
                <h2 class="catalog-title">🍕 Food Menu</h2>
                <ul class="catalog-items">
                    <li class="catalog-item">
                            <x-nav-link :href="route('pesanan')" :active="request()->routeIs('pesanan')">
                        <div class="food-item">
                            <img src="http://127.0.0.1:8000/images/croffle.jfif" alt="Kue pastry berlapis dengan tekstur renyah" class="food-image">
                            <div>
                                <div class="item-name">Croffle</div>
                                <div class="item-price">Rp 35.000</div>
                                <div class="item-description">Kue pastry berlapis dengan tekstur renyah</div>
                                <span class="cafe-badge1">🛒</span>
                            </div>
                        </div>
                            </x-nap-link>
                    </li>
                    <li class="catalog-item">
                        <div class="food-item">
                            <img src="http://127.0.0.1:8000/images/sandwich.jfif" alt="Sandwich isi sayuran segar dan daging" class="food-image">
                            <div>
                                <div class="item-name">Sandwich</div>
                                <div class="item-price">Rp 30.000</div>
                                <div class="item-description">Sandwich isi sayuran segar dan daging</div>
                                <span class="cafe-badge1">🛒</span>
                            </div>
                        </div>
                    </li>
                    <li class="catalog-item">
                        <div class="food-item">
                            <img src="http://127.0.0.1:8000/images/toast.jfif" alt="Roti panggang dengan sirup dan mentega" class="food-image">
                            <div>
                                <div class="item-name">Toast</div>
                                <div class="item-price">Rp 25.000</div>
                                <div class="item-description">Roti panggang dengan sirup dan mentega</div>
                                <span class="cafe-badge1">🛒</span>
                            </div>
                        </div>
                    </li>
                    <li class="catalog-item">
                        <div class="food-item">
                            <img src="https://placehold.co/60x60" alt="Pizza margherita dengan tomat segar dan mozzarella" class="food-image">
                            <div>
                                <div class="item-name">Pizza Margherita</div>
                                <div class="item-price">Rp 65.000</div>
                                <div class="item-description">Tomat segar dan mozzarella pilihan</div>
                                <span class="cafe-badge1">🛒</span>
                            </div>
                        </div>
                    </li>
                    <li class="catalog-item">
                        <div class="food-item">
                            <img src="https://placehold.co/60x60" alt="Sushi salmon roll dengan nori dan beras Jepang" class="food-image">
                            <div>
                                <div class="item-name">Salmon Sushi Roll</div>
                                <div class="item-price">Rp 55.000</div>
                                <div class="item-description">Salmon segar dengan nori premium</div>
                                <span class="cafe-badge1">🛒</span>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Drink Catalog - Right Side -->
            <div class="catalog drink-catalog">
                <h2 class="catalog-title">🍹 Drink Menu</h2>
                <ul class="catalog-items">
                    <li class="catalog-item">
                        <div class="food-item">
                            <img src="http://127.0.0.1:8000/images/cappucino.jfif" alt="Minuman kopi dengan busa susu dan hiasan hati" class="food-image">
                            <div>
                                <div class="item-name">Cappucino</div>
                                <div class="item-price">Rp 30.000</div>
                                <div class="item-description">Minuman kopi dengan busa susu dan hiasan hati</div>
                                <span class="cafe-badge2">🛒</span>
                            </div>
                        </div>
                    </li>
                    <li class="catalog-item">
                        <div class="food-item">
                            <img src="http://127.0.0.1:8000/images/matcha.jfif" alt="Minuman matcha dengan susu, dihidangkan dengan hiasan hati" class="food-image">
                            <div>
                                <div class="item-name">Matcha Latte</div>
                                <div class="item-price">Rp 25.000</div>
                                <div class="item-description">Minuman matcha dengan susu, dihidangkan dengan hiasan hati</div>
                                <span class="cafe-badge2">🛒</span>
                            </div>
                        </div>
                    </li>
                    <li class="catalog-item">
                        <div class="food-item">
                            <img src="http://127.0.0.1:8000/images/milk.jfif" alt="Minuman teh dengan bola tapioka di dalamnya" class="food-image">
                            <div>
                                <div class="item-name">Milk Tea</div>
                                <div class="item-price">Rp 20.000</div>
                                <div class="item-description">Minuman teh dengan bola tapioka di dalamnya</div>
                                <span class="cafe-badge2">🛒</span>
                            </div>
                        </div>
                    </li>
                    <li class="catalog-item">
                        <div class="food-item">
                            <img src="https://placehold.co/60x60" alt="Smoothie strawberry dengan yogurt dan madu" class="food-image">
                            <div>
                                <div class="item-name">Strawberry Smoothie</div>
                                <div class="item-price">Rp 25.000</div>
                                <div class="item-description">Strawberry segar dengan yogurt</div>
                                <span class="cafe-badge2">🛒</span>
                            </div>
                        </div>
                    </li>
                    <li class="catalog-item">
                        <div class="food-item">
                            <img src="https://placehold.co/60x60" alt="Milkshake coklat dengan marshmallow dan whipped cream" class="food-image">
                            <div>
                                <div class="item-name">Chocolate Milkshake</div>
                                <div class="item-price">Rp 30.000</div>
                                <div class="item-description">Milkshake coklat dengan topping marshmallow</div>
                                <span class="cafe-badge2">🛒</span>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div id="notification" class="notification"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('.search-input');
            const catalogItems = document.querySelectorAll('.catalog-item');
            const notification = document.getElementById('notification');
            
            // Fungsi untuk menampilkan notifikasi
            function showNotification(message, type = 'success') {
                notification.textContent = message;
                notification.className = `notification ${type}`;
                
                setTimeout(() => {
                    notification.className = 'notification';
                }, 2000);
            }
            
            // Fungsi pencarian
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                let foundItems = 0;
                
                catalogItems.forEach(item => {
                    const itemName = item.querySelector('.item-name').textContent.toLowerCase();
                    const itemDescription = item.querySelector('.item-description').textContent.toLowerCase();
                    
                    if (itemName.includes(searchTerm) || itemDescription.includes(searchTerm)) {
                        item.style.display = 'block';
                        foundItems++;
                    } else {
                        item.style.display = 'none';
                    }
                });
                
                // Tampilkan notifikasi hasil pencarian
                if (searchTerm && foundItems === 0) {
                    showNotification('Tidak ditemukan hasil untuk "' + searchTerm + '"', 'error');
                } else if (searchTerm) {
                    showNotification('Ditemukan ' + foundItems + ' hasil untuk "' + searchTerm + '"');
                }
            });
            
            // Efek hover untuk semua item
            catalogItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
                });
                
                item.addEventListener('mouseleave', function() {
                    this.style.boxShadow = 'none';
                });
                
                // Klik item untuk menambahkan ke keranjang (simulasi)
                item.addEventListener('click', function() {
                    const itemName = this.querySelector('.item-name').textContent;
                    const itemPrice = this.querySelector('.item-price').textContent;
                    showNotification('Ditambahkan: ' + itemName + ' - ' + itemPrice);
                });
            });
            
            // Enter untuk mencari
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    this.blur();
                }
            });
        });
    </script>
</body>
</html>



    </x-slot>
</x-app-layout>