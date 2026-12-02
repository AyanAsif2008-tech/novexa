<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

$u   = require_admin();
$pdo = dash_pdo();
$id  = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$st = $pdo->prepare('SELECT * FROM contact_messages WHERE id = :id');
$st->execute([':id' => $id]);
$lead = $st->fetch();
if (!$lead) { flash('error', 'That lead no longer exists.'); go('leads.php'); }

/* ------------------------------------------------------------- actions */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('lead.php?id=' . $id);
    $action = $_POST['action'] ?? '';

    if ($action === 'status') {
        $new = $_POST['status'] ?? '';
        if (isset(LEAD_STATUSES[$new])) {
            $pdo->prepare('UPDATE contact_messages SET status = :s WHERE id = :id')->execute([':s' => $new, ':id' => $id]);
            flash('success', 'Status updated to “' . LEAD_STATUSES[$new] . '”.');
        }
    } elseif ($action === 'note') {
        $note = trim((string) ($_POST['note'] ?? ''));
        if ($note === '' || mb_strlen($note) > 2000) {
            flash('error', 'Please write a note (max 2000 characters).');
        } else {
            $pdo->prepare('INSERT INTO lead_notes (lead_id, user_id, note) VALUES (:l, :u, :n)')->execute([':l' => $id, ':u' => $u['id'], ':n' => $note]);
            flash('success', 'Note added.');
        }
    } elseif ($action === 'convert') {
        $cid = (int) $lead['client_id'];
        if (!$cid) {
            $ex = $pdo->prepare('SELECT id FROM clients WHERE email = :e ORDER BY id LIMIT 1');
            $ex->execute([':e' => strtolower($lead['email'])]);
            $cid = (int) $ex->fetchColumn();
            if (!$cid) {
                $pdo->prepare("INSERT INTO clients (name, email, phone, status, source, notes) VALUES (:n, :e, :p, 'active', 'Lead', :notes)")
                    ->execute([':n' => $lead['name'], ':e' => strtolower($lead['email']), ':p' => $lead['phone'], ':notes' => 'Converted from a lead on ' . date('M j, Y') . '.']);
                $cid = (int) $pdo->lastInsertId();
            }
            $pdo->prepare("UPDATE contact_messages SET client_id = :c, status = 'won' WHERE id = :id")->execute([':c' => $cid, ':id' => $id]);
            flash('success', 'Lead converted to a client and marked as won.');
        }
        go('client.php?id=' . $cid);
    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM lead_notes WHERE lead_id = :id')->execute([':id' => $id]);
        $pdo->prepare('DELETE FROM contact_messages WHERE id = :id')->execute([':id' => $id]);
        flash('success', 'Lead deleted.');
        go('leads.php');
    }
    go('lead.php?id=' . $id);
}

if (!$lead['is_read']) { $pdo->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = :id')->execute([':id' => $id]); }

$notes = $pdo->prepare('SELECT n.*, u.name AS author FROM lead_notes n LEFT JOIN users u ON u.id = n.user_id WHERE n.lead_id = :id ORDER BY n.created_at DESC, n.id DESC');
$notes->execute([':id' => $id]);
$notes = $notes->fetchAll();

$wa = preg_replace('/\D+/', '', (string) $lead['phone']);
$mailSubject = rawurlencode('Re: your enquiry to Novexa' . ($lead['service'] ? ' — ' . $lead['service'] : ''));
$mailBody    = rawurlencode("Hi {$lead['name']},\n\nThank you for contacting Novexa.\n\n");

dash_header($u, 'Lead', 'leads', $lead['name']);
?>
    <a class="back" href="leads.php"><?= dicon('arrow', 16) ?> Back to leads</a>

    <div class="grid grid-main">
        <div>
            <div class="card">
                <div class="card-head">
                    <div><h2 style="margin:0"><?= e($lead['name']) ?></h2><span class="muted small">Received <?= e(fmt_date($lead['created_at'], true)) ?></span></div>
                    <?= badge($lead['status']) ?>
                </div>
                <div class="message-box"><?= e($lead['message']) ?></div>
                <div class="actions" style="margin-top:20px">
                    <a class="btn btn-primary btn-sm" href="mailto:<?= e($lead['email']) ?>?subject=<?= $mailSubject ?>&body=<?= $mailBody ?>"><?= dicon('mail', 16) ?> Reply by email</a>
                    <?php if (strlen($wa) >= 7): ?>
                        <a class="btn btn-wa btn-sm" href="https://wa.me/<?= e($wa) ?>?text=<?= rawurlencode("Hi {$lead['name']}, this is Novexa. Thanks for reaching out!") ?>" target="_blank" rel="noopener noreferrer"><?= whatsapp_icon(16) ?> WhatsApp</a>
                    <?php endif; ?>
                    <?php if ($lead['phone']): ?><a class="btn btn-ghost btn-sm" href="tel:<?= e(preg_replace('/[^\d+]/', '', $lead['phone'])) ?>"><?= dicon('phone', 16) ?> Call</a><?php endif; ?>
                </div>
            </div>

            <div class="card" style="margin-top:22px">
                <h3>Private notes</h3>
                <form method="post" data-once>
                    <?= csrf_field() ?><input type="hidden" name="action" value="note"><input type="hidden" name="id" value="<?= $id ?>">
                    <div class="field"><textarea name="note" style="min-height:90px" placeholder="Add a note only you can see — call summary, quote sent, next step…" maxlength="2000" required></textarea></div>
                    <div class="actions" style="margin-top:12px"><button class="btn btn-dark btn-sm" type="submit"><?= dicon('plus', 16) ?> Add note</button></div>
                </form>
                <?php if ($notes): ?>
                    <div class="timeline">
                        <?php foreach ($notes as $n): ?>
                            <div class="note"><?= e($n['note']) ?><small><?= e($n['author'] ?: 'Admin') ?> · <?= e(fmt_date($n['created_at'], true)) ?></small></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <div class="card">
                <h3>Status</h3>
                <form method="post" data-once>
                    <?= csrf_field() ?><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= $id ?>">
                    <div class="field"><select name="status" aria-label="Lead status">
                        <?php foreach (LEAD_STATUSES as $k => $label): ?><option value="<?= e($k) ?>" <?= $lead['status'] === $k ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
                    </select></div>
                    <button class="btn btn-primary btn-block" style="margin-top:12px" type="submit">Update status</button>
                </form>
            </div>

            <div class="card" style="margin-top:22px">
                <h3>Contact details</h3>
                <div class="kv">
                    <div><span>Email</span><span><a href="mailto:<?= e($lead['email']) ?>"><?= e($lead['email']) ?></a></span></div>
                    <div><span>Phone</span><span><?= e($lead['phone'] ?: '—') ?></span></div>
                    <div><span>Service</span><span><?= e($lead['service'] ?: '—') ?></span></div>
                    <div><span>Budget</span><span><?= e($lead['budget'] ?: '—') ?></span></div>
                    <div><span>Source</span><span><?= $lead['source'] === 'portal' ? 'Client area' : 'Website form' ?></span></div>
                </div>
            </div>

            <div class="card" style="margin-top:22px">
                <h3>Client</h3>
                <?php if ($lead['client_id']): ?>
                    <p class="muted">This lead is linked to a client.</p>
                    <a class="btn btn-dark btn-block" href="client.php?id=<?= (int) $lead['client_id'] ?>">Open client <?= dicon('arrow', 16) ?></a>
                <?php else: ?>
                    <p class="muted">Won the deal? Turn this lead into a client record.</p>
                    <form method="post" data-confirm="Convert this lead into a client?">
                        <?= csrf_field() ?><input type="hidden" name="action" value="convert"><input type="hidden" name="id" value="<?= $id ?>">
                        <button class="btn btn-dark btn-block" type="submit"><?= dicon('users', 16) ?> Convert to client</button>
                    </form>
                <?php endif; ?>
            </div>

            <form method="post" data-confirm="Delete this lead and its notes permanently?" style="margin-top:22px">
                <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $id ?>">
                <button class="btn btn-danger btn-block btn-sm" type="submit"><?= dicon('trash', 16) ?> Delete lead</button>
            </form>
        </div>
    </div>
<?php dash_footer();
