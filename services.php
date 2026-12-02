<?php
$pageTitle = 'Services Novexa Web Development Studio';
$pageDesc  = 'Website design, custom PHP & MySQL development, e-commerce, web applications, SEO and maintenance from Novexa web development studio.';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/components.php';

render_page_hero('Services built to help your business <em>grow online.</em>', 'From first sketch to final launch, we cover every part of your web presence with design, development and support.', 'Services');

$services = [
    ['web-design',  'layout',     'Website Design', 'Beautiful, on-brand interfaces that guide visitors toward action. We design with strategy, not just aesthetics.', ['Custom UI/UX design', 'Responsive layouts for every device', 'Brand-aligned visual systems', 'Interactive prototypes']],
    ['development', 'code',       'Custom Development', 'Hand-written PHP and MySQL code tailored to your needs: secure, scalable and easy to maintain.', ['PHP & MySQL back ends', 'Admin panels & content management', 'Third-party API integrations', 'Clean, documented code']],
    ['ecommerce',   'cart',       'E-Commerce', 'Online stores that make buying effortless, with checkout flows engineered to reduce drop-off.', ['Product & inventory management', 'Secure payment integration', 'Order tracking & emails', 'Discounts & customer accounts']],
    ['web-apps',    'database',   'Web Applications', 'Custom portals, dashboards and internal tools that streamline operations and delight users.', ['Role-based user access', 'Dashboards & reporting', 'Booking & management systems', 'Automation of manual workflows']],
    ['seo',         'search',     'SEO & Performance', 'Get found and load fast. Technical SEO and speed work that help you rank and convert.', ['Technical SEO audit & fixes', 'Page speed optimisation', 'Meta, schema & sitemap setup', 'Analytics & tracking']],
    ['software',     'wrench',     'Software Development', 'Tailored software systems, dashboards and internal tools designed to streamline operations and scale with your business.', ['Role-based web & admin systems', 'Relational database & API setup', 'Automated workflows & reports', 'Clean architecture & handover']]
];
?>

<section class="section section-light">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">Our expertise</p>
            <h2>Six ways we <em>move you forward</em></h2>
        </div>
        <?php foreach ($services as $i => [$id, $ic, $title, $desc, $points]): ?>
            <div class="service-row reveal" id="<?= e($id) ?>">
                <div class="card-icon"><?= icon($ic, 32) ?></div>
                <div>
                    <p class="eyebrow">0<?= $i + 1 ?></p>
                    <h3><?= e($title) ?></h3>
                    <p><?= e($desc) ?></p>
                    <a href="contact.php" class="btn btn-dark" style="margin-top:10px">Discuss this service <?= icon('arrow', 16) ?></a>
                </div>
                <ul>
                    <?php foreach ($points as $pt): ?>
                        <li><?= icon('check', 18) ?> <?= e($pt) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Packages -->
<section class="section">
    <div class="container">
        <div class="section-head center reveal">
            <p class="eyebrow">Packages</p>
            <h2>Flexible ways to <em>work together</em></h2>
            <p>Every project is quoted individually. These starting points help you see what's possible. Contact us for an exact estimate.</p>
        </div>
        <div class="grid grid-3 pricing">
            <div class="card price-card reveal">
                <div class="tier">Starter</div>
                <h3>Business Website</h3>
                <p>Perfect for new businesses that need a professional online presence.</p>
                <ul>
                    <li><?= icon('check', 16) ?> Up to 5 custom pages</li>
                    <li><?= icon('check', 16) ?> Responsive design</li>
                    <li><?= icon('check', 16) ?> Contact form with database</li>
                    <li><?= icon('check', 16) ?> Basic SEO setup</li>
                </ul>
                <a href="contact.php" class="btn btn-ghost">Request a quote</a>
            </div>
            <div class="card price-card featured reveal" style="--d:.08s">
                <div class="tier">Most popular</div>
                <h3>Growth Website</h3>
                <p>For brands that want a premium site with advanced features.</p>
                <ul>
                    <li><?= icon('check', 16) ?> Up to 12 custom pages</li>
                    <li><?= icon('check', 16) ?> Admin panel / CMS</li>
                    <li><?= icon('check', 16) ?> Advanced animations & UX</li>
                    <li><?= icon('check', 16) ?> SEO & speed optimisation</li>
                    <li><?= icon('check', 16) ?> 3 months free support</li>
                </ul>
                <a href="contact.php" class="btn btn-dark">Request a quote</a>
            </div>
            <div class="card price-card reveal" style="--d:.16s">
                <div class="tier">Custom</div>
                <h3>Web Application</h3>
                <p>Full custom platforms, portals and e-commerce built for scale.</p>
                <ul>
                    <li><?= icon('check', 16) ?> Custom features & logic</li>
                    <li><?= icon('check', 16) ?> User accounts & roles</li>
                    <li><?= icon('check', 16) ?> Payment & API integrations</li>
                    <li><?= icon('check', 16) ?> Dedicated project manager</li>
                </ul>
                <a href="contact.php" class="btn btn-ghost">Request a quote</a>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section section-alt">
    <div class="container">
        <div class="section-head center reveal">
            <p class="eyebrow">FAQ</p>
            <h2>Common <em>questions</em></h2>
        </div>
        <?php render_faq(); ?>
    </div>
</section>

<?php render_cta(); ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
