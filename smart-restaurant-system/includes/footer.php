</main>

<footer class="site-footer"
    style="background: #1a1a1a; color: #d4af37; padding: 40px 0; margin-top: 60px; text-align: center; border-top: 4px solid #d4af37;">
    <div class="container">
        <p style="margin: 0; font-weight: 600;">
            &copy; <?php echo date('Y'); ?> <a href="<?php echo $baseUrl; ?>/admin/index.php" style="color: inherit; text-decoration: none;">Chef Lady Smart Restaurant System</a>.
        </p>
        <p style="font-size: 0.85rem; color: #888; margin-top: 10px;">
            Elegance in every bite.
        </p>
        <div style="margin-top: 20px; display: flex; justify-content: center; gap: 20px;">
            <a href="index.php" style="color: white; text-decoration: none;">Home</a>
            <a href="contact.php" style="color: white; text-decoration: none;">Contact</a>
        </div>
    </div>
</footer>

<?php
$url = function_exists('base_url') ? base_url() : '';
?>
<script src="<?php echo $url; ?>/assets/js/script.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</body>

</html>