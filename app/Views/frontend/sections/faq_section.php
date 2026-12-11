<?php
if (!isset($websiteFaqs)) {
    try {
        $websiteFaqs = (new \App\Models\WebsiteFaqModel())->getActiveFaqs();
    } catch (\Throwable $e) {
        $websiteFaqs = [];
    }
}

if (!empty($websiteFaqs)):
    $totalFaqs = count($websiteFaqs);
    $splitIdx  = (int) ceil($totalFaqs / 2);
    $leftFaqs  = array_slice($websiteFaqs, 0, $splitIdx);
    $rightFaqs = array_slice($websiteFaqs, $splitIdx);

    $schemaEntities = [];
    foreach ($websiteFaqs as $faqRow) {
        $qText = trim(strip_tags((string) ($faqRow['question'] ?? '')));
        $aText = trim(strip_tags((string) ($faqRow['answer'] ?? '')));
        if ($qText !== '' && $aText !== '') {
            $schemaEntities[] = [
                '@type' => 'Question',
                'name'  => $qText,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => $aText,
                ],
            ];
        }
    }
?>
<!-- Dynamic Website FAQ Section Start -->
<section id="website-faq-section" class="neo-faq-section" aria-labelledby="neoWebsiteFaqHeading">
    <div class="container">
        <div class="neo-faq-header wow fadeInUp" data-wow-delay=".05s">
            <h2 id="neoWebsiteFaqHeading" class="neo-faq-heading">FAQ</h2>
        </div>

        <div class="neo-faq-columns">
            <?php
            $columns = [$leftFaqs, $rightFaqs];
            $globalCounter = 0;
            foreach ($columns as $colFaqs):
                if (empty($colFaqs)) continue;
            ?>
            <div class="neo-faq-col">
                <?php foreach ($colFaqs as $faq):
                    $isFirst   = ($globalCounter === 0);
                    $faqId     = (int) ($faq['id'] ?? $globalCounter);
                    $btnId     = 'neoFaqBtn_' . $faqId . '_' . $globalCounter;
                    $panelId   = 'neoFaqPanel_' . $faqId . '_' . $globalCounter;
                    $globalCounter++;
                ?>
                <article class="neo-faq-item<?= $isFirst ? ' is-open' : '' ?>">
                    <h3 class="neo-faq-item__heading">
                        <button type="button"
                                id="<?= esc($btnId) ?>"
                                class="neo-faq-trigger"
                                aria-expanded="<?= $isFirst ? 'true' : 'false' ?>"
                                aria-controls="<?= esc($panelId) ?>">
                            <span class="neo-faq-question-text"><?= esc($faq['question'] ?? '') ?></span>
                            <span class="neo-faq-icon" aria-hidden="true">
                                <span class="neo-faq-icon__bar neo-faq-icon__bar--h"></span>
                                <span class="neo-faq-icon__bar neo-faq-icon__bar--v"></span>
                            </span>
                        </button>
                    </h3>
                    <div id="<?= esc($panelId) ?>"
                         class="neo-faq-panel"
                         role="region"
                         aria-labelledby="<?= esc($btnId) ?>">
                        <div class="neo-faq-panel__inner">
                            <p class="neo-faq-answer"><?= nl2br(esc($faq['answer'] ?? '')) ?></p>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if (!empty($schemaEntities)): ?>
<script type="application/ld+json">
<?= json_encode([
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => $schemaEntities,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
</script>
<?php endif; ?>

<script>
(function () {
    var faqRoot = document.getElementById('website-faq-section');
    if (!faqRoot || faqRoot.dataset.bound === '1') return;
    faqRoot.dataset.bound = '1';

    faqRoot.addEventListener('click', function (e) {
        var btn = e.target.closest('.neo-faq-trigger');
        if (!btn) return;
        var item = btn.closest('.neo-faq-item');
        if (!item) return;

        var isOpen = item.classList.contains('is-open');
        item.classList.toggle('is-open', !isOpen);
        btn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
    });
})();
</script>
<!-- Dynamic Website FAQ Section End -->
<?php endif; ?>
