<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

// --- 1. POPULAR ITEMS LOGIC ---
// Fetch top 3 items based on order count
$stmt = $pdo->query("
    SELECT mi.*, COUNT(o.id) as order_count 
    FROM menu_items mi
    LEFT JOIN orders o ON mi.id = o.menu_item_id
    WHERE mi.is_active = 1
    GROUP BY mi.id
    ORDER BY order_count DESC
    LIMIT 3
");
$popularItems = $stmt->fetchAll();
?>

<style>
    /* Page specific overrides */
    .hero-section {
        background-attachment: fixed;
        height: 90vh;
        min-height: 600px;
    }

    .hero-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        opacity: 0;
        transform: scale(1.1);
        transition: opacity 1.5s ease-in-out, transform 5s linear;
        z-index: 0;
    }

    .hero-slide.active {
        opacity: 1;
        transform: scale(1);
    }

    /* Popular items horizontal scroll on mobile */
    @media (max-width: 768px) {
        .popular-grid {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            gap: 20px;
            padding: 20px;
            margin: 0 -20px;
            -webkit-overflow-scrolling: touch;
        }

        .popular-grid::-webkit-scrollbar {
            display: none;
        }

        .pop-card {
            flex: 0 0 85%;
            scroll-snap-align: center;
        }
    }
</style>

<section class="hero-section">
    <div class="hero-bg-slider" id="bgSlider"
        style="position: absolute; top:0; left:0; width:100%; height:100%; overflow:hidden;">
        <div class="hero-slide active" style="background-image: url('assets/images/2025-08-30.jpg');"></div>
        <div class="hero-slide" style="background-image: url('assets/images/unnamed (1).jpg');"></div>
        <div class="hero-slide" style="background-image: url('assets/images/unnamed (2).jpg');"></div>
    </div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <span class="hero-badge"
            style="text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem; background: rgba(212, 175, 55, 0.2); padding: 8px 20px; border: 1px solid var(--primary); border-radius: 50px; display: inline-block; margin-bottom: 20px; color: var(--primary);">
            The Fine Dining Experience
        </span>
        <h1 class="hero-title">Welcome to <br>Chef Lady Restaurant</h1>
        <p class="hero-description">
            Savor the authentic taste of India and beyond. <br>
            Managed for large groups with our smart QR pre-ordering system.
        </p>
        <div class="hero-btns">
            <a href="#roles" class="btn btn-primary">Start Pre-Order</a>
        </div>
    </div>
</section>

<section class="popular-section" style="padding: 100px 0; background: var(--light);">
    <div class="container">
        <div class="text-center" style="margin-bottom: 50px;">
            <h2
                style="font-family: 'Playfair Display', serif; font-size: clamp(2rem, 5vw, 2.5rem); margin-bottom: 10px;">
                Chef's Recommendations</h2>
            <div style="height: 3px; width: 60px; background: var(--primary); margin: 0 auto 15px;"></div>
            <p class="text-muted">Discover our most celebrated dishes chosen by food lovers</p>
        </div>

        <?php if ($popularItems): ?>
            <div class="popular-grid"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <?php foreach ($popularItems as $item): ?>
                    <div class="pop-card role-card" style="padding: 0; overflow: hidden;">
                        <div style="height: 250px; overflow: hidden;">
                            <?php if (!empty($item['image'])): ?>
                                <img src="<?php echo base_url(); ?>/<?php echo e($item['image']); ?>" alt="Food"
                                    style="width:100%; height:100%; object-fit:cover;">
                            <?php else: ?>
                                <div
                                    style="width:100%; height:100%; background:#eee; display:flex; align-items:center; justify-content:center;">
                                    <i class="fas fa-utensils" style="font-size:3rem; color:#ccc;"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div style="padding: 25px; text-align: center;">
                            <h3 style="font-family:'Playfair Display', serif; margin-bottom:10px;">
                                <?php echo e($item['name']); ?></h3>
                            <p class="text-muted" style="font-size:0.9rem;">Experience perfection in every bite.</p>
                            <div style="margin-top: 15px;">
                                <span
                                    style="background: rgba(212, 175, 55, 0.1); color: var(--primary); font-size: 0.8rem; padding: 6px 15px; border-radius: 50px; font-weight:600;">
                                    🔥 Most Loved (<?php echo $item['order_count']; ?>+ Orders)
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center" style="margin-top: 50px;">
                <!-- Full menu link hidden from public -->
            </div>
        <?php else: ?>
            <p class="text-center text-muted">Recommendations will appear once orders are placed.</p>
        <?php endif; ?>
    </div>
</section>

<section class="reviews-section" style="padding: 80px 0; background: var(--white);">
    <div class="container text-center">
        <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; margin-bottom: 30px;">Guest Experiences</h2>
        <script src="https://elfsightcdn.com/platform.js" async></script>
        <div class="elfsight-app-7d4495a3-feda-41fa-865d-9f8b72bf50cb" data-elfsight-app-lazy></div>
    </div>
</section>

<section id="roles" class="roles-section" style="padding: 100px 0; background: var(--light);">
    <div class="container">
        <div class="text-center" style="margin-bottom: 50px;">
            <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem;">Get Started</h2>
            <div style="height: 3px; width: 60px; background: var(--primary); margin: 15px auto;"></div>
        </div>
        <div class="cards-grid">
            <div class="role-card">
                <div class="icon-circle"><i class="fas fa-route"></i></div>
                <h3>For Tour Guides</h3>
                <p>Manage your groups, pre-order meals, and ensure a seamless arrival experience.</p>
                <a href="guide/login.php" class="btn btn-outline"
                    style="color: var(--dark); border-color: var(--dark);">Guide Dashboard</a>
            </div>
            <div class="role-card card-featured">
                <div class="icon-circle"><i class="fas fa-qrcode"></i></div>
                <h3>For Tourists</h3>
                <p>Have a group code? Enter it here to choose your meal preferences now.</p>
                <a href="enter-group.php" class="btn btn-primary" style="width:100%;">Enter Group Code</a>
            </div>
        </div>
    </div>
</section>

<script>
    const slides = document.querySelectorAll('.hero-slide');
    let currentSlide = 0;
    function nextSlide() {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }
    setInterval(nextSlide, 5000);
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>