<?php
require_once __DIR__ . '/includes/header.php';
?>

<style>
    /* Hero Section */
    .contact-hero {
        background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1552566626-52f8b828add9?q=80&w=2070&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        margin-top: -20px;
        /* Header adjustment */
    }

    .contact-title {
        font-family: 'Playfair Display', serif;
        font-size: 3rem;
        margin-bottom: 10px;
    }

    /* Layout Grid */
    .contact-container {
        max-width: 1100px;
        margin: 50px auto;
        padding: 0 20px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        /* දෙපැත්තට බෙදන්න */
        gap: 40px;
    }

    /* Info Cards */
    .info-section {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .info-card {
        background: var(--dark-light);
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        transition: transform 0.3s ease;
        border-left: 5px solid var(--primary);
        border-top: 1px solid rgba(255,255,255,0.05);
        border-right: 1px solid rgba(255,255,255,0.05);
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.7);
    }

    .info-label {
        color: var(--primary);
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 1.1rem;
        letter-spacing: 1px;
        margin-bottom: 10px;
        display: block;
    }

    .info-text {
        font-size: 1.1rem;
        color: var(--text-main);
        margin: 0;
        line-height: 1.6;
    }

    /* Action Buttons Area */
    .action-buttons {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-top: 10px;
    }

    .btn-contact {
        padding: 15px;
        border-radius: 10px;
        text-align: center;
        text-decoration: none;
        font-weight: bold;
        font-size: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: 0.3s;
        color: white;
    }

    /* WhatsApp Button (Green) */
    .btn-whatsapp {
        background-color: #25D366;
        box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
    }

    .btn-whatsapp:hover {
        background-color: #128C7E;
        transform: translateY(-2px);
    }

    /* Call Button (Gold/Dark) */
    .btn-call {
        background-color: #1a1a1a;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .btn-call:hover {
        background-color: #d4af37;
        color: #000;
        transform: translateY(-2px);
    }

    /* Map Section */
    .map-frame {
        width: 100%;
        height: 100%;
        min-height: 400px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.05);
    }

    iframe {
        width: 100%;
        height: 100%;
        border: 0;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .contact-container {
            grid-template-columns: 1fr;
            /* Mobile එකේදි එකක් යට එකක් */
        }

        .contact-title {
            font-size: 2.2rem;
        }

        .map-frame {
            min-height: 300px;
        }
    }
</style>

<section class="contact-hero">
    <div>
        <h1 class="contact-title">Get in Touch</h1>
        <p>We'd love to hear from you. Book your table or tour group today.</p>
    </div>
</section>

<div class="contact-container">

    <div class="info-section">

        <div class="info-card">
            <span class="info-label"><i class="fas fa-map-marker-alt"></i> Our Location</span>
            <p class="info-text">
                No. 87, Punchi, Tissa-Akurugoda Rd,<br>
                Tissamaharama, Sri Lanka.<br>
                <small style="color: var(--text-muted);">(Plus Code: 77QV+PQ Tissamaharama)</small>
            </p>
        </div>

        <div class="info-card">
            <span class="info-label"><i class="fas fa-clock"></i> Opening Hours</span>
            <p class="info-text">Open Daily · Closes 11:00 PM</p>
            <p style="font-size: 0.9rem; color: var(--text-muted); margin-top: 5px;">
                Serving Breakfast, Lunch, and Dinner.
            </p>
        </div>

        <div class="action-buttons">
            <a href="tel:+94771099588" class="btn-contact btn-call">
                <i class="fas fa-phone-alt"></i> Call Now
            </a>
            <a href="https://wa.me/<?php echo e(RESTAURANT_WHATSAPP); ?>" target="_blank"
                class="btn-contact btn-whatsapp">
                <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
        </div>

        <div style="text-align: center; margin-top: 10px;">
            <p style="color: var(--text-muted);">Phone: <strong style="color:var(--white);">+94 77 109 9588</strong></p>
        </div>

    </div>

    <div class="map-frame">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3967.670673456342!2d81.2865!3d6.0395!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMDInMjIuMiJOIDgxwrAxNycxMS40IkU!5e0!3m2!1sen!2slk!4v1600000000000!5m2!1sen!2slk&q=Chef+Lady+Restaurant+Tissamaharama"
            allowfullscreen="" loading="lazy">
        </iframe>
    </div>

</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>