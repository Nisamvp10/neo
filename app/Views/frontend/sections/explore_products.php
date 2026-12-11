<?php if (!empty($exploreProducts)): ?>
<!-- Explore Our Products Section Start -->
<section id="explore-our-products" class="neo-explore-section text-center">
    <div class="container">
        <div class="neo-explore-header wow fadeInUp" data-wow-delay=".1s">
            <div class="neo-explore-header__left w-100">
                <div class="neo-explore-eyebrow">
                    <span class="neo-explore-eyebrow__dot"></span>
                    <span>Curated Collections</span>
                </div>
                <h2 class="neo-explore-title text-xl mb-0">Explore Our Products</h2>
            </div>
            <!-- <p class="neo-explore-subtitle mb-0">
                Handcrafted LED neon collections crafted for bedrooms, gaming setups, events, and standout brands.
            </p> -->
        </div>

        <div class="neo-explore-grid">
            <?php foreach ($exploreProducts as $index => $card):
                $cardTitle = trim((string) ($card['title'] ?? ''));
                $cardDesc  = trim((string) ($card['short_description'] ?? ''));
                $cardImg   = !empty($card['image']) ? validImg($card['image']) : base_url('uploads/default.png');
                $cardAlt   = trim((string) ($card['image_alt'] ?? ''));
                if ($cardAlt === '') {
                    $cardAlt = $cardTitle !== '' ? $cardTitle : 'Neon Stories Product Category';
                }
                $cardUrl   = !empty($card['resolved_url']) ? $card['resolved_url'] : base_url('products');
                $isExternal = (stripos($cardUrl, 'http') === 0 && stripos($cardUrl, base_url()) !== 0);
                $delay = number_format(0.05 * min($index, 6), 2);
            ?>
            <div class="neo-explore-card  wow fadeInUp">
            
               
                <div class="neo-explore-card__media"  data-wow-delay="<?= $delay ?>s"
               <?= $isExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                <a href="<?= esc($cardUrl) ?>" class="w-100 p-0 m-0 d-block">
                    <img src="<?= esc($cardImg) ?>"
                         alt="<?= esc($cardAlt) ?>"
                         class="neo-explore-card__img"
                         loading="lazy"
                         onerror="this.onerror=null;this.src='<?= base_url('uploads/default.png') ?>';" />
                    <span class="neo-explore-card__arrow" aria-hidden="true">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </span>
                </a>
                </div>
                <div class="neo-explore-card__body">
                    <h3 class="neo-explore-card__title"><?= esc($cardTitle) ?></h3>
                    <?php if ($cardDesc !== ''): ?>
                        <p class="neo-explore-card__desc"><?= esc($cardDesc) ?></p>
                    <?php endif; ?>
                     <div class="premium-card-action">
                                                        <a class="btn-card-details" href="<?= esc($cardUrl) ?>">
                                                            <span>View Details</span>
                                                            <i class="fa-regular fa-eye"></i>
                                                        </a>
                                                    </div>
                </div>
           
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!-- Explore Our Products Section End -->
<?php endif; ?>
