<?php
$pageTitle = 'Our Process Novexa Web Development Studio';
$pageDesc  = 'See how Novexa takes your website from idea to launch: discovery, design, development, testing and ongoing support.';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/components.php';

render_page_hero('A clear process from <em>idea to launch.</em>', 'No guesswork, no surprises. Here is exactly how we turn your vision into a high-performing website.', 'Our Process');

$steps = [
    ['Discovery', 'We start with a conversation. We dig into your business, audience, competitors and goals so every decision that follows is grounded in strategy.', ['Kickoff call', 'Goals & audience', 'Scope & timeline']],
    ['Strategy & Planning', 'We map out the sitemap, features and content structure, then deliver a clear proposal with milestones and a fixed estimate.', ['Sitemap', 'Feature list', 'Proposal']],
    ['Design', 'Wireframes become polished, on-brand designs. You review and refine with us until every screen feels exactly right.', ['Wireframes', 'UI design', 'Feedback rounds']],
    ['Development', 'We build with clean PHP and MySQL, sharing previews along the way so you always see progress and can steer the result.', ['Front-end build', 'Back-end & database', 'Integrations']],
    ['Testing & Launch', 'We test across devices and browsers, tune performance and security, then take your site live smoothly.', ['QA testing', 'Speed & SEO checks', 'Go-live']],
    ['Support & Growth', 'Launch is the beginning. We provide post-launch support and can continue improving your site as your business grows.', ['Free support window', 'Maintenance plans', 'Ongoing improvements']],
];
?>

<section class="section">
    <div class="container" style="max-width:960px">
        <div class="section-head reveal">
            <p class="eyebrow">Step by step</p>
            <h2>Six stages, <em>zero surprises</em></h2>
        </div>
        <div class="timeline">
            <?php foreach ($steps as $i => [$title, $desc, $meta]): ?>
                <div class="step reveal">
                    <div class="step-num"><?= $i + 1 ?></div>
                    <div class="step-body">
                        <h3><?= e($title) ?></h3>
                        <p><?= e($desc) ?></p>
                        <div class="step-meta">
                            <?php foreach ($meta as $m): ?><span><?= e($m) ?></span><?php endforeach; ?>
                            
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div class="section-head center reveal">
            <p class="eyebrow">What you can expect</p>
            <h2>Our <em>working principles</em></h2>
        </div>
        <div class="grid grid-3">
            <div class="card reveal"><div class="card-icon"><?= icon('compass', 26) ?></div><h3>Total transparency</h3><p>Fixed estimates, clear milestones and regular updates, so you always know where your project stands.</p></div>
            <div class="card reveal" style="--d:.08s"><div class="card-icon"><?= icon('users', 26) ?></div><h3>You stay involved</h3><p>Feedback rounds at every stage mean the final result reflects your vision, not our assumptions.</p></div>
            <div class="card reveal" style="--d:.16s"><div class="card-icon"><?= icon('rocket', 26) ?></div><h3>On-time delivery</h3><p>We plan realistically and communicate early, so launch day arrives when we said it would.</p></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head center reveal">
            <p class="eyebrow">FAQ</p>
            <h2>Process <em>questions</em></h2>
        </div>
        <?php render_faq(); ?>
    </div>
</section>

<?php render_cta('Ready to kick off <em>your project?</em>', 'Book a free call'); ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
