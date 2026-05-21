<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArtLoop Studio - В'язані іграшки</title>

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Ваші стилі -->
    <link rel="stylesheet" href="common.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="wrapper">
        <!-- HEADER -->
        <header class="header">
            <a> 
                <img src="icons/logo.svg" alt="ArtLoop Studio" class="logo-icon">
                <span class="logo">ArtLoop Studio</span>
            </a>

            <button class="burger" aria-label="Відкрити мобільне меню" type="button">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="nav nav-links">
                <a href="#hero">Головна</a>
                <a href="#gallery">Каталог</a>
                <a href="#about">Про нас</a>
                <a href="#">Доставка</a>
                <a href="#">Блог</a>
                <a href="#footer">Контакти</a>
            </nav>

            <div class="cart">
                <img src="icons/cart.svg" alt="Кошик" class="cart-icon">
                Кошик (0)
            </div>
        </header>

        <main>
            <!-- HERO SECTION -->
            <section id="hero" class="hero">
                <div class="hero-content">
                    <h1>Унікальні в'язані іграшки ручної роботи ArtLoop</h1>
                    <p>Створені з любов'ю, щоб дарувати тепло та незабутні емоції. Кожна іграшка унікальна!</p>
                    <button class="btn">У КАТАЛОГ</button>
                </div>
            </section>

            <!-- ABOUT SECTION -->
            <section id="about" class="about">
                <div class="about-image">
                    <img src="img/photo_2026-04-09_22-54-27.jpg" alt="Маленька лисичка">
                </div>
                <div class="about-text">
                    <h2>Про ArtLoop</h2>
                    <p>Ми створюємо іграшки, які хочеться обіймати. Тільки натуральні, екологічно чисті матеріали: 100% бавовна та гіпоалергенний наповнювач. Кожна іграшка унікальна, безперечна для дітей та зроблена вручну з великою увагою до деталей.</p>
                    <div class="features">
                        <div class="feature-item">
                            <img src="icons/cotton.svg" alt="Cotton" class="cart-icon">
                            <span>Cotton</span>
                        </div>
                        <div class="feature-item">
                            <img src="icons/safety.svg" alt="Safety" class="cart-icon">
                            <span>Safety</span>
                        </div>
                        <div class="feature-item">
                            <img src="icons/handmade.svg" alt="Handmade" class="cart-icon">
                            <span>Handmade</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- GALLERY SECTION -->
            <section id="gallery" class="gallery">
                <div class="gallery-header">
                    <h2>Наші герої</h2>
                </div>
                
                <div class="product-grid">
                    <div class="product-card">
                        <img src="img/photo_2026-04-09_22-54-23.jpg" alt="Lion Leo">
                        <h3>Lion Leo</h3>
                        <p class="product-desc">100% Бавовна | Гіпоалергенний наповнювач.</p>
                        <div class="price-row">
                            <span class="price">450 грн.</span>
                            <button class="btn-small">В КОШИК</button>
                        </div>
                    </div>
                    
                    <div class="product-card">
                        <img src="img/photo_2026-04-09_22-54-37.jpg" alt="Bunny Sunny">
                        <h3>Bunny Sunny</h3>
                        <p class="product-desc">100% Бавовна | Гіпоалергенний наповнювач.</p>
                        <div class="price-row">
                            <span class="price">400 грн.</span>
                            <button class="btn-small">В КОШИК</button>
                        </div>
                    </div>
                    
                    <div class="product-card">
                        <img src="img/photo_2026-04-09_22-54-12.jpg" alt="Frog Croak">
                        <h3>Frog Croak</h3>
                        <p class="product-desc">100% Бавовна | Гіпоалергенний наповнювач.</p>
                        <div class="price-row">
                            <span class="price">350 грн.</span>
                            <button class="btn-small">В КОШИК</button>
                        </div>
                    </div>
                    
                    <div class="product-card">
                        <img src="img/photo_2026-04-09_22-54-30.jpg" alt="Owl Wise">
                        <h3>Owl Wise</h3>
                        <p class="product-desc">100% Бавовна | Гіпоалергенний наповнювач.</p>
                        <div class="price-row">
                            <span class="price">420 грн.</span>
                            <button class="btn-small">В КОШИК</button>
                        </div>
                    </div>
                    
                    <div class="product-card">
                        <img src="img/photo_2026-04-09_22-54-27.jpg" alt="Fox Foxy">
                        <h3>Fox Foxy</h3>
                        <p class="product-desc">100% Бавовна | Гіпоалергенний наповнювач.</p>
                        <div class="price-row">
                            <span class="price">460 грн.</span>
                            <button class="btn-small">В КОШИК</button>
                        </div>
                    </div>
                    
                    <div class="product-card">
                        <img src="img/photo_2026-04-09_22-54-34.jpg" alt="Cat Luna">
                        <h3>Cat Luna</h3>
                        <p class="product-desc">100% Бавовна | Гіпоалергенний наповнювач.</p>
                        <div class="price-row">
                            <span class="price">380 грн.</span>
                            <button class="btn-small">В КОШИК</button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ORDER FORM SECTION -->
            <section class="order-section">
                <div class="order-text">
                    <h2>Створи свого героя</h2>
                    <p>Маєш власну ідею? Ми втілимо її в життя!</p>
                </div>

                <!-- Swiper -->
                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            
                        </div>
                        <div class="swiper-slide">
                           
                        </div>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>

                <!-- ВИПРАВЛЕНА ФОРМА -->
                <form id="contact-form" class="order-form" action="subscriptions.php" method="POST">
                    <input type="text" name="name" placeholder="Ваше ім'я" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <textarea name="message" placeholder="Опис іграшки" required></textarea>
                    
                    <!-- Додаткові поля з іменами для PHP -->
                    <input type="text" name="colors" placeholder="Бажані кольори">
                    <input type="number" name="price" placeholder="Запланована сума">
                    <input type="tel" name="phone" placeholder="Номер телефону">
                    
                    <button type="submit" class="btn btn-full">ВІДПРАВИТИ ЗАЯВКУ</button>
                </form>
            </section>
        </main>

        <!-- FOOTER -->
        <footer id="footer" class="footer">
            <div class="footer-col">
                <h4>Контакти</h4>
                <div class="contact-item">
                    <img src="icons/location.svg" alt="Адреса" class="contact-icon">
                    <span>вул. Проскурівська, 45, м. Хмельницький</span>
                </div>
                <div class="contact-item">
                    <img src="icons/phone.svg" alt="Телефон" class="contact-icon">
                    <span>+38 (097) 123-45-67</span>
                </div>
                <div class="contact-item">
                    <img src="icons/mail.svg" alt="Email" class="contact-icon">
                    <span>artloop@gmail.com</span>
                </div>
            </div>
            <div class="footer-col">
                <h4>Соцмережі</h4>
                <div class="social-item">
                    <img src="icons/instagram.svg" alt="Instagram" class="social-icon">
                    <span>@artloop_studio</span>
                </div>
                <div class="social-item">
                    <img src="icons/facebook.svg" alt="Facebook" class="social-icon">
                    <span>ArtLoop Studio</span>
                </div>
                <div class="social-item">
                    <img src="icons/pinterest.svg" alt="Pinterest" class="social-icon">
                    <span>ArtLoop Crafts</span>
                </div>
            </div>
            <div class="footer-col map-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2552.876991234567!2d26.987!3d49.412!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDnCsDI0JzQzLjIiTiAyNsKwNTknMTMuMiJF!5e0!3m2!1suk!2s!4v1234567890" 
                    width="250" 
                    height="150" 
                    style="border:0; border-radius: 10px;" 
                    allowfullscreen="" 
                    loading="lazy"
                    title="Карта Хмельницького">
                </iframe>
            </div>
        </footer>

        <div class="copyright">
            © 2026 ArtLoop Studio. Усі права захищені. Україна. Developed by A. Rashchupkina | IST-25-1
        </div>
    </div>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!-- Ваш скрипт -->
    <script src="script.js"></script>
</body>
</html>