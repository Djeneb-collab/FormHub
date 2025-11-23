<?php
// checkout.php — formaHub (validation JS + design pro)
session_start();
require_once 'includes/db.php';
include_once 'includes/header.php';

// Protection : participant uniquement
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'participant') {
    $_SESSION['redirect_after_login'] = '/formahub/checkout.php';
    header('Location: login.php?redirect=' . rawurlencode('/formahub/checkout.php'));
    exit;
}

// Récupérer panier (ids)
$panier_ids = $_SESSION['panier'] ?? [];
if (empty($panier_ids)) {
    $_SESSION["flash"] = "Votre panier est vide.";
    header("Location: cart.php");
    exit;
}

// Récupérer items
$placeholders = implode(',', array_fill(0, count($panier_ids), '?'));
$stmt = $pdo->prepare("SELECT id, titre, tarif FROM formations WHERE id IN ($placeholders)");
$stmt->execute($panier_ids);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calcul total
$total = 0;
foreach ($items as $it) $total += (int)$it['tarif'];

// Valeurs préremplies utilisateur (si tu souhaites)
$user_email = '';
$user_nom = '';
$stmtU = $pdo->prepare("SELECT nom, prenom, email FROM users WHERE id = ?");
$stmtU->execute([$_SESSION['user_id']]);
$u = $stmtU->fetch(PDO::FETCH_ASSOC);
if ($u) {
    $user_nom = trim(($u['prenom'] ?? '') . ' ' . ($u['nom'] ?? ''));
    $user_email = $u['email'] ?? '';
}
?>

<style>
/* Checkout — formaHub premium */
:root {
    --primary: #2A4B7C;
    --accent: #FF6B35;
    --muted: #6b7280;
    --card: #ffffff;
    --radius: 12px;
}

.checkout-wrap {
    max-width: 1100px;
    margin: 40px auto;
    display: grid;
    grid-template-columns: 1fr 420px;
    gap: 30px;
    padding: 0 16px;
}

/* Left: Billing form */
.form-card {
    background: var(--card);
    padding: 22px;
    border-radius: var(--radius);
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
}

.form-row { display: flex; gap: 12px; }
.form-row .col { flex: 1; }

label { display:block; font-weight:600; color:var(--primary); margin-bottom:6px; }
.input, select, textarea {
    width:100%;
    padding:10px 12px;
    border-radius:8px;
    border:1px solid #e5e7eb;
    font-size:14px;
    box-sizing:border-box;
}
.input:focus, select:focus, textarea:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(42,75,124,0.08); }

.small { font-size:13px; color:var(--muted); margin-top:6px; }

.payment-methods { display:flex; gap:10px; flex-wrap:wrap; margin-top:8px; }
.method {
    border:1px solid #e5e7eb;
    padding:10px 12px;
    border-radius:8px;
    cursor:pointer;
    display:flex; align-items:center; gap:10px;
    transition: all 0.15s ease;
}
.method.active { border-color: var(--primary); background: rgba(42,75,124,0.05); }
.method input { display:none; }

/* Right: summary */
.summary {
    position: sticky;
    top: 28px;
}
.summary-card {
    background: var(--card);
    padding: 20px;
    border-radius: var(--radius);
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
}
.item {
    display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px solid #f3f4f6;
}
.item:last-child { border-bottom: none; }
.total { display:flex; justify-content:space-between; align-items:center; padding-top:12px; font-weight:700; font-size:18px; color:var(--primary); }

.btn-primary {
    display:inline-block;
    background: var(--primary);
    color: white;
    padding: 12px 18px;
    border-radius: 10px;
    border: none;
    font-weight:700;
    cursor: pointer;
    width:100%;
    margin-top:12px;
}
.btn-primary[disabled] { opacity:0.55; cursor:not-allowed; transform:none; }

.btn-ghost {
    display:inline-block;
    background: transparent;
    color: var(--primary);
    padding: 10px 14px;
    border-radius: 8px;
    border:1px solid #e5e7eb;
    cursor:pointer;
    text-decoration:none;
}

/* Errors */
.error {
    color: #b91c1c;
    font-size:13px;
    margin-top:6px;
    display:none;
}

/* Responsive */
@media (max-width: 980px) {
    .checkout-wrap { grid-template-columns: 1fr; }
    .summary { position: relative; top: auto; }
}
</style>

<section class="checkout-wrap container">

    <!-- LEFT: Billing & Payment -->
    <div class="form-card">
        <h2 style="color:var(--primary); margin:0 0 6px 0;">💳 Paiement — Informations de facturation</h2>
        <p class="small">Saisissez vos informations de facturation et choisissez une méthode de paiement. Vois options internationales incluses.</p>

        <form id="checkoutForm" method="post" action="process_payment.php" novalidate>
            <input type="hidden" name="total_fcfa" id="total_fcfa" value="<?= intval($total) ?>">
            <input type="hidden" name="currency" id="currency" value="FCFA">

            <div class="form-row" style="margin-top:14px;">
                <div class="col">
                    <label for="billing_firstname">Prénom *</label>
                    <input class="input" id="billing_firstname" name="billing_firstname" type="text" value="<?= htmlspecialchars($u['prenom'] ?? '') ?>">
                    <div class="error" id="err_firstname">Prénom requis</div>
                </div>
                <div class="col">
                    <label for="billing_lastname">Nom *</label>
                    <input class="input" id="billing_lastname" name="billing_lastname" type="text" value="<?= htmlspecialchars($u['nom'] ?? '') ?>">
                    <div class="error" id="err_lastname">Nom requis</div>
                </div>
            </div>

            <div style="margin-top:12px;">
                <label for="billing_email">Email *</label>
                <input class="input" id="billing_email" name="billing_email" type="email" value="<?= htmlspecialchars($user_email) ?>">
                <div class="error" id="err_email">Email invalide</div>
            </div>

            <div style="margin-top:12px;">
                <label for="billing_phone">Téléphone *</label>
                <input class="input" id="billing_phone" name="billing_phone" type="tel" placeholder="Ex: +22970123456">
                <div class="error" id="err_phone">Téléphone invalide (ex: +22970123456)</div>
            </div>

            <div style="margin-top:12px;">
                <label for="billing_address">Adresse de facturation *</label>
                <input class="input" id="billing_address" name="billing_address" type="text" placeholder="Adresse">
                <div class="error" id="err_address">Adresse requise</div>
            </div>

            <div class="form-row" style="margin-top:12px;">
                <div class="col">
                    <label for="billing_city">Ville *</label>
                    <input class="input" id="billing_city" name="billing_city" type="text" placeholder="Ville">
                    <div class="error" id="err_city">Ville requise</div>
                </div>
                <div class="col">
                    <label for="billing_country">Pays *</label>
                    <select id="billing_country" name="billing_country" class="input" required>
                        <option value="">— Choisir un pays —</option>
                        <!-- Liste courte, ajoute si tu veux toutes les countries -->
                        <option value="Benin" selected>Bénin</option>
                        <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                        <option value="Mali">Mali</option>
                        <option value="Tunisie">Tunisie</option>
                        <option value="Sénégal">Sénégal</option>
                        <option value="France">France</option>
                        <option value="Maroc">Maroc</option>
                        <option value="Algerie">Algérie</option>
                        <option value="United States">United States</option>
                        <option value="United Kingdom">United Kingdom</option>
                        <option value="Canada">Canada</option>
                        <!-- tu peux ajouter d'autres pays si nécessaire -->
                    </select>
                    <div class="error" id="err_country">Veuillez choisir un pays</div>
                </div>
            </div>

            <hr style="margin:18px 0;border:none;border-top:1px solid #f3f4f6;">

            <label><strong>Méthode de paiement *</strong></label>
            <div class="payment-methods" id="methods">
                <label class="method" data-value="mobile_money">
                    <input type="radio" name="payment_method" value="mobile_money">
                    <strong>Mobile Money</strong>
                    <span class="small" style="margin-left:auto;">(Moov / Orange / Wave)</span>
                </label>

                <label class="method" data-value="card">
                    <input type="radio" name="payment_method" value="card">
                    <strong>Carte bancaire</strong>
                    <span class="small" style="margin-left:auto;">(Visa/Mastercard)</span>
                </label>

                <label class="method" data-value="paypal">
                    <input type="radio" name="payment_method" value="paypal">
                    <strong>PayPal</strong>
                    <span class="small" style="margin-left:auto;">International</span>
                </label>

                <label class="method" data-value="sandbox">
                    <input type="radio" name="payment_method" value="sandbox">
                    <strong>Sandbox (test)</strong>
                    <span class="small" style="margin-left:auto;">Code: <code>SANDBOX</code></span>
                </label>
            </div>
            <div class="error" id="err_method" style="margin-top:8px;">Sélectionnez une méthode</div>

            <div style="margin-top:12px;">
                <label for="payment_reference">Référence / Code transaction *</label>
                <input class="input" id="payment_reference" name="payment_reference" type="text" placeholder="Ex: code fourni par l'opérateur / id transaction">
                <div class="small">Pour sandbox utilisez <strong>SANDBOX</strong>. Pour cartes/PayPal entrez ici un identifiant (simulation).</div>
                <div class="error" id="err_reference">Référence requise</div>
            </div>

            <button id="submitBtn" class="btn-primary" type="submit" disabled>
                Confirmer le paiement — <?= number_format($total,0,',',' ') ?> FCFA
            </button>
        </form>
    </div>

    <!-- RIGHT: Summary -->
    <aside class="summary">
        <div class="summary-card">
            <h3 style="margin:0 0 8px 0; color:var(--primary)">Récapitulatif de la commande</h3>

            <?php foreach ($items as $it): ?>
                <div class="item">
                    <div>
                        <div style="font-weight:700;"><?= htmlspecialchars($it['titre']) ?></div>
                        <div class="small" style="margin-top:4px;">
                            <?= ((int)$it['tarif'] === 0) ? '<span class="badge-free">Gratuit</span>' : '<span class="badge-paid">Payant</span>' ?>
                        </div>
                    </div>
                    <div>
                        <?= ((int)$it['tarif'] === 0) ? '—' : number_format($it['tarif'],0,',',' ') . ' FCFA' ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="total">
                <div>Total</div>
                <div><?= number_format($total,0,',',' ') ?> FCFA</div>
            </div>

            <a href="cart.php" class="btn-ghost" style="display:block;text-align:center;margin-top:12px;">Voir le panier</a>
            <p class="small" style="margin-top:12px;">Vous pouvez changer la méthode de paiement avant de confirmer. Les paiements ici sont <strong>simulés</strong> pour un projet académique.</p>
        </div>
    </aside>

</section>

<script>
// checkout.js — Validation & UX pro pour checkout option C (formaHub)
(function () {
    'use strict';

    const form = document.getElementById('checkoutForm');
    if (!form) return;

    const submitBtn = document.getElementById('submitBtn');
    const totalEl = document.getElementById('total_fcfa');

    const fields = {
        firstname: document.getElementById('billing_firstname'),
        lastname: document.getElementById('billing_lastname'),
        email: document.getElementById('billing_email'),
        phone: document.getElementById('billing_phone'),
        address: document.getElementById('billing_address'),
        city: document.getElementById('billing_city'),
        country: document.getElementById('billing_country'),
        method: Array.from(document.querySelectorAll('input[name="payment_method"]')),
        methodCards: Array.from(document.querySelectorAll('.method')),
        reference: document.getElementById('payment_reference'),
        total: totalEl
    };

    const errors = {
        firstname: document.getElementById('err_firstname'),
        lastname: document.getElementById('err_lastname'),
        email: document.getElementById('err_email'),
        phone: document.getElementById('err_phone'),
        address: document.getElementById('err_address'),
        city: document.getElementById('err_city'),
        country: document.getElementById('err_country'),
        method: document.getElementById('err_method'),
        reference: document.getElementById('err_reference')
    };

    // Helpers (permissive for acad project)
    const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phoneRe = /^\+?[0-9\-\s]{6,20}$/;

    // Show/hide helper for error elements
    function showErr(el, show) {
        if (!el) return;
        el.style.display = show ? 'block' : 'none';
    }

    function isMethodSelected() {
        return fields.method.some(m => m.checked);
    }

    function validateField(name) {
        switch (name) {
            case 'firstname':
                return toggleError(fields.firstname && fields.firstname.value.trim().length > 0, errors.firstname);
            case 'lastname':
                return toggleError(fields.lastname && fields.lastname.value.trim().length > 0, errors.lastname);
            case 'email':
                return toggleError(fields.email && emailRe.test(fields.email.value.trim()), errors.email);
            case 'phone':
                return toggleError(fields.phone && phoneRe.test(fields.phone.value.trim()), errors.phone);
            case 'address':
                return toggleError(fields.address && fields.address.value.trim().length > 0, errors.address);
            case 'city':
                return toggleError(fields.city && fields.city.value.trim().length > 0, errors.city);
            case 'country':
                return toggleError(fields.country && fields.country.value.trim().length > 0, errors.country);
            case 'method':
                return toggleError(isMethodSelected(), errors.method);
            case 'reference':
                return toggleError(fields.reference && fields.reference.value.trim().length > 0, errors.reference);
            default:
                return true;
        }
    }

    function toggleError(condition, errEl) {
        showErr(errEl, !condition);
        return condition;
    }

    function validateAll() {
        const list = ['firstname','lastname','email','phone','address','city','country','method','reference'];
        let ok = true;
        for (let n of list) if (!validateField(n)) ok = false;
        // total must be > 0
        if (!fields.total || parseInt(fields.total.value || '0', 10) <= 0) ok = false;
        // update button
        if (submitBtn) {
            submitBtn.disabled = !ok;
            if (!ok) {
                submitBtn.classList.remove('sending');
            }
        }
        return ok;
    }

    // Add listeners for realtime validation
    Object.keys(fields).forEach(key => {
        const f = fields[key];
        if (!f) return;
        if (Array.isArray(f)) return; // handled separately
    });

    // Input events
    ['firstname','lastname','email','phone','address','city','reference'].forEach(name => {
        const el = fields[name];
        if (!el) return;
        el.addEventListener('input', () => { validateField(name); validateAll(); });
    });
    if (fields.country) fields.country.addEventListener('change', () => { validateField('country'); validateAll(); });

    // When any radio changes, revalidate
    fields.method.forEach(radio => {
        radio.addEventListener('change', () => {
            // Keep visual card sync
            document.querySelectorAll('.method').forEach(c => {
                const input = c.querySelector('input[type="radio"]');
                if (input && input.checked) c.classList.add('active'); else c.classList.remove('active');
            });
            validateField('method'); validateAll();
        });
    });

    // Make payment cards clickable and keyboard-accessible
    fields.methodCards.forEach(card => {
        // ensure tabindex for keyboard
        if (!card.hasAttribute('tabindex')) card.setAttribute('tabindex', '0');
        card.setAttribute('role', 'button');

        card.addEventListener('click', (e) => {
            const radio = card.querySelector('input[type="radio"]');
            if (radio) {
                radio.checked = true;
                radio.dispatchEvent(new Event('change', { bubbles: true }));
            }
            // visual
            fields.methodCards.forEach(c => c.classList.remove('active'));
            card.classList.add('active');
            validateAll();
        });

        // keyboard support (Enter/Space)
        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                card.click();
            }
        });
    });

    // Prevent double submit: set flag
    let submitting = false;

    // Enhance submit: final validate, show spinner text, allow normal submit
    form.addEventListener('submit', function (e) {
        if (submitting) {
            e.preventDefault();
            return;
        }

        if (!validateAll()) {
            e.preventDefault();
            // scroll to first visible error
            const firstErr = document.querySelector('.error[style*="display: block"]');
            if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        // OK => allow submit but give UI feedback
        submitting = true;
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.dataset.origText = submitBtn.textContent;
            submitBtn.textContent = 'Envoi en cours…';
            submitBtn.classList.add('sending');
        }

        // fallback safety: if form doesn't submit after 8s (JS error/server blocked), re-enable
        setTimeout(() => {
            if (submitting) {
                submitting = false;
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = submitBtn.dataset.origText || 'Confirmer le paiement';
                    submitBtn.classList.remove('sending');
                }
                console.warn('Le formulaire n’a pas été soumis dans les 8s — vérifie la console / network.');
            }
        }, 8000);

        // allow default submit (no AJAX) so server handles redirect
    });

    // initial validation run (also activates button if page fields prefilled)
    validateAll();

    // Debug helper: log when button clicked, in console
    if (submitBtn) {
        submitBtn.addEventListener('click', () => {
            console.info('Bouton confirmer cliqué — validation =', validateAll());
        });
    }

})();

</script>

<?php include_once 'includes/footer.php'; ?>
