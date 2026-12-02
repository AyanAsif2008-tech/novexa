<?php
/** Reusable UI blocks shared between pages */

function render_project(array $p, int $delay = 0): void
{
    $accent = preg_match('/^#[0-9a-fA-F]{6}$/', $p['accent'] ?? '') ? $p['accent'] : '#C6F432';
    $tags   = array_filter(array_map('trim', explode(',', $p['tags'] ?? '')));
    $img    = project_image($p);
    $url    = project_link($p);
    ?>
    <article class="project reveal" style="--accent:<?= e($accent) ?>;--d:<?= $delay ?>s" data-category="<?= e($p['category']) ?>">
        <div class="project-thumb<?= $img ? ' has-image' : '' ?>">
            <?php if ($img): ?>
                <?php if ($url): ?>
                    <a class="project-shot" href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer" aria-label="Visit <?= e($p['title']) ?>">
                        <img src="<?= e($img) ?>" alt="<?= e($p['title']) ?> website screenshot" loading="lazy">
                    </a>
                <?php else: ?>
                    <div class="project-shot"><img src="<?= e($img) ?>" alt="<?= e($p['title']) ?> website screenshot" loading="lazy"></div>
                <?php endif; ?>
            <?php else: ?>
            <div class="browser">
                <div class="browser-bar"><i></i><i></i><i></i><span><?= e(strtolower(preg_replace('/[^a-z0-9]+/i', '', $p['title']))) ?>.com</span></div>
                <div class="browser-body">
                    <div class="sk-hero"></div>
                    <div class="sk w80"></div>
                    <div class="sk w60"></div>
                    <div class="sk-row"><div></div><div></div><div></div></div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <div class="project-body">
            <div class="project-cat"><?= e($p['category']) ?></div>
            <h3><?= e($p['title']) ?></h3>
            <p><?= e($p['description']) ?></p>
            <div class="tags">
                <?php foreach ($tags as $t): ?><span><?= e($t) ?></span><?php endforeach; ?>
            </div>
            <?php if ($url): ?>
                <a class="project-visit" href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer">Visit Project <?= icon('arrow-ur', 16) ?></a>
            <?php endif; ?>
        </div>
    </article>
    <?php
}

function render_cta(string $title = 'Ready to build something <em>remarkable?</em>', string $button = 'Start a Project'): void
{
    ?>
    <section class="section" style="padding-top:0">
        <div class="container">
            <div class="cta-band reveal">
                <h2><?= $title /* trusted markup, defined in code */ ?></h2>
                <a href="contact.php" class="btn btn-dark btn-lg"><?= e($button) ?> <?= icon('arrow', 18) ?></a>
            </div>
        </div>
    </section>
    <?php
}

function render_page_hero(string $title, string $subtitle, string $crumb = ''): void
{
    $slug = basename(current_page(), '.php');
    ?>
    <section class="page-hero hero-<?= e($slug) ?>">
        <div class="hero-bg">
            <div class="hero-aurora"></div>
            <div class="orb orb-1"></div>
            <?php render_hero_art($slug); ?>
        </div>
        <div class="container">
            <h1 class="reveal" style="--d:.08s"><?= $title /* trusted markup, defined in code */ ?></h1>
            <p class="reveal" style="--d:.16s"><?= e($subtitle) ?></p>
        </div>
    </section>
    <?php
}

/** Decorative, page-specific artwork for the inner-page hero backgrounds. */
function render_hero_art(string $slug): void
{
    echo '<div class="hero-art art-' . e($slug) . '" aria-hidden="true">';
    switch ($slug) {
case 'about': ?>
            <div class="about-hero-media">
                <div class="media-frame story-clean">
                    <svg class="about-story-desk" viewBox="0 0 600 420" preserveAspectRatio="xMidYMid meet" aria-hidden="true">
                        <defs>
                            <linearGradient id="dkTop" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2d2f36"/><stop offset="1" stop-color="#1a1b1f"/></linearGradient>
                            <linearGradient id="dkEdge" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#3c3e46"/><stop offset="1" stop-color="#121316"/></linearGradient>
                            <linearGradient id="dkLeg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#25262b"/><stop offset="1" stop-color="#25262b" stop-opacity="0"/></linearGradient>
                            <linearGradient id="dkMon" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#3d3f46"/><stop offset="1" stop-color="#141518"/></linearGradient>
                            <linearGradient id="dkLeaf" x1="0" y1="1" x2="0" y2="0"><stop offset="0" stop-color="#6f9a10"/><stop offset="1" stop-color="#C6F432"/></linearGradient>
                            <radialGradient id="dkGlow" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#C6F432" stop-opacity=".30"/><stop offset=".55" stop-color="#3DA9FF" stop-opacity=".16"/><stop offset="1" stop-color="#3DA9FF" stop-opacity="0"/></radialGradient>
                            <radialGradient id="dkFloor" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#C6F432" stop-opacity=".28"/><stop offset="1" stop-color="#C6F432" stop-opacity="0"/></radialGradient>
                            <pattern id="dkKeys" width="9" height="6" patternUnits="userSpaceOnUse"><rect x="1" y="1" width="7" height="4" rx="1.2" fill="#363840"/></pattern>
                            <clipPath id="dkClip"><rect x="160" y="80" width="280" height="168" rx="6"/></clipPath>
                        </defs>

                        <!-- ambient glow -->
                        <ellipse class="dk-glow" cx="300" cy="190" rx="270" ry="170" fill="url(#dkGlow)"/>

                        <!-- desk -->
                        <rect x="40" y="396" width="12" height="24" fill="url(#dkLeg)"/>
                        <rect x="548" y="396" width="12" height="24" fill="url(#dkLeg)"/>
                        <polygon points="70,330 530,330 592,386 8,386" fill="url(#dkTop)"/>
                        <path d="M70 330 H530 L592 386" fill="none" stroke="rgba(198,244,50,.35)" stroke-width="1.2"/>
                        <rect x="8" y="386" width="584" height="12" rx="4" fill="url(#dkEdge)"/>
                        <ellipse cx="300" cy="352" rx="150" ry="16" fill="url(#dkFloor)"/>

                        <!-- monitor -->
                        <rect x="288" y="256" width="24" height="76" fill="url(#dkMon)"/>
                        <rect x="236" y="330" width="128" height="10" rx="5" fill="url(#dkMon)"/>
                        <rect x="236" y="330" width="128" height="2" rx="1" fill="rgba(255,255,255,.28)"/>
                        <rect x="150" y="70" width="300" height="190" rx="13" fill="url(#dkMon)" stroke="rgba(255,255,255,.18)"/>
                        <rect x="160" y="80" width="280" height="168" rx="6" fill="#0B0B0C"/>
                        <circle cx="300" cy="254" r="1.8" fill="#C6F432"/>

                        <!-- monitor screen image slot + cursor -->
                        <g clip-path="url(#dkClip)">
                            <image href="assets/img/code.png" x="160" y="80" width="280" height="168" preserveAspectRatio="xMidYMid slice"/>
                            <g class="dk-cursor"><path d="M372 176 l0 15 l4 -4 l3 7 l3 -1.5 l-3 -7 l5.5 0 z" fill="#fff" stroke="#0B0B0C" stroke-width="1"/></g>
                        </g>

                        <!-- keyboard -->
                        <polygon points="196,356 404,356 421,377 179,377" fill="#1a1b1f" stroke="rgba(255,255,255,.14)"/>
                        <polygon points="200,358 400,358 415,375 185,375" fill="url(#dkKeys)"/>
                        <rect x="252" y="369" width="96" height="4" rx="2" fill="#41444c"/>
                        <rect x="384" y="360" width="14" height="4" rx="1.5" fill="#C6F432"/>

                        <!-- mouse -->
                        <g class="dk-mouse">
                            <path d="M452 352 C452 340 468 340 470 330" fill="none" stroke="#2c2e34" stroke-width="2"/>
                            <rect x="443" y="352" width="18" height="26" rx="9" fill="#202126" stroke="rgba(255,255,255,.2)"/>
                            <path d="M452 352 V362" stroke="rgba(255,255,255,.2)"/>
                            <rect x="450.5" y="354" width="3" height="6" rx="1.5" fill="#C6F432"/>
                        </g>

                        <!-- coffee mug -->
                        <g transform="translate(512 364)">
                            <ellipse cx="0" cy="2" rx="14" ry="4" fill="rgba(0,0,0,.45)"/>
                            <path d="M13 -20 q11 1 10 10 q-1 8 -11 8" fill="none" stroke="#C6F432" stroke-width="3"/>
                            <rect x="-13" y="-26" width="26" height="26" rx="3" fill="#C6F432"/>
                            <ellipse cx="0" cy="-26" rx="13" ry="4" fill="#9bc21c"/>
                            <ellipse cx="0" cy="-26" rx="10.5" ry="2.8" fill="#2a1b12"/>
                            <g class="dk-steam"><path d="M-4 -32 q-4 -6 0 -11"/><path d="M2 -32 q-4 -6 0 -11"/><path d="M8 -32 q-4 -6 0 -11"/></g>
                        </g>

                        <!-- plant -->
                        <g class="dk-plant">
                            <path d="M62 330 C42 304 30 286 40 252 C60 270 64 300 62 330z" fill="url(#dkLeaf)"/>
                            <path d="M62 330 C70 296 88 280 110 270 C106 298 86 318 62 330z" fill="url(#dkLeaf)" opacity=".92"/>
                            <path d="M62 330 C56 296 60 270 74 244 C86 272 78 304 62 330z" fill="url(#dkLeaf)" opacity=".85"/>
                        </g>
                        <path d="M44 330 H80 L75 360 H49z" fill="#d8dbe0"/>
                        <path d="M44 330 H80 L79 335 H45z" fill="#b6bac2"/>
                    </svg>
                </div>
            </div>
            <?php break;

        case 'services':
            $tiles = [
                ['code',     50, 22, 'big'],
                ['layout',   76, 40, ''],
                ['cart',     24, 42, 'blue'],
                ['database', 50, 58, 'blue'],
                ['search',   80, 76, ''],
                ['wrench',   22, 76, ''],
            ];
            ?>
            <div class="art-stage">
                <svg class="links" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <line x1="50" y1="22" x2="76" y2="40"/><line x1="50" y1="22" x2="24" y2="42"/>
                    <line x1="76" y1="40" x2="50" y2="58"/><line x1="24" y1="42" x2="50" y2="58"/>
                    <line x1="50" y1="58" x2="80" y2="76"/><line x1="50" y1="58" x2="22" y2="76"/>
                    <line x1="76" y1="40" x2="80" y2="76"/><line x1="24" y1="42" x2="22" y2="76"/>
                </svg>
                <?php foreach ($tiles as $i => [$ic, $x, $y, $cls]): ?>
                    <div class="art-tile <?= $cls ?>" style="left:<?= $x ?>%;top:<?= $y ?>%;animation-delay:-<?= $i * 0.9 ?>s"><?= icon($ic, $cls === 'big' ? 40 : 30) ?></div>
                <?php endforeach; ?>
            </div>
            <?php break;

        case 'portfolio':
            // layered project pictures (front layer = first project); missing pictures get a titled placeholder
            $shots  = get_hero_projects(3);
            $layers = ['w3' => 0, 'w2' => 1, 'w1' => 2];
            ?>
            <div class="art-stage">
                <?php foreach ($layers as $w => $idx): $sp = $shots[$idx] ?? null; if (!$sp) continue;
                    $simg = project_image($sp);
                    $sacc = preg_match('/^#[0-9a-fA-F]{6}$/', $sp['accent'] ?? '') ? $sp['accent'] : '#C6F432'; ?>
                    <div class="art-win <?= $w ?>">
                        <div class="browser-bar"><i></i><i></i><i></i></div>
                        <?php if ($simg): ?>
                            <img class="art-shot" src="<?= e($simg) ?>" alt="">
                        <?php else: ?>
                            <div class="art-shot art-shot-empty" style="--c:<?= e($sacc) ?>"><span><?= e($sp['title']) ?></span></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php break;

        case 'process': ?>
            <svg viewBox="0 0 600 420" preserveAspectRatio="xMidYMid meet">
                <path class="track" d="M60,330 C115,330 125,215 180,215 S255,275 310,275 S380,150 430,150 S500,100 550,100"/>
                <path class="route" pathLength="1" d="M60,330 C115,330 125,215 180,215 S255,275 310,275 S380,150 430,150 S500,100 550,100"/>
                <?php foreach ([[60, 330, 1], [180, 215, 2], [310, 275, 3], [430, 150, 4]] as $i => [$x, $y, $n]): ?>
                    <g class="node n<?= $n ?>" transform="translate(<?= $x ?> <?= $y ?>)">
                        <circle class="halo" r="22"/><circle class="core" r="17"/><text><?= $n ?></text>
                    </g>
                <?php endforeach; ?>
                <g class="node goal n5" transform="translate(550 100)">
                    <circle class="halo" r="30"/><circle class="core" r="24"/>
                    <g transform="translate(-12 -12)" style="color:#0B0B0C"><?= icon('rocket', 24) ?></g>
                </g>
            </svg>
            <?php break;

        case 'contact': ?>
            <svg viewBox="0 0 600 420" preserveAspectRatio="xMidYMid meet">
                <circle class="wave" cx="300" cy="210" r="110"/>
                <circle class="wave w2" cx="300" cy="210" r="110"/>
                <circle class="wave w3" cx="300" cy="210" r="110"/>
                <circle class="orbit-ring" cx="300" cy="210" r="150"/>
                <g class="orbit">
                    <g class="chan" transform="translate(300 60)"><circle r="26"/><g transform="translate(-13 -13)"><?= icon('mail', 26) ?></g></g>
                    <g class="chan" transform="translate(430 285)"><circle r="26"/><g transform="translate(-13 -13)"><?= icon('phone', 26) ?></g></g>
                    <g class="chan wa" transform="translate(170 285)"><circle r="26"/><g transform="translate(-14 -14)"><?= whatsapp_icon(28) ?></g></g>
                </g>
                <g class="hub"><circle cx="300" cy="210" r="46"/><g transform="translate(282 192)"><?= icon('mail', 36) ?></g></g>
            </svg>
            <?php break;
    }
    echo '</div>';
}

function render_faq(): void
{
    $faqs = [
        ['How long does a typical website take?', 'A business website usually takes 3–5 weeks from kickoff to launch. Larger custom web applications and e-commerce builds take 6–12 weeks depending on scope. We agree on a clear timeline before we start.'],
        ['What technologies do you use?', 'We build on PHP and MySQL with modern HTML, CSS and JavaScript. This stack is fast, affordable to host, and easy to maintain, and it runs everywhere from shared hosting to cloud servers.'],
        ['Will my website work on mobile devices?', 'Absolutely. Every site we build is fully responsive and tested on phones, tablets and desktops before launch.'],
        ['Do you offer support after launch?', 'Yes. Every project includes a free support window after launch, and we offer monthly maintenance plans for updates, backups, security and performance monitoring.'],
        ['How does pricing work?', 'We quote per project after understanding your goals, so you pay for what you actually need. You get a fixed, transparent estimate with milestones: no surprises.'],
        ['Can you redesign or fix my existing website?', 'Of course. We regularly modernise outdated sites, improve speed and SEO, and fix bugs, without starting from scratch if that is not necessary.'],
    ];
    ?>
    <div class="faq">
        <?php foreach ($faqs as $i => [$q, $a]): ?>
            <details class="reveal" style="--d:<?= $i * 0.05 ?>s">
                <summary><?= e($q) ?></summary>
                <p><?= e($a) ?></p>
            </details>
        <?php endforeach; ?>
    </div>
    <?php
}
