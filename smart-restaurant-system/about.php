<?php
require_once __DIR__ . '/includes/header.php';
?>

<style>
    /* --- Page Specific Styles --- */
    
    /* Hero Section */
    .about-hero {
        background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1514362545857-3bc16549766b?q=80&w=2070&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        height: 350px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        margin-top: -20px; /* Header adjustment */
    }

    .about-title {
        font-family: 'Playfair Display', serif;
        font-size: 4rem;
        margin-bottom: 10px;
        color: var(--primary);
    }

    .about-subtitle {
        font-size: 1.2rem;
        max-width: 600px;
        line-height: 1.6;
        color: #ddd;
    }

    /* Main Container */
    .content-wrapper {
        max-width: 1100px;
        margin: 60px auto;
        padding: 0 20px;
    }

    /* Story Section (Image + Text) */
    .story-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: center;
        margin-bottom: 60px;
    }

    .story-img {
        width: 100%;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        border: 5px solid white;
    }

    .story-content h2 {
        font-family: 'Playfair Display', serif;
        font-size: 3rem;
        margin-bottom: 25px;
        color: var(--white);
    }

    .story-content p {
        color: var(--text-main);
        line-height: 1.8;
        font-size: 1.1rem;
        margin-bottom: 20px;
        font-weight: 300;
    }

    .stats-bar {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        background: var(--dark-light);
        padding: 40px 30px;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.5);
        margin-bottom: 60px;
        border-top: 3px solid var(--primary);
        border: 1px solid rgba(255,255,255,0.05);
        border-top-color: var(--primary);
    }

    .stat-item {
        text-align: center;
        padding: 10px;
    }

    .stat-icon {
        font-size: 2rem;
        color: #d4af37;
        margin-bottom: 10px;
    }

    .stat-value {
        display: block;
        font-weight: 600;
        font-size: 1.4rem;
        color: var(--white);
        margin-bottom: 8px;
    }

    .stat-label {
        color: var(--text-muted);
        font-size: 0.95rem;
    }

    /* Tour Group Feature Section (Dark) */
    .tour-feature {
        background-color: var(--dark-light);
        color: white;
        padding: 60px 20px;
        text-align: center;
        border-radius: 12px;
        margin-bottom: 50px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.05);
    }

    .tour-feature h2 {
        font-family: 'Playfair Display', serif;
        color: #d4af37;
        font-size: 2.2rem;
        margin-bottom: 20px;
    }

    .tour-feature p {
        max-width: 800px;
        margin: 0 auto 30px;
        font-size: 1.1rem;
        line-height: 1.6;
        color: #ccc;
    }

    .feature-steps {
        display: flex;
        justify-content: center;
        gap: 30px;
        flex-wrap: wrap;
        margin-top: 40px;
    }

    .step-card {
        background: rgba(255,255,255,0.02);
        padding: 30px 20px;
        border-radius: 10px;
        width: 250px;
        border: 1px solid rgba(212, 175, 55, 0.2);
    }

    .step-number {
        background: #d4af37;
        color: #000;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-bottom: 10px;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .story-grid {
            grid-template-columns: 1fr;
            gap: 30px;
        }
        .about-title { font-size: 2.5rem; }
        .feature-steps { flex-direction: column; align-items: center; }
        .step-card { width: 100%; }
    }
</style>

<section class="about-hero">
    <h1 class="about-title">Our Story</h1>
    <p class="about-subtitle">Authentic Sri Lankan flavors served with passion in the heart of Tissamaharama.</p>
</section>

<div class="content-wrapper">

    <div class="story-grid">
        <div class="story-content">
            <h2>Welcome to Chef Lady</h2>
            <p>
                Located at <strong>No. 87, Punchi, Tissa-Akurugoda Rd</strong>, Chef Lady Restaurant has become a favorite dining destination for both locals and travelers. 
                With over <strong>2,200+ Google Reviews</strong> and a stellar <strong>4.8 Rating</strong>, we pride ourselves on delivering exceptional culinary experiences.
            </p>
            <p>
                Whether you are looking for a casual dine-in, a quick takeaway, or a large group meal, our kitchen is ready to serve you with the freshest ingredients and traditional recipes.
            </p>
            <p><strong><i class="fas fa-map-marker-alt" style="color:#d4af37;"></i> Plus Code:</strong> 77QV+PQ Tissamaharama</p>
        </div>
        <div class="story-image-container">
            <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?q=80&w=1974&auto=format&fit=crop" alt="Restaurant Interior" class="story-img">
        </div>
    </div>

    <div class="stats-bar">
        <div class="stat-item">
            <div class="stat-icon"><i class="fas fa-star"></i></div>
            <span class="stat-value">4.8 / 5.0</span>
            <span class="stat-label">2,216+ Google Reviews</span>
        </div>
        <div class="stat-item">
            <div class="stat-icon"><i class="fas fa-wallet"></i></div>
            <span class="stat-value">$$ - Medium</span>
            <span class="stat-label">Price Range</span>
        </div>
        <div class="stat-item">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <span class="stat-value">Open Daily</span>
            <span class="stat-label">Closes 11:00 PM</span>
        </div>
        <div class="stat-item">
            <div class="stat-icon"><i class="fas fa-concierge-bell"></i></div>
            <span class="stat-value">Full Service</span>
            <span class="stat-label">Dine-in, Takeaway, Delivery</span>
        </div>
    </div>

    <div class="tour-feature">
        <h2>For Tour Guides & Tourist Groups</h2>
        <p>
            We understand the challenges of managing large group meals. That's why we built a smart 
            <strong>Group Ordering System</strong> specifically for tour guides visiting Chef Lady.
        </p>

        

</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>