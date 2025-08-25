<x-app-layout>
    <x-slot name="header">
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Cafe - Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        /* Header */
        .header {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-small {
            width: 40px;
            height: 40px;
            background: #8B4513;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .logo-small::before {
            content: '';
            width: 25px;
            height: 25px;
            background: white;
            border-radius: 50%;
            border: 3px solid #8B4513;
            position: relative;
        }

        .logo-small::after {
            content: '';
            position: absolute;
            width: 8px;
            height: 8px;
            background: #8B4513;
            border-radius: 50%;
            top: 8px;
            right: 10px;
        }

        .app-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            border-bottom: 3px solid #8B4513;
            padding-bottom: 5px;
        }

        .user-info {
            color: #666;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dropdown-arrow {
            font-size: 12px;
            color: #999;
        }

        /* Main Content */
        .main-content {
            padding: 60px 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 50px;
        }


        /* Photo Gallery */
        .photo-gallery {
            width: 100%;
            max-width: 1200px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            padding: 0 20px;
        }

        .photo-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .photo-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .photo-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .photo-card:hover img {
            transform: scale(1.05);
        }

        .photo-info {
            padding: 20px;
            text-align: center;
        }

        .photo-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .photo-description {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
        }

        .cafe-badge {
            display: inline-block;
            background: linear-gradient(45deg, #8B4513, #D2691E);
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 500;
            margin-top: 10px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header {
                padding: 10px 20px;
            }

            .app-title {
                font-size: 16px;
            }

            .user-info {
                font-size: 12px;
            }

            .main-content {
                padding: 40px 20px;
                gap: 30px;
            }

            .photo-gallery {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 0 10px;
            }

            .photo-card img {
                height: 200px;
            }
        }

        /* Loading Animation */
        .loading {
            opacity: 0;
            animation: fadeIn 0.8s ease forwards;
        }

        @keyframes fadeIn {
            to { opacity: 1; }
        }

        /* Hover Effects */
        .photo-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(139, 69, 19, 0.1), rgba(210, 105, 30, 0.1));
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1;
        }

        .photo-card:hover::before {
            opacity: 1;
        }

        .photo-card {
            position: relative;
        }

        .photo-info {
            position: relative;
            z-index: 2;
        }
    </style>
</head>
<body>
        
    

        <!-- Photo Gallery -->
        <section class="photo-gallery">
            <x-nav-link :href="route('pembelian')" :active="request()->routeIs('pembelian')">
            <div class="photo-card loading">
                <img src="http://127.0.0.1:8000/images/croffle.jfif" onerror="this.style.background='linear-gradient(45deg, #8B4513, #D2691E)'" />
                <div class="photo-info">
                    <h3 class="photo-title">Croffle</h3>
                    <p class="photo-description">Kue pastry berlapis dengan tekstur renyah</p>
                    <span class="cafe-badge">Food</span>
                </div>
            </div>
    </x-nap-link>

        <x-nav-link :href="route('pesanan')" :active="request()->routeIs('pesanan')">
            <div class="photo-card loading" style="animation-delay: 0.2s">
                <img src="http://127.0.0.1:8000/images/sandwich.jfif" onerror="this.style.background='linear-gradient(45deg, #8B4513, #D2691E)'" />
                <div class="photo-info">
                    <h3 class="photo-title">Sandwich</h3>
                    <p class="photo-description">Sandwich isi sayuran segar dan daging</p>
                    <span class="cafe-badge">Food</span>
                </div>
            </div>
         </x-nap-link>

        <x-nav-link :href="route('pembelian')" :active="request()->routeIs('pembelian')">
            <div class="photo-card loading" style="animation-delay: 0.4s">
                <img src="http://127.0.0.1:8000/images/toast.jfif" onerror="this.style.background='linear-gradient(45deg, #8B4513, #D2691E)'" />
                <div class="photo-info">
                    <h3 class="photo-title">Toast</h3>
                    <p class="photo-description">Roti panggang dengan sirup dan mentega</p>
                    <span class="cafe-badge">Food</span>
                </div>
            </div>
         </x-nap-link>

                <x-nav-link :href="route('pembelian')" :active="request()->routeIs('pembelian')">
             <div class="photo-card loading" style="animation-delay: 0.2s">
                <img src="http://127.0.0.1:8000/images/cappucino.jfif" onerror="this.style.background='linear-gradient(45deg, #8B4513, #D2691E)'" />
                <div class="photo-info">
                    <h3 class="photo-title">Cappucino</h3>
                    <p class="photo-description">Minuman kopi dengan busa susu dan hiasan hati</p>
                    <span class="cafe-badge">Drink</span>
                </div>
            </div>
         </x-nap-link>

                <x-nav-link :href="route('pembelian')" :active="request()->routeIs('pembelian')">
             <div class="photo-card loading" style="animation-delay: 0.2s">
                <img src="http://127.0.0.1:8000/images/matcha.jfif" onerror="this.style.background='linear-gradient(45deg, #8B4513, #D2691E)'" />
                <div class="photo-info">
                    <h3 class="photo-title">Matcha Latte</h3>
                    <p class="photo-description">Minuman matcha dengan susu, dihidangkan dengan hiasan hati</p>
                    <span class="cafe-badge">Drink</span>
                </div>
            </div>
         </x-nap-link>

                <x-nav-link :href="route('pembelian')" :active="request()->routeIs('pembelian')">
             <div class="photo-card loading" style="animation-delay: 0.2s">
                <img src="http://127.0.0.1:8000/images/milk.jfif" onerror="this.style.background='linear-gradient(45deg, #8B4513, #D2691E)'" />
                <div class="photo-info">
                    <h3 class="photo-title">Milk Tea</h3>
                    <p class="photo-description">Minuman teh dengan bola tapioka di dalamnya</p>
                    <span class="cafe-badge">Drink</span>
                </div>
            </div>
         </x-nap-link>
        </section>
    </main>

    <script>
        // Add loading animation delay
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.photo-card');
            
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                }, index * 200);
            });

            // Add click handlers for photo cards
            cards.forEach(card => {
                card.addEventListener('click', function() {
                    const title = this.querySelector('.photo-title').textContent;
                    
                    // Simple modal-like effect
                    this.style.transform = 'scale(1.02)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 200);
                    
                    console.log('Clicked on:', title);
                    // Here you can add navigation to detail page
                    // window.location.href = `/cafe/gallery/${title.toLowerCase().replace(/\s+/g, '-')}`;
                });
            });

            // Add smooth scroll behavior
            document.documentElement.style.scrollBehavior = 'smooth';
        });

 

        // Add hover sound effect simulation (you can replace with actual audio)
        document.querySelectorAll('.photo-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                console.log('Hover sound effect triggered');
                // Add actual audio here if needed
                // new Audio('/sounds/hover.mp3').play();
            });
        });
    </script>
</body>
</html>


    </x-slot>
</x-app-layout>
