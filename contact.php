<?php
require_once __DIR__ . '/includes/functions.php';

$services = ['Website Design', 'Custom Development', 'E-Commerce Store', 'Web Application', 'SEO & Performance', 'Maintenance & Support', 'Other'];
$budgets  = ['Under PKR 30,000', 'PKR 30,000 – PKR 50,000', 'PKR 50,000 – PKR 80,000', 'PKR 80,000+', "Not sure yet"];

$errors = [];
$old    = ['name' => '', 'email' => '', 'phone' => '', 'service' => '', 'budget' => '', 'message' => ''];
$failed = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) {
        $old[$k] = trim((string) ($_POST[$k] ?? ''));
    }

    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $failed = 'Your session expired. Please refresh the page and try again.';
    } elseif (!empty($_POST['website'])) {
        // Honeypot filled in: pretend success so bots learn nothing.
        flash('success', 'Thank you! Your message has been sent.');
        header('Location: contact.php');
        exit;
    } else {
        if (mb_strlen($old['name']) < 2 || mb_strlen($old['name']) > 120) {
            $errors['name'] = 'Please enter your name.';
        }
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || strlen($old['email']) > 190) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if ($old['phone'] !== '' && !preg_match('/^[0-9+()\-\s]{6,40}$/', $old['phone'])) {
            $errors['phone'] = 'Please enter a valid phone number.';
        }
        if (!in_array($old['service'], $services, true)) {
            $old['service'] = '';
        }
        if (!in_array($old['budget'], $budgets, true)) {
            $old['budget'] = '';
        }
        if (mb_strlen($old['message']) < 10) {
            $errors['message'] = 'Please tell us a little more (at least 10 characters).';
        } elseif (mb_strlen($old['message']) > 4000) {
            $errors['message'] = 'Your message is too long (max 4000 characters).';
        }

        // Basic rate limit: one submission every 20 seconds per session
        if (!$errors && isset($_SESSION['last_submit']) && time() - $_SESSION['last_submit'] < 20) {
            $failed = 'Please wait a few seconds before sending another message.';
        }

        if (!$errors && !$failed) {
            $pdo = db();
            if (!$pdo) {
                $failed = 'We could not save your message right now. Please reach us on WhatsApp or by email instead.';
            } else {
                try {
                    $stmt = $pdo->prepare(
                        'INSERT INTO contact_messages (name, email, phone, service, budget, message, ip_address)
                         VALUES (:name, :email, :phone, :service, :budget, :message, :ip)'
                    );
                    $stmt->execute([
                        ':name'    => $old['name'],
                        ':email'   => $old['email'],
                        ':phone'   => $old['phone'] ?: null,
                        ':service' => $old['service'] ?: null,
                        ':budget'  => $old['budget'] ?: null,
                        ':message' => $old['message'],
                        ':ip'      => $_SERVER['REMOTE_ADDR'] ?? null,
                    ]);
                    $_SESSION['last_submit'] = time();
                    flash('success', "Thank you, {$old['name']}! Your message has been received and we'll get back to you within 24 hours.");
                    header('Location: contact.php');
                    exit;
                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    $failed = 'Something went wrong while saving your message. Please try again or contact us on WhatsApp.';
                }
            }
        }
    }
}

$notice = flash();

$pageTitle = 'Contact Us — Novexa Web Development Studio';
$pageDesc  = 'Get in touch with Novexa. Tell us about your project and we will reply within 24 hours.';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/components.php';

render_page_hero("Let's talk about <em>your project.</em>", 'Tell us what you are building. We reply to every enquiry within 24 hours, usually much sooner.', 'Contact Us');
?>

<section class="section">
    <div class="container contact-grid">

        <!-- Info -->
        <div class="reveal">
            <p class="eyebrow">Get in touch</p>
            <h2>We'd love to <em>hear from you</em></h2>
            <p class="lead">Have a question, an idea or a full brief? Send us a message and let's find the best way to bring it to life.</p>

            <div class="info-list">
                <div class="info-item">
                    <div class="card-icon"><?= icon('mail', 22) ?></div>
                    <div><h4>Email us</h4><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></div>
                </div>
                <div class="info-item">
                    <div class="card-icon"><?= icon('phone', 22) ?></div>
                    <div><h4>Call us</h4><a href="tel:<?= e(preg_replace('/\s+/', '', SITE_PHONE)) ?>"><?= e(SITE_PHONE) ?></a></div>
                </div>
                <div class="info-item">
                    <div class="card-icon" style="background:#25D366;color:#fff"><?= whatsapp_icon(22) ?></div>
                    <div><h4>WhatsApp</h4><a href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener">Chat with us instantly</a></div>
                </div>
                <div class="info-item">
                    <div class="card-icon"><?= icon('pin', 22) ?></div>
                    <div><h4>Studio</h4><p><?= e(SITE_ADDRESS) ?></p></div>
                </div>
                <div class="info-item">
                    <div class="card-icon"><?= icon('clock', 22) ?></div>
                    <div><h4>Working hours</h4><p>Mon – Sat, 10:00 AM – 7:00 PM</p></div>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="form-card reveal" style="--d:.1s" id="form">
            <h3>Send us a message</h3>
            <p style="color:var(--muted);margin:0">Fields marked <sup style="color:var(--lime)">*</sup> are required.</p>

            <div style="margin-top:20px">
                <?php if ($notice): ?>
                    <div class="alert alert-<?= e($notice['type']) ?>" role="status"><?= icon('check', 20) ?> <span><?= e($notice['message']) ?></span></div>
                <?php endif; ?>
                <?php if ($failed): ?>
                    <div class="alert alert-error" role="alert"><span><?= e($failed) ?></span></div>
                <?php endif; ?>
            </div>

            <form id="contactForm" action="contact.php#form" method="post" novalidate>
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <div class="hp" aria-hidden="true"><label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

                <div class="form-grid">
                    <div class="field <?= isset($errors['name']) ? 'has-error' : '' ?>">
                        <label for="name">Full name <sup>*</sup></label>
                        <input type="text" id="name" name="name" value="<?= e($old['name']) ?>" placeholder="John Doe" required maxlength="120" autocomplete="name">
                        <?php if (isset($errors['name'])): ?><span class="err"><?= e($errors['name']) ?></span><?php endif; ?>
                    </div>
                    <div class="field <?= isset($errors['email']) ? 'has-error' : '' ?>">
                        <label for="email">Email address <sup>*</sup></label>
                        <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" placeholder="john@company.com" required maxlength="190" autocomplete="email">
                        <?php if (isset($errors['email'])): ?><span class="err"><?= e($errors['email']) ?></span><?php endif; ?>
                    </div>
                    <div class="field <?= isset($errors['phone']) ? 'has-error' : '' ?>">
                        <label for="phone">Phone / WhatsApp</label>
                        <input type="tel" id="phone" name="phone" value="<?= e($old['phone']) ?>" placeholder="+92 300 0000000" maxlength="40" autocomplete="tel">
                        <?php if (isset($errors['phone'])): ?><span class="err"><?= e($errors['phone']) ?></span><?php endif; ?>
                    </div>
                    <div class="field">
                        <label for="service">Service needed</label>
                        <select id="service" name="service">
                            <option value="">Select a service</option>
                            <?php foreach ($services as $s): ?>
                                <option value="<?= e($s) ?>" <?= $old['service'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field full">
                        <label for="budget">Estimated budget</label>
                        <select id="budget" name="budget">
                            <option value="">Select a range</option>
                            <?php foreach ($budgets as $b): ?>
                                <option value="<?= e($b) ?>" <?= $old['budget'] === $b ? 'selected' : '' ?>><?= e($b) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field full <?= isset($errors['message']) ? 'has-error' : '' ?>">
                        <label for="message">Tell us about your project <sup>*</sup></label>
                        <textarea id="message" name="message" placeholder="What are you looking to build? Goals, timeline, anything helpful…" required maxlength="4000" style="resize: none;"><?= e($old['message']) ?></textarea>
                        <?php if (isset($errors['message'])): ?><span class="err"><?= e($errors['message']) ?></span><?php endif; ?>
                    </div>
                    <div class="field full">
                        <button type="submit" class="btn btn-primary btn-lg">Send message <?= icon('arrow', 18) ?></button>
                    </div>
                </div>
                <p class="form-note">We respect your privacy. Your details are only used to reply to your enquiry.</p>
            </form>
        </div>
    </div>

  <div class="container reveal">
    <div class="map-card">
        <div class="map-frame">
            <!-- Apna Google Maps <iframe> ya map library container yahan daal dein -->
           <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.0217895606065!2d67.07171697519986!3d24.863105377928004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33ea3db108f41%3A0x42acc4507358b160!2sAptech%20Learning%2C%20Shahrah%20e%20Faisal%20Center!5e0!3m2!1sen!2s!4v1795653259920!5m2!1sen!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
        </div>
    </div>
</div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head center reveal">
            <p class="eyebrow">Before you write</p>
            <h2>Quick <em>answers</em></h2>
        </div>
        <?php render_faq(); ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
