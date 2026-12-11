<?php
if (!isset($orderCta)) {
    try {
        $orderCta = (new \App\Models\OrderCtaSectionModel())->getActiveSection();
    } catch (\Throwable $e) {
        $orderCta = null;
    }
}

if (!empty($orderCta)):
    $ctaHeading = trim((string) ($orderCta['heading'] ?? 'Talk to us to place your order'));
    $ctaUrl     = !empty($orderCta['resolved_cta_url'])
        ? $orderCta['resolved_cta_url']
        : \App\Models\OrderCtaSectionModel::resolveActionUrl($orderCta);
    $ctaBtnText = trim((string) ($orderCta['button_text'] ?? 'WhatsApp Us'));
    $ctaImg     = !empty($orderCta['image']) ? validImg($orderCta['image']) : base_url('uploads/default.png');
    $ctaImgAlt  = trim((string) ($orderCta['image_alt'] ?? $ctaHeading));
    $isExternal = (stripos($ctaUrl, 'http') === 0 && stripos($ctaUrl, base_url()) !== 0);

    $steps = [
        [
            'num'   => trim((string) ($orderCta['step1_number'] ?? '01')),
            'title' => trim((string) ($orderCta['step1_title'] ?? 'Tell Us What You Want')),
            'desc'  => trim((string) ($orderCta['step1_description'] ?? '')),
            'color' => trim((string) ($orderCta['step1_color'] ?? '#1CE8E8')),
        ],
        [
            'num'   => trim((string) ($orderCta['step2_number'] ?? '02')),
            'title' => trim((string) ($orderCta['step2_title'] ?? 'We Take Extra Step')),
            'desc'  => trim((string) ($orderCta['step2_description'] ?? '')),
            'color' => trim((string) ($orderCta['step2_color'] ?? '#A855F7')),
        ],
        [
            'num'   => trim((string) ($orderCta['step3_number'] ?? '03')),
            'title' => trim((string) ($orderCta['step3_title'] ?? 'Design Finalize and Shipped!')),
            'desc'  => trim((string) ($orderCta['step3_description'] ?? '')),
            'color' => trim((string) ($orderCta['step3_color'] ?? '#C8F028')),
        ],
    ];
?>
<!-- Order WhatsApp CTA Section Start -->
<section id="order-whatsapp-cta" class="neo-order-cta-section" aria-labelledby="neoOrderCtaHeading">
    <div class="container">
        <div class="neo-order-cta-card wow fadeInUp" data-wow-delay=".1s">
            <div class="neo-order-cta-left">
                <h2 id="neoOrderCtaHeading" class="neo-order-cta-heading"><?= esc($ctaHeading) ?></h2>

                <div class="neo-order-cta-grid">
                    <?php foreach ($steps as $step): ?>
                        <div class="neo-order-cta-step">
                            <span class="neo-order-cta-step__num" aria-hidden="true"><?= esc($step['num']) ?></span>
                            <h3 class="neo-order-cta-step__title" style="color: <?= esc($step['color']) ?>;">
                                <?= esc($step['title']) ?>
                            </h3>
                            <?php if ($step['desc'] !== ''): ?>
                                <p class="neo-order-cta-step__desc"><?= esc($step['desc']) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <div class="neo-order-cta-action">
                        <a href="<?= esc($ctaUrl) ?>"
                           class="neo-order-cta-btn"
                           <?= $isExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                            <span class="neo-order-cta-btn__wa" aria-hidden="true">
                                <i class="fa-brands fa-whatsapp"></i>
                            </span>
                            <span><?= esc($ctaBtnText) ?></span>
                            <i class="fa-solid fa-arrow-right neo-order-cta-btn__arrow" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="neo-order-cta-media">
                <img src="<?= esc($ctaImg) ?>"
                     alt="<?= esc($ctaImgAlt) ?>"
                     loading="lazy"
                     onerror="this.onerror=null;this.src='<?= base_url('uploads/default.png') ?>';" />
            </div>
        </div>
    </div>
</section>
<!-- Order WhatsApp CTA Section End -->
<?php endif; ?>
