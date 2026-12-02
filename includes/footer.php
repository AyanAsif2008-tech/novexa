</main>

<?php $flashSub = flash(); ?>

<footer class="footer">
    <div class="container">
        <div class="footer-cta reveal">
            <div>
                <p class="eyebrow">Let's build something great</p>
                <h2>Have an idea? <em>Let's make it real.</em></h2>
            </div>
            <a href="contact.php" class="btn btn-primary btn-lg">Start a Project <?= icon('arrow', 18) ?></a>
        </div>

        <div class="footer-grid">
            <div class="footer-brand">
                <a href="index.php" aria-label="Novexa home"><img src="assets/img/Novexa.png" alt="Novexa Web Development Studio" width="813" height="169"></a>
                <p>Novexa is a web development studio. We design and build fast, beautiful, conversion-focused websites and web applications for startups and growing businesses.</p>
                
               <?php
$remixIcons = [
    'instagram' => 'ri-instagram-line',
    'linkedin'  => 'ri-linkedin-fill',
    'github'    => 'ri-github-fill',
    'x'         => 'ri-twitter-x-line',
    'twitter'   => 'ri-twitter-x-line',
    'facebook'  => 'ri-facebook-fill',
    'youtube'   => 'ri-youtube-fill',
];
?>

<div class="socials">
    <?php foreach ($SOCIALS as $name => $url): if (!$url) continue;
        $key = strtolower(trim($name));
        $iconClass = $remixIcons[$key] ?? 'ri-global-line';
    ?>
        <a href="<?= e($url) ?>" target="_blank" rel="noopener" aria-label="<?= e($name) ?>">
            <i class="<?= e($iconClass) ?>"></i>
        </a>
    <?php endforeach; ?>
</div>
            </div>

            <div>
                <h4>Company</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="portfolio.php">Portfolio</a></li>
                    <li><a href="process.php">Our Process</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>

            <div>
                <h4>Services</h4>
                <ul>
                    <li><a href="services.php#web-design">Website Design</a></li>
                    <li><a href="services.php#development">Custom Development</a></li>
                    <li><a href="services.php#ecommerce">E-Commerce</a></li>
                    <li><a href="services.php#web-apps">Web Applications</a></li>
                    <li><a href="services.php#seo">SEO &amp; Performance</a></li>
                </ul>
            </div>

            <div>
                <h4>Get in touch</h4>
                <ul class="footer-contact">
                    <li><?= icon('mail', 18) ?> <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></li>
                    <li><?= icon('phone', 18) ?> <a href="tel:<?= e(preg_replace('/\s+/', '', SITE_PHONE)) ?>"><?= e(SITE_PHONE) ?></a></li>
                    <li><?= icon('pin', 18) ?> <span><?= e(SITE_ADDRESS) ?></span></li>
                </ul>
                <form class="subscribe" action="subscribe.php" method="post">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="return" value="<?= e($current) ?>">
                    <input type="email" name="email" placeholder="Your email for updates" required aria-label="Email address">
                    <button type="submit" aria-label="Subscribe"><?= icon('arrow', 18) ?></button>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Novexa Web Development Studio. All rights reserved.</p>
            <p>Crafted with care &middot; PHP &amp; MySQL</p>
        </div>
    </div>
</footer>

<?php if ($flashSub): ?>
    <div class="toast toast-<?= e($flashSub['type']) ?>" role="status"><?= e($flashSub['message']) ?></div>
<?php endif; ?>

<!-- Sticky WhatsApp button -->
<a href="<?= e(whatsapp_url()) ?>" class="whatsapp-float" target="_blank" rel="noopener" aria-label="Chat with Novexa on WhatsApp">
    <?= whatsapp_icon(30) ?>
    <span class="wa-label">Chat with us</span>
</a>

<script src="assets/js/main.js?v=1"></script>
</body>
</html>
