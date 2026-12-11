<?= $this->extend('template/layout/main') ?>
<?= $this->section('content') ?>
    <div class="flex items-center justify-between mb-4">
        <div class="col-lg-12">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-0">
                <div>
                    <h1 class="h3 mb-1"><?= esc($page ?? 'Order WhatsApp CTA Section') ?></h1>
                    <p class="text-muted small mb-0">Manage the "Talk to us to place your order" 3-step showcase, WhatsApp CTA link, and side image displayed on the frontend.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= base_url() ?>#order-whatsapp-cta" target="_blank" rel="noopener" class="btn btn-outline-secondary">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Preview on Site
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm overflow-hidden p-5">
        <form id="orderCtaForm" enctype="multipart/form-data" class="space-y-6">
            <?= csrf_field() ?>
            <input type="hidden" name="selected_image" id="cta_selected_image" value="<?= esc($section['image'] ?? '') ?>" />
            <input type="hidden" name="clear_image" id="cta_clear_image" value="0" />

            <div class="row g-4">
                <!-- Left Column: Heading, Steps & WhatsApp CTA -->
                <div class="col-lg-7">
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Section Heading *</label>
                        <input type="text" name="heading" id="cta_heading" maxlength="200"
                            value="<?= esc($section['heading'] ?? 'Talk to us to place your order') ?>"
                            class="form-control" placeholder="Talk to us to place your order">
                        <div class="invalid-feedback" id="heading_error"></div>
                    </div>

                    <div class="row g-3 mb-3">
                        <?php for ($s = 1; $s <= 3; $s++):
                            $numKey   = "step{$s}_number";
                            $titleKey = "step{$s}_title";
                            $descKey  = "step{$s}_description";
                            $colorKey = "step{$s}_color";
                            $defaultColors = [1 => '#1CE8E8', 2 => '#A855F7', 3 => '#C8F028'];
                        ?>
                        <div class="col-12">
                            <div class="border border-gray-200 rounded-lg p-3 bg-light">
                                <div class="fw-semibold text-sm text-gray-800 mb-2">Step <?= $s ?></div>
                                <div class="row g-2">
                                    <div class="col-md-2">
                                        <label class="text-xs text-muted">Number *</label>
                                        <input type="text" name="<?= $numKey ?>" id="cta_<?= $numKey ?>" maxlength="10"
                                            value="<?= esc($section[$numKey] ?? '0' . $s) ?>" class="form-control form-control-sm">
                                        <div class="invalid-feedback" id="<?= $numKey ?>_error"></div>
                                    </div>
                                    <div class="col-md-8">
                                        <label class="text-xs text-muted">Title *</label>
                                        <input type="text" name="<?= $titleKey ?>" id="cta_<?= $titleKey ?>" maxlength="150"
                                            value="<?= esc($section[$titleKey] ?? '') ?>" class="form-control form-control-sm">
                                        <div class="invalid-feedback" id="<?= $titleKey ?>_error"></div>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="text-xs text-muted">Accent</label>
                                        <input type="color" name="<?= $colorKey ?>" id="cta_<?= $colorKey ?>"
                                            value="<?= esc($section[$colorKey] ?? $defaultColors[$s]) ?>" class="form-control form-control-sm form-control-color w-100">
                                    </div>
                                    <div class="col-12">
                                        <label class="text-xs text-muted">Description</label>
                                        <input type="text" name="<?= $descKey ?>" id="cta_<?= $descKey ?>" maxlength="300"
                                            value="<?= esc($section[$descKey] ?? '') ?>" class="form-control form-control-sm">
                                        <div class="invalid-feedback" id="<?= $descKey ?>_error"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endfor; ?>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">CTA Button Text *</label>
                            <input type="text" name="button_text" id="cta_button_text" maxlength="80"
                                value="<?= esc($section['button_text'] ?? 'WhatsApp Us') ?>" class="form-control">
                            <div class="invalid-feedback" id="button_text_error"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp Number (with country code)</label>
                            <input type="text" name="whatsapp_number" id="cta_whatsapp_number" maxlength="30"
                                value="<?= esc($section['whatsapp_number'] ?? '') ?>" class="form-control"
                                placeholder="Leave blank to use site Settings phone">
                            <div class="invalid-feedback" id="whatsapp_number_error"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Prefilled WhatsApp Message</label>
                            <input type="text" name="whatsapp_message" id="cta_whatsapp_message" maxlength="300"
                                value="<?= esc($section['whatsapp_message'] ?? '') ?>" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Custom URL Override (Optional)</label>
                            <input type="text" name="custom_url" id="cta_custom_url" maxlength="500"
                                value="<?= esc($section['custom_url'] ?? '') ?>" class="form-control"
                                placeholder="Overrides wa.me link if provided">
                            <div class="invalid-feedback" id="custom_url_error"></div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Section Image & Visibility -->
                <div class="col-lg-5">
                    <div class="border border-gray-200 rounded-lg p-4 bg-light h-100 d-flex flex-column justify-content-between">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Right-Side Showcase Image</label>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <button type="button" id="ctaUploadBtn" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-upload me-1"></i> Upload Image
                                </button>
                                <button type="button" id="ctaGalleryBtn" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-images me-1"></i> Choose Uploaded
                                </button>
                                <button type="button" id="ctaClearImgBtn" class="btn btn-outline-danger btn-sm <?= empty($section['image']) ? 'hidden' : '' ?>">
                                    Remove
                                </button>
                            </div>
                            <input type="file" name="image" id="ctaImageInput" class="hidden" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
                            <div class="invalid-feedback" id="image_error"></div>

                            <div id="ctaPreviewWrap" class="mb-3 <?= empty($section['image_url']) ? 'hidden' : '' ?>">
                                <img id="ctaPreviewImg" src="<?= esc($section['image_url'] ?? '') ?>" alt="Preview"
                                    class="w-100 rounded-lg border object-cover" style="max-height: 260px; background: #05080d;">
                            </div>

                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Image Alt Text</label>
                                <input type="text" name="image_alt" id="cta_image_alt" maxlength="200"
                                    value="<?= esc($section['image_alt'] ?? '') ?>" class="form-control">
                            </div>

                            <div class="form-check form-switch mt-3">
                                <input class="form-check-input" type="checkbox" name="is_active" id="cta_is_active" value="1"
                                    <?= ((int) ($section['is_active'] ?? 1) === 1) ? 'checked' : '' ?>>
                                <label class="form-check-label fw-medium" for="cta_is_active">Show Section on Website</label>
                            </div>
                        </div>

                        <div class="pt-4 border-top mt-4 text-end">
                            <button type="submit" id="ctaSaveBtn" class="btn btn-primary px-4">
                                <i class="bi bi-save me-1"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <?= view('modal/uploadGalleryModal') ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('public/assets/js/order_cta_admin.js') ?>"></script>
<?= $this->endSection() ?>
