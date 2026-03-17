<?php
require_once __DIR__ . '/includes/header.php';
?>

<style>
    body {
        background-color: var(--dark);
        font-family: 'Outfit', sans-serif;
    }

    .entry-container {
        max-width: 480px;
        margin: 60px auto;
        padding: 0 20px;
    }

    .entry-card {
        background: var(--dark-light);
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.05);
        padding: 50px 40px;
        text-align: center;
        transition: transform 0.3s ease;
    }
    
    .entry-card:hover {
        transform: translateY(-5px);
    }

    /* Icon Box */
    .icon-box {
        width: 80px;
        height: 80px;
        background: rgba(212, 175, 55, 0.1); /* Gold low opacity */
        color: #d4af37;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 25px;
    }

    .entry-title {
        color: var(--white);
        font-family: 'Playfair Display', serif;
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .entry-subtitle {
        color: var(--text-muted);
        font-size: 1.05rem;
        line-height: 1.6;
        margin-bottom: 35px;
        font-weight: 300;
    }

    /* Form Styles */
    .form-group {
        margin-bottom: 25px;
        text-align: left;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: var(--text-main);
        font-size: 0.9rem;
        margin-left: 5px;
    }

    .form-input {
        width: 100%;
        padding: 15px 20px;
        border: 1px solid rgba(255,255,255,0.1);
        background: rgba(255,255,255,0.05);
        color: var(--white);
        border-radius: 5px;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        text-align: center;
        letter-spacing: 2px;
        font-family: monospace;
        font-weight: bold;
        box-sizing: border-box;
    }

    .form-input:focus {
        border-color: #d4af37;
        outline: none;
        box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1);
    }

    .form-input::placeholder {
        color: #666;
        font-weight: normal;
        font-family: 'Outfit', sans-serif;
        letter-spacing: normal;
    }

    .btn-submit {
        width: 100%;
        padding: 15px;
        background-color: var(--primary);
        color: var(--dark);
        border: none;
        border-radius: 5px;
        font-size: 1.1rem;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.3s;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .btn-submit:hover {
        background-color: var(--primary-light);
        color: var(--dark);
    }

    /* Animation */
    .fade-in { animation: fadeIn 0.6s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

</style>

<div class="entry-container fade-in">
    <div class="entry-card">
        
        <div class="icon-box">
            <i class="fas fa-ticket-alt"></i>
        </div>

        <h1 class="entry-title">Join Your Group</h1>
        <p class="entry-subtitle">
            Please enter the unique <strong>Group Code</strong> provided by your tour guide to select your meal preference.
        </p>

        <form method="get" action="group-menu.php">
            <div class="form-group">
                <label for="code" class="form-label">Enter Group Code</label>
                <input type="text" id="code" name="code" class="form-input" 
                       placeholder="Ex: TR-2026-005" required autocomplete="off">
            </div>
            
            <button type="submit" class="btn-submit">
                View Menu <i class="fas fa-arrow-right"></i>
            </button>
        </form>

    </div>

    <div style="text-align:center; margin-top: 25px;">
        <a href="index.php" style="color:var(--text-muted); text-decoration:none; font-size:0.9rem; transition:var(--transition);">
            &larr; Back to Home Page
        </a>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>