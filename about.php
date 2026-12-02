<?php
$pageTitle = 'About Us — Novexa Web Development Studio';
$pageDesc  = 'Meet Novexa: a web development studio of designers and developers building fast, beautiful, conversion-focused websites and web apps.';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/components.php';

render_page_hero('We are Novexa: a studio that builds the <em>web, beautifully.</em>', 'A small, focused team of designers and developers obsessed with craft, performance and the results our clients get.', 'About Us');
?>

<style>
    /* About page ke cards se border aur hover glowing effect hatane ke liye */
    .card,
    .card:hover,
    .team-card,
    .team-card:hover {
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        filter: none !important;
        transform: none !important;
    }

    .card::before,
    .card::after,
    .card:hover::before,
    .card:hover::after,
    .team-card::before,
    .team-card::after,
    .team-card:hover::before,
    .team-card:hover::after {
        content: none !important;
        display: none !important;
        box-shadow: none !important;
        background: none !important;
    }
</style>

<!-- Story -->
<section class="section">
    <div class="container split">
        <div class="reveal">
            <p class="eyebrow">Our story</p>
            <h2>Born from a belief that great web work should be <em>accessible</em></h2>
            <p>Novexa started with a simple frustration: too many businesses were stuck choosing between cheap, cookie-cutter websites and expensive agencies that treated them like a ticket number.</p>
            <p>We set out to build something different: a studio where every client gets senior attention, clean custom code and a website that genuinely moves the needle. Today we partner with startups, local businesses and growing brands to launch products they are proud of.</p>
            <a href="portfolio.php" class="btn btn-primary">See our work <?= icon('arrow', 16) ?></a>
        </div>
        <div class="split-media reveal" style="--d:.1s">
            <div class="media-frame story-clean">
                <img src="assets/img/About.jpg" alt="Novexa N logo mark">
            </div>
        </div>
    </div>
</section>

<!-- Mission / vision -->
<section class="section section-light">
    <div class="container">
        <div class="section-head center reveal">
            <p class="eyebrow">Purpose</p>
            <h2>What drives <em>everything we do</em></h2>
        </div>
        <div class="grid grid-3">
            <div class="card reveal"><div class="card-icon"><?= icon('target', 26) ?></div><h3>Our Mission</h3><p>To help ambitious businesses grow by delivering websites and web applications that are fast, beautiful and built to perform.</p></div>
            <div class="card reveal" style="--d:.08s"><div class="card-icon"><?= icon('eye', 26) ?></div><h3>Our Vision</h3><p>To be the studio founders trust first when they want a digital product built with care, honesty and technical excellence.</p></div>
            <div class="card reveal" style="--d:.16s"><div class="card-icon"><?= icon('heart', 26) ?></div><h3>Our Promise</h3><p>Clear communication, honest timelines and craftsmanship in every line of code, from the first call to long after launch.</p></div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">Our values</p>
            <h2>The principles we <em>build by</em></h2>
        </div>
        <div class="grid grid-4">
            <?php
            $values = [
                ['pen', 'Craft first', 'We sweat the details, from spacing and typography to database queries.'],
                ['zap', 'Performance matters', 'Every millisecond counts, so speed is a feature we design for.'],
                ['users', 'Partnership', 'We work with you, not just for you. Your goals are our goals.'],
                ['shield', 'Integrity', 'Honest advice, fair pricing and no hidden surprises. Ever.'],
            ];
            foreach ($values as $i => [$ic, $t, $d]): ?>
                <div class="card reveal" style="--d:<?= $i * .07 ?>s">
                    <div class="card-icon"><?= icon($ic, 26) ?></div>
                    <h3 style="font-size:1.2rem"><?= e($t) ?></h3>
                    <p><?= e($d) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Stats -->
<!-- <section class="section-alt">
    <div class="container">
        <div class="stats-band">
            <div class="stat"><strong data-count="50" data-suffix="+">50+</strong><span>Projects completed</span></div>
            <div class="stat"><strong data-count="30" data-suffix="+">30+</strong><span>Happy clients</span></div>
            <div class="stat"><strong data-count="5" data-suffix="+">5+</strong><span>Years of experience</span></div>
            <div class="stat"><strong data-count="98" data-suffix="%">98%</strong><span>Satisfaction rate</span></div>
        </div>
    </div>
</section> -->



<!-- Team -->
<section class="section">
    <div class="container">

        <div class="section-head center reveal">
            <p class="eyebrow">The team</p>
            <h2>The people behind <em>Novexa</em></h2>
            <p>Meet the minds, creativity and people behind our work.</p>
        </div>

        <div class="grid grid-2 ">

            <?php
            $team = [
                [
                    'name' => 'Ayan Asif',
                    'role' => 'Founder & Lead Developer',
                    'image' => 'assets/img/ayan.jpeg',
                    'about' => 'Leading Novexa with a passion for technology, development and building meaningful digital experiences.',
                    'linkedin' => 'https://www.linkedin.com/in/ayan-asif-55a475388',
                    'github' => 'https://github.com/AyanAsif2008-tech',
                    'instagram' => 'https://instagram.com/YOUR-USERNAME'
                ],
                [
                    'name' => 'Ravi',
                    'role' => 'UI/UX Designer',
                    'image' => 'assets/img/ravi.png',
                    'about' => 'Focused on creating clean, modern and user-friendly interfaces with attention to detail and creativity.',
                    'linkedin' => 'https://linkedin.com/in/YOUR-USERNAME',
                    'github' => 'https://github.com/YOUR-USERNAME',
                    'instagram' => 'https://instagram.com/YOUR-USERNAME'
                ]
             
            ];

            foreach ($team as $i => $member): ?>

                <div class="card team-card reveal"
                     style="--d:<?= $i * .07 ?>s">

                    <div class="avatar">
                        <img
                            src="<?= e($member['image']) ?>"
                            alt="<?= e($member['name']) ?>"
                        >
                    </div>

                    <h3><?= e($member['name']) ?></h3>

                    <span class="team-role">
                        <?= e($member['role']) ?>
                    </span>

                    <p class="team-about">
                        <?= e($member['about']) ?>
                    </p>

                    <div class="team-socials">

                        <a href="<?= e($member['linkedin']) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="LinkedIn">
                            <i class="ri-linkedin-fill"></i>
                        </a>

                        <a href="<?= e($member['github']) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="GitHub">
                            <i class="ri-github-fill"></i>
                        </a>

                        <a href="<?= e($member['instagram']) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Instagram">
                            <i class="ri-instagram-line"></i>
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>
    </div>
</section>



<?php render_cta('Let\'s create something <em>together.</em>', 'Get in touch'); ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
