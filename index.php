<?php
$pageTitle = 'Novexa Web Development Studio';
$pageDesc  = 'Novexa is a web development studio building fast, beautiful, conversion focused websites, e-commerce stores and web applications with PHP & MySQL.';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/components.php';

$featured = get_projects(3, true);
?>

<!-- ============ HERO ============ -->
<section class="hero">
    <div class="hero-bg"><div class="orb orb-1"></div><div class="orb orb-2"></div></div>
    <div class="container hero-inner">
        <div class="hero-copy">
           
            <h1 class="reveal" style="--d:.08s">We craft websites that <em>grow</em> your business.</h1>
            <p class="lead reveal" style="--d:.16s">Novexa is a web development studio. We design and build fast, beautiful, conversion-focused websites and web applications that turn visitors into loyal customers.</p>
            <div class="hero-actions reveal" style="--d:.24s">
                <a href="contact.php" class="btn btn-primary btn-lg">Start a Project <?= icon('arrow', 18) ?></a>
                <a href="portfolio.php" class="btn btn-ghost btn-lg">View Our Work</a>
            </div>
            <!-- <div class="hero-stats reveal" style="--d:.32s">
                <div><strong data-count="50" data-suffix="+">50+</strong><span>Projects delivered</span></div>
                <div><strong data-count="30" data-suffix="+">30+</strong><span>Happy clients</span></div>
                <div><strong data-count="98" data-suffix="%">98%</strong><span>Client satisfaction</span></div>
            </div> -->
        </div>

        <div class="hero-laptop reveal" style="--d:.2s" aria-hidden="true">
            <div class="laptop-tilt">
                <!-- <div class="lp-chip lp-chip-a"><?= icon('code', 18) ?> PHP</div>
                <div class="lp-chip lp-chip-b"><?= icon('database', 18) ?> MySQL</div>
                <div class="lp-chip lp-chip-c"><?= icon('smartphone', 18) ?> Responsive</div> -->

                <div class="laptop">
                    <div class="lp-lid">
                        <div class="lp-screen">
                            <span class="lp-cam"></span>

                            <video class="lp-video" autoplay loop muted playsinline preload="metadata" poster="assets/img/Novexa.png">
                                <source src="assets/img/video.mp4" type="video/mp4">
                            </video>

                            <span class="lp-shine"></span>
                        </div>
                    </div>
                    <div class="lp-base"></div>
                    <div class="lp-glow"></div>
                </div>
            </div>
        </div>
        <script src="assets/js/hero.js" defer></script>
    </div>
</section>

<!-- ============ TECH MARQUEE ============ -->
<div class="marquee" aria-label="Technologies we work with">
    <div class="marquee-track">
        <?php for ($i = 0; $i < 2; $i++): foreach (['PHP', 'MySQL', 'JavaScript', 'HTML5', 'CSS3', 'REST APIs', 'Laravel', 'SEO'] as $t): ?>
            <span><?= e($t) ?></span>
        <?php endforeach; endfor; ?>
    </div>
</div>

<!-- ============ SERVICES ============ -->
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">What we do</p>
            <h2>Everything you need to <em>win online</em></h2>
            <p>From a sharp brand website to a full custom web application, we handle design, development and launch under one roof.</p>
        </div>
        <div class="grid grid-3">
            <?php
            $services = [
                ['layout',   'Website Design',       'Modern, responsive interfaces designed around your brand and your customers, built to look stunning on every screen.'],
                ['code',     'Custom Development',   'Clean, secure PHP & MySQL development tailored to your exact business logic, with no bloated templates.'],
                ['cart',     'E-Commerce Stores',    'High-converting online stores with secure checkout, inventory management and payment integrations.'],
                ['database', 'Web Applications',     'Dashboards, portals and internal tools that automate your workflow and scale with your growth.'],
                ['search',   'SEO & Performance',    'Speed optimisation and technical SEO so your site loads instantly and ranks where customers search.'],
                ['wrench',   'Maintenance & Support','Updates, backups, security and improvements, so your website stays fast, safe and current.'],
            ];
            foreach ($services as $i => [$ic, $t, $d]): ?>
                <div class="card reveal" style="--d:<?= $i * .07 ?>s">
                    <div class="card-icon"><?= icon($ic, 26) ?></div>
                    <h3><?= e($t) ?></h3>
                    <p><?= e($d) ?></p>
                    <a href="services.php" class="more">Learn more <?= icon('arrow', 16) ?></a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ ABOUT PREVIEW ============ -->
<section class="section section-light">
    <div class="container split">
        <div class="split-media reveal">
            <!-- Yahan se grid-bg hata dein -->
            <div class="media-frame why-visual-clean">
                <img src="assets/img/whynovexa.jpg" alt="Novexa N logo mark">
            </div>
            <div class="floating-chip chip-a"><strong>5+ yrs</strong>Crafting the web</div>
            <div class="floating-chip chip-b"><strong>100%</strong>Custom code</div>
        </div>
    
        <div class="reveal" style="--d:.1s">
            <p class="eyebrow">Why Novexa</p>
            <h2>A studio that treats your project <em>like its own</em></h2>
            <p>We are a focused team of designers and developers who care about craft. No templates, no shortcuts, just thoughtful, performance-driven websites built around your goals.</p>
            <ul class="checklist">
                <li><span class="tick"><?= icon('check', 16) ?></span><span><strong>Design that converts</strong>: beautiful and strategic, not just pretty.</span></li>
                <li><span class="tick"><?= icon('check', 16) ?></span><span><strong>Built for speed</strong>: lightweight code that loads in a blink.</span></li>
                <li><span class="tick"><?= icon('check', 16) ?></span><span><strong>Transparent process</strong>: clear milestones, honest timelines, no surprises.</span></li>
                <li><span class="tick"><?= icon('check', 16) ?></span><span><strong>Support after launch</strong>: we stay with you as you grow.</span></li>
            </ul>
            <a href="about.php" class="btn btn-dark">About Novexa <?= icon('arrow', 16) ?></a>
        </div>
    </div>
</section>

<!-- ============ FEATURED WORK ============ -->
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">Selected work</p>
            <h2>Projects we're <em>proud of</em></h2>
            <p>A glimpse at the websites and platforms we've built for ambitious brands.</p>
        </div>
        <div class="grid grid-3">
            <?php foreach ($featured as $i => $p) render_project($p, $i * .1); ?>
        </div>
        <div style="text-align:center;margin-top:50px" class="reveal">
            <a href="portfolio.php" class="btn btn-ghost btn-lg">View Full Portfolio <?= icon('arrow-ur', 18) ?></a>
        </div>
    </div>
</section>

<!-- ============ PROCESS PREVIEW ============ -->
<section class="section section-alt">
    <div class="container">
        <div class="section-head center reveal">
            <p class="eyebrow">How we work</p>
            <h2>A simple process, <em>brilliant results</em></h2>
        </div>
        <div class="mini-steps">
            <div class="mini-step reveal"><h4>Discover</h4><p>We learn your goals, audience and competition.</p></div>
            <div class="mini-step reveal" style="--d:.08s"><h4>Design</h4><p>Wireframes and visuals shaped around your brand.</p></div>
            <div class="mini-step reveal" style="--d:.16s"><h4>Develop</h4><p>Clean, fast, secure code with regular previews.</p></div>
            <div class="mini-step reveal" style="--d:.24s"><h4>Launch</h4><p>Testing, go-live and ongoing support.</p></div>
        </div>
        <div style="text-align:center;margin-top:50px" class="reveal">
            <a href="process.php" class="btn btn-primary">See the full process <?= icon('arrow', 16) ?></a>
        </div>
    </div>
</section>

<!-- ============ WHY / STATS ============ -->
<section class="section">
    <div class="container">
        <div class="section-head center reveal">
            <p class="eyebrow">The Novexa difference</p>
            <h2>Why clients <em>choose us</em></h2>
        </div>
        <div class="grid grid-4">
            <?php
            $why = [
                ['zap',   'Lightning fast',   'Performance-first builds that score high on speed tests.'],
                ['shield','Secure by default','Validated input, prepared queries and hardened forms.'],
                ['smartphone','Fully responsive','Pixel-perfect on phones, tablets and desktops.'],
                ['users', 'Real partnership', 'Direct access to the people building your product.'],
            ];
            foreach ($why as $i => [$ic, $t, $d]): ?>
                <div class="card reveal" style="--d:<?= $i * .07 ?>s">
                    <div class="card-icon"><?= icon($ic, 26) ?></div>
                    <h3 style="font-size:1.2rem"><?= e($t) ?></h3>
                    <p><?= e($d) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
     
    </div>
</section>




<!-- ============ FAQ ============ -->
<section class="section">
    <div class="container">
        <div class="section-head center reveal">
            <p class="eyebrow">FAQ</p>
            <h2>Questions? <em>Answered.</em></h2>
        </div>
        <?php render_faq(); ?>
    </div>
</section>

<?php render_cta(); ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
