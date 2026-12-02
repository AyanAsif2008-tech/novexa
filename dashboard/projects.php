<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

$u   = require_admin();
$pdo = dash_pdo();
$uploadDir = dirname(__DIR__) . '/' . PROJECT_UPLOAD_REL;
const MAX_UPLOAD = 5 * 1024 * 1024;
$errors = [];

/** Deletes a picture file only if it lives in the uploads folder. */
function remove_uploaded(?string $path, string $uploadDir): void
{
    $path = (string) $path;
    if (strpos($path, PROJECT_UPLOAD_REL . '/') === 0 && strpos($path, '..') === false) {
        $file = $uploadDir . '/' . basename($path);
        if (is_file($file)) { @unlink($file); }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('projects.php');
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $pid = (int) ($_POST['id'] ?? 0);
        $row = $pdo->prepare('SELECT image FROM projects WHERE id = :id'); $row->execute([':id' => $pid]);
        $old = $row->fetchColumn();
        $pdo->prepare('DELETE FROM projects WHERE id = :id')->execute([':id' => $pid]);
        remove_uploaded($old ?: '', $uploadDir);
        flash('success', 'Project deleted.');
        go('projects.php');
    }

    if ($action === 'save') {
        $pid       = (int) ($_POST['id'] ?? 0);
        $title     = trim((string) ($_POST['title'] ?? ''));
        $category  = trim((string) ($_POST['category'] ?? ''));
        $desc      = trim((string) ($_POST['description'] ?? ''));
        $tags      = trim((string) ($_POST['tags'] ?? ''));
        $accent    = preg_match('/^#[0-9a-fA-F]{6}$/', $_POST['accent'] ?? '') ? $_POST['accent'] : '#C6F432';
        $sort      = (int) ($_POST['sort_order'] ?? 0);
        $featured  = !empty($_POST['is_featured']) ? 1 : 0;
        $rawLink   = trim((string) ($_POST['link_url'] ?? ''));
        $link      = normalize_url($rawLink);
        $imageUrl  = trim((string) ($_POST['image_url'] ?? ''));
        $removeImg = !empty($_POST['remove_image']);
        $clientId  = (int) ($_POST['client_id'] ?? 0);
        if ($clientId) {
            $chk = $pdo->prepare('SELECT 1 FROM clients WHERE id = :id'); $chk->execute([':id' => $clientId]);
            if (!$chk->fetch()) { $clientId = 0; }
        }

        if ($title === '' || mb_strlen($title) > 150)      { $errors['title'] = 'Title is required (max 150 characters).'; }
        if ($category === '' || mb_strlen($category) > 60) { $errors['category'] = 'Category is required (max 60 characters).'; }
        if ($desc === '')                                  { $errors['description'] = 'Please add a short description.'; }
        if (mb_strlen($tags) > 255)                        { $errors['tags'] = 'Tags are too long.'; }
        if ($rawLink !== '' && $link === '')               { $errors['link_url'] = 'Please enter a valid website address, e.g. https://example.com'; }

        $current = '';
        if ($pid) {
            $q = $pdo->prepare('SELECT image FROM projects WHERE id = :id'); $q->execute([':id' => $pid]);
            $current = (string) $q->fetchColumn();
        }
        $image = $current;

        $up = $_FILES['image'] ?? null;
        if (!$errors && $up && $up['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($up['error'] !== UPLOAD_ERR_OK || $up['size'] > MAX_UPLOAD) {
                $errors['image'] = 'Upload failed. Use a JPG, PNG or WebP picture up to 5 MB.';
            } else {
                $info = @getimagesize($up['tmp_name']);
                $exts = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
                if (!$info || !isset($exts[$info[2]])) {
                    $errors['image'] = 'That file is not a JPG, PNG or WebP picture.';
                } else {
                    if (!is_dir($uploadDir)) { @mkdir($uploadDir, 0755, true); }
                    $name = 'p_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $exts[$info[2]];
                    if (!move_uploaded_file($up['tmp_name'], $uploadDir . '/' . $name)) {
                        $errors['image'] = 'Could not save the picture. Check that the folder ' . PROJECT_UPLOAD_REL . ' is writable.';
                    } else {
                        remove_uploaded($current, $uploadDir);
                        $image = PROJECT_UPLOAD_REL . '/' . $name;
                    }
                }
            }
        } elseif (!$errors && $imageUrl !== '') {
            $check = project_image(['image' => $imageUrl]);
            if ($check === '') { $errors['image'] = 'Picture address must be a full https:// link or a path starting with assets/.'; }
            elseif ($check !== $current) { remove_uploaded($current, $uploadDir); $image = $check; }
        } elseif (!$errors && $removeImg) {
            remove_uploaded($current, $uploadDir);
            $image = '';
        }

        if (!$errors) {
            $params = [':title' => $title, ':category' => $category, ':description' => $desc, ':tags' => $tags ?: null, ':accent' => $accent,
                       ':link' => $link ?: null, ':image' => $image ?: null, ':featured' => $featured, ':sort' => $sort, ':client' => $clientId ?: null];
            if ($pid) {
                $params[':id'] = $pid;
                $pdo->prepare('UPDATE projects SET title=:title, category=:category, description=:description, tags=:tags, accent=:accent,
                               link_url=:link, image=:image, is_featured=:featured, sort_order=:sort, client_id=:client WHERE id=:id')->execute($params);
                flash('success', 'Project updated.');
            } else {
                $pdo->prepare('INSERT INTO projects (title, category, description, tags, accent, link_url, image, is_featured, sort_order, client_id)
                               VALUES (:title, :category, :description, :tags, :accent, :link, :image, :featured, :sort, :client)')->execute($params);
                flash('success', 'Project added.');
            }
            go('projects.php');
        }
        $editing = ['id' => $pid, 'title' => $title, 'category' => $category, 'description' => $desc, 'tags' => $tags, 'accent' => $accent,
                    'link_url' => $rawLink, 'image' => $image, 'is_featured' => $featured, 'sort_order' => $sort, 'client_id' => $clientId];
    }
}

$projects = $pdo->query('SELECT p.*, c.name AS client_name FROM projects p LEFT JOIN clients c ON c.id = p.client_id ORDER BY p.sort_order ASC, p.id ASC')->fetchAll();
$clientList = $pdo->query('SELECT id, name, company FROM clients ORDER BY name')->fetchAll();
$categories = array_values(array_unique(array_column($projects, 'category')));
if (!isset($editing)) {
    $editing = ['id' => 0, 'title' => '', 'category' => '', 'description' => '', 'tags' => '', 'accent' => '#C6F432', 'link_url' => '', 'image' => '',
                'is_featured' => 0, 'sort_order' => count($projects) + 1, 'client_id' => 0];
    if (isset($_GET['edit'])) {
        foreach ($projects as $p) { if ((int) $p['id'] === (int) $_GET['edit']) { $editing = $p + ['image' => '', 'client_id' => 0]; } }
    }
}
$err = fn(string $k) => isset($errors[$k]) ? '<span class="err-msg">' . e($errors[$k]) . '</span>' : '';
$imgSrc = fn(string $p) => preg_match('~^https?://~', $p) ? $p : '../' . $p;

dash_header($u, 'Projects', 'projects', 'What appears in your Portfolio');
?>
    <div class="grid grid-main">
        <div>
            <p class="muted small" style="margin-top:0">The first three projects that have a picture appear layered in the Portfolio hero (lowest “Order” is in front). Projects linked to a client also show in that client’s area.</p>
            <?php foreach ($projects as $p): $pi = project_image($p); $pl = project_link($p); ?>
                <div class="proj-card">
                    <div class="thumb"><?php if ($pi): ?><img src="<?= e($imgSrc($pi)) ?>" alt=""><?php else: ?>No picture<?php endif; ?></div>
                    <div>
                        <h4><?= e($p['title']) ?></h4>
                        <span class="muted small"><?= e($p['category']) ?> · order <?= (int) $p['sort_order'] ?><?= !empty($p['is_featured']) ? ' · on Home' : '' ?></span><br>
                        <span class="muted small"><?= $pl ? e($pl) : 'No link' ?><?= $p['client_name'] ? ' · client: ' . e($p['client_name']) : '' ?></span>
                    </div>
                    <div class="actions">
                        <a class="btn btn-ghost btn-sm" href="?edit=<?= (int) $p['id'] ?>#form"><?= dicon('edit', 15) ?> Edit</a>
                        <form method="post" data-confirm="Delete this project?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $p['id'] ?>"><button class="btn btn-danger btn-sm" type="submit"><?= dicon('trash', 15) ?></button></form>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (!$projects): ?><div class="card"><div class="empty"><div class="chip-ico"><?= dicon('briefcase', 22) ?></div><h3>No projects yet</h3><p>Add your first project with the form.</p></div></div><?php endif; ?>
        </div>

        <div class="card" id="form">
            <h3><?= $editing['id'] ? 'Edit project' : 'Add a project' ?></h3>
            <form method="post" enctype="multipart/form-data" novalidate data-once>
                <?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int) $editing['id'] ?>">
                <div class="form-grid" style="margin-top:14px">
                    <div class="field full <?= isset($errors['title']) ? 'err' : '' ?>"><label for="title">Project name <sup>*</sup></label><input id="title" name="title" value="<?= e($editing['title']) ?>" maxlength="150" required><?= $err('title') ?></div>
                    <div class="field <?= isset($errors['category']) ? 'err' : '' ?>"><label for="category">Category <sup>*</sup></label><input id="category" name="category" list="cats" value="<?= e($editing['category']) ?>" maxlength="60" placeholder="e.g. Web App" required>
                        <datalist id="cats"><?php foreach ($categories as $c): ?><option value="<?= e($c) ?>"><?php endforeach; ?></datalist><?= $err('category') ?></div>
                    <div class="field"><label for="tags">Tags</label><input id="tags" name="tags" value="<?= e($editing['tags']) ?>" maxlength="255" placeholder="PHP, MySQL, SEO"></div>
                    <div class="field full <?= isset($errors['description']) ? 'err' : '' ?>"><label for="description">Description <sup>*</sup></label><textarea id="description" name="description" required><?= e($editing['description']) ?></textarea><?= $err('description') ?></div>
                    <div class="field full <?= isset($errors['link_url']) ? 'err' : '' ?>"><label for="link_url">Website link (visitors can open it)</label><input id="link_url" name="link_url" value="<?= e($editing['link_url']) ?>" maxlength="255" placeholder="https://yourclient.com"><?= $err('link_url') ?></div>
                    <div class="field full <?= isset($errors['image']) ? 'err' : '' ?>">
                        <label for="image">Project picture (JPG, PNG or WebP, max 5 MB)</label>
                        <?php $ci = project_image(['image' => $editing['image'] ?? '']); if ($ci): ?>
                            <img src="<?= e($imgSrc($ci)) ?>" alt="Current picture" style="max-width:240px;border-radius:12px;border:1px solid var(--border)">
                            <div class="check field"><input type="checkbox" id="rm" name="remove_image" value="1"><label for="rm">Remove current picture</label></div>
                        <?php endif; ?>
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                        <span class="hint">A wide screenshot of the homepage works best (16:10).</span>
                        <input name="image_url" placeholder="…or paste a picture link (https://…)" maxlength="255">
                        <?= $err('image') ?>
                    </div>
                    <div class="field full"><label for="client_id">Client (optional)</label>
                        <select id="client_id" name="client_id"><option value="0">— Not linked to a client —</option>
                            <?php foreach ($clientList as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) ($editing['client_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name'] . ($c['company'] ? ' — ' . $c['company'] : '')) ?></option><?php endforeach; ?>
                        </select><span class="hint">The client will see this project in their own area.</span></div>
                    <div class="field"><label for="accent">Accent colour</label><input type="color" id="accent" name="accent" value="<?= e($editing['accent']) ?>"></div>
                    <div class="field"><label for="sort_order">Order (1 = first)</label><input type="number" id="sort_order" name="sort_order" value="<?= (int) $editing['sort_order'] ?>"></div>
                    <div class="field full check"><input type="checkbox" id="is_featured" name="is_featured" value="1" <?= !empty($editing['is_featured']) ? 'checked' : '' ?>><label for="is_featured">Show on the Home page too</label></div>
                    <div class="field full"><div class="actions"><button class="btn btn-primary" type="submit"><?= $editing['id'] ? 'Save changes' : 'Add project' ?></button><?php if ($editing['id']): ?><a class="btn btn-ghost" href="projects.php">Cancel</a><?php endif; ?></div></div>
                </div>
            </form>
        </div>
    </div>
<?php dash_footer();
