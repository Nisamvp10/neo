(function () {
    function escAttr(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function computeOfferDisplay(regularPrice, offerEnabled, offerType, offerValueRaw) {
        const reg = Math.max(0, parseFloat(regularPrice) || 0);
        if (!offerEnabled) {
            return {
                offerPrice: reg,
                discountPct: 0,
                finalPrice: reg,
                warn: ''
            };
        }

        const val = parseFloat(offerValueRaw);
        if (offerValueRaw === '' || offerValueRaw === null || Number.isNaN(val)) {
            return {
                offerPrice: reg,
                discountPct: 0,
                finalPrice: reg,
                warn: ''
            };
        }

        if (val < 0) {
            return { offerPrice: reg, discountPct: 0, finalPrice: reg, warn: 'Offer value cannot be negative.' };
        }

        if (offerType === 'fixed') {
            if (val > reg) {
                return { offerPrice: reg, discountPct: 0, finalPrice: reg, warn: 'Offer price cannot exceed Regular Price.' };
            }
            const pct = reg > 0 ? ((reg - val) / reg) * 100 : 0;
            return {
                offerPrice: Number(val.toFixed(2)),
                discountPct: Number(pct.toFixed(2)),
                finalPrice: Number(val.toFixed(2)),
                warn: ''
            };
        } else {
            if (val > 100) {
                return { offerPrice: reg, discountPct: 0, finalPrice: reg, warn: 'Discount percentage cannot exceed 100%.' };
            }
            const offPrice = Math.max(0, reg - (reg * val) / 100);
            return {
                offerPrice: Number(offPrice.toFixed(2)),
                discountPct: Number(val.toFixed(2)),
                finalPrice: Number(offPrice.toFixed(2)),
                warn: ''
            };
        }
    }

    function formatInr(amount) {
        return '₹' + (Number(amount) || 0).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function refreshProductOfferUI() {
        const enabled = $('#offer_enabled').is(':checked');
        $('#productOfferFields').toggleClass('hidden', !enabled);

        const type = $('#offer_type').val() || 'fixed';
        $('#offerValueLabel').text(type === 'percentage' ? 'Discount Percentage (%)' : 'Fixed Offer Price (₹)');
        $('#offer_value').attr('placeholder', type === 'percentage' ? 'e.g., 20' : 'e.g., 1150');

        const res = computeOfferDisplay($('#price').val(), enabled, type, $('#offer_value').val());
        $('#calcOfferPrice').text(formatInr(res.offerPrice));
        $('#calcDiscountPct').text(res.discountPct.toFixed(2).replace(/\.00$/, '') + '% OFF');
        $('#calcFinalPrice').text(formatInr(res.finalPrice));

        const warnEl = $('#productOfferWarn');
        if (res.warn) {
            warnEl.text(res.warn).removeClass('hidden');
        } else {
            warnEl.text('').addClass('hidden');
        }
    }

    function refreshVariantOfferRow($card) {
        const enabled = $card.find('.v-offer-enabled-chk').is(':checked');
        $card.find('.v-offer-enabled-val').val(enabled ? '1' : '0');
        $card.find('.v-offer-box').toggleClass('hidden', !enabled);

        const type = $card.find('.v-offer-type').val() || 'fixed';
        $card.find('.v-offer-val-label').text(type === 'percentage' ? 'Discount (%)' : 'Fixed Offer Price (₹)');

        const res = computeOfferDisplay(
            $card.find('.v-regular-price').val(),
            enabled,
            type,
            $card.find('.v-offer-value').val()
        );

        $card.find('.v-calc-offer').text(formatInr(res.offerPrice));
        $card.find('.v-calc-pct').text(res.discountPct.toFixed(2).replace(/\.00$/, '') + '%');
        $card.find('.v-calc-final').text(formatInr(res.finalPrice));
        const $warn = $card.find('.v-offer-warn');
        if (res.warn) {
            $warn.text(res.warn).removeClass('hidden');
        } else {
            $warn.text('').addClass('hidden');
        }
    }

    function buildVariantCard(v = {}, index = 0) {
        const offEnabled = parseInt(v.offer_enabled || 0, 10) === 1;
        const offType = v.offer_type || 'fixed';
        const statusActive = (v.status === undefined || parseInt(v.status, 10) === 1);
        const existingImg = v.variant_image || '';
        const siteBase = (typeof App !== 'undefined' && App.getSiteurl) ? App.getSiteurl() : '/';

        const $card = $(`
            <div class="border border-gray-200 rounded-xl p-4 bg-gray-50 variant-dynamic-card space-y-3">
                <input type="hidden" name="variant_row_id[]" value="${escAttr(v.id || '')}">
                <input type="hidden" name="variant_existing_image[]" value="${escAttr(existingImg)}">
                <input type="hidden" name="variant_offer_enabled[]" class="v-offer-enabled-val" value="${offEnabled ? '1' : '0'}">
                <input type="hidden" name="variant_status[]" class="v-status-val" value="${statusActive ? '1' : '0'}">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom pb-2">
                    <span class="fw-semibold text-sm text-gray-800">Variant #${index + 1}</span>
                    <div class="d-flex align-items-center gap-3">
                        <label class="form-check form-switch mb-0 text-xs d-flex align-items-center gap-1 cursor-pointer">
                            <input class="form-check-input v-status-chk" type="checkbox" ${statusActive ? 'checked' : ''}>
                            <span>Active</span>
                        </label>
                        <button type="button" class="btn btn-sm btn-danger v-remove-btn">Remove</button>
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-4">
                    <div>
                        <label class="text-xs text-gray-600 fw-medium">Variant Name *</label>
                        <input type="text" name="variant_name[]" value="${escAttr(v.variant_name || '')}" placeholder="e.g., Basic / Medium" class="w-full border rounded-lg p-2 bg-white text-sm">
                    </div>
                    <div>
                        <label class="text-xs text-gray-600 fw-medium">Regular Price (₹) *</label>
                        <input type="number" step="0.01" min="0" name="variant_regular_price[]" value="${escAttr(v.regular_price ?? '')}" placeholder="e.g., 999" class="w-full border rounded-lg p-2 bg-white text-sm v-regular-price">
                    </div>
                    <div>
                        <label class="text-xs text-gray-600 fw-medium">Display Order</label>
                        <input type="number" min="0" name="variant_sort_order[]" value="${escAttr(v.sort_order ?? (index + 1))}" class="w-full border rounded-lg p-2 bg-white text-sm">
                    </div>
                    <div>
                        <label class="text-xs text-gray-600 fw-medium">Variant Image (Optional)</label>
                        <input type="file" name="variant_image[]" accept="image/*" class="w-full border rounded-lg p-1 bg-white text-xs v-img-input">
                        <div class="v-img-preview mt-1 ${existingImg ? '' : 'hidden'}">
                            <img src="${existingImg ? escAttr(siteBase + existingImg) : ''}" class="h-12 w-12 object-cover rounded border">
                        </div>
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="text-xs text-gray-600 fw-medium">Variant Description</label>
                        <textarea name="variant_description[]" rows="2" placeholder="Short summary of this variant..." class="w-full border rounded-lg p-2 bg-white text-sm">${escAttr(v.variant_description || '')}</textarea>
                    </div>
                    <div>
                        <label class="text-xs text-gray-600 fw-medium">Features &amp; Specifications</label>
                        <textarea name="variant_features[]" rows="2" placeholder="Dimensions, wattage, features..." class="w-full border rounded-lg p-2 bg-white text-sm">${escAttr(v.features_specs || '')}</textarea>
                    </div>
                </div>

                <div class="pt-2 border-top">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input v-offer-enabled-chk" type="checkbox" ${offEnabled ? 'checked' : ''}>
                        <label class="form-check-label text-xs fw-semibold">Enable Variant Offer / Discount</label>
                    </div>
                    <div class="v-offer-box ${offEnabled ? '' : 'hidden'} bg-white border rounded-lg p-3 space-y-2">
                        <div class="grid gap-3 sm:grid-cols-4">
                            <div>
                                <label class="text-xs text-gray-600">Offer Type</label>
                                <select name="variant_offer_type[]" class="w-full border rounded-lg p-2 text-xs v-offer-type">
                                    <option value="fixed" ${offType === 'fixed' ? 'selected' : ''}>Fixed Offer Price (₹)</option>
                                    <option value="percentage" ${offType === 'percentage' ? 'selected' : ''}>Percentage Discount (%)</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-xs text-gray-600 v-offer-val-label">Offer Value</label>
                                <input type="number" step="0.01" min="0" name="variant_offer_value[]" value="${escAttr(v.offer_value ?? '')}" class="w-full border rounded-lg p-2 text-xs v-offer-value" placeholder="e.g., 799">
                            </div>
                            <div>
                                <label class="text-xs text-gray-600">Start Date</label>
                                <input type="date" name="variant_offer_start[]" value="${escAttr(v.offer_start_date || '')}" class="w-full border rounded-lg p-2 text-xs">
                            </div>
                            <div>
                                <label class="text-xs text-gray-600">End Date</label>
                                <input type="date" name="variant_offer_end[]" value="${escAttr(v.offer_end_date || '')}" class="w-full border rounded-lg p-2 text-xs">
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-4 text-xs pt-1">
                            <span>Offer Price: <strong class="v-calc-offer">₹0.00</strong></span>
                            <span>Discount: <strong class="text-success v-calc-pct">0%</strong></span>
                            <span>Final Selling Price: <strong class="text-primary v-calc-final">₹0.00</strong></span>
                        </div>
                        <div class="v-offer-warn text-danger text-xs fw-semibold hidden"></div>
                    </div>
                </div>
            </div>
        `);

        refreshVariantOfferRow($card);
        return $card;
    }

    function buildSpecRow(spec = {}, index = 0) {
        return $(`
            <div class="grid grid-cols-7 gap-2 border rounded-lg p-2 bg-gray-50 spec-dynamic-row items-center">
                <input type="text" name="spec_name[]" value="${escAttr(spec.spec_name || '')}" placeholder="Spec Name (e.g. Material)" class="col-span-3 border rounded-lg p-2 bg-white text-sm">
                <input type="text" name="spec_value[]" value="${escAttr(spec.spec_value || '')}" placeholder="Value (e.g. Acrylic)" class="col-span-2 border rounded-lg p-2 bg-white text-sm">
                <input type="number" min="0" name="spec_sort_order[]" value="${escAttr(spec.sort_order ?? (index + 1))}" placeholder="Order" class="border rounded-lg p-2 bg-white text-sm">
                <button type="button" class="btn btn-sm btn-danger spec-remove-btn">Remove</button>
            </div>
        `);
    }

    function syncInstallationVisibility() {
        const required = $('#installation_required').is(':checked');
        $('#installationFieldsWrap').toggleClass('hidden', !required);
    }

    function renderExistingInstallationImages(images) {
        const $wrap = $('#installationImagesPreview');
        $wrap.empty();
        if (!Array.isArray(images) || images.length === 0) return;

        const siteBase = (typeof App !== 'undefined' && App.getSiteurl) ? App.getSiteurl() : '/';
        images.forEach(function (path) {
            const $item = $(`
                <div class="relative inline-block border rounded p-1 bg-white">
                    <input type="hidden" name="existing_installation_images[]" value="${escAttr(path)}">
                    <img src="${escAttr(siteBase + path)}" class="w-20 h-16 object-cover rounded">
                    <button type="button" class="btn btn-xs btn-danger position-absolute top-0 end-0 px-1 py-0 inst-img-remove" title="Remove">&times;</button>
                </div>
            `);
            $wrap.append($item);
        });
    }

    // Event bindings
    $(document).on('input change', '#price, #offer_enabled, #offer_type, #offer_value', refreshProductOfferUI);
    $(document).on('change', '#installation_required', syncInstallationVisibility);
    $(document).on('click', '.inst-img-remove', function () {
        $(this).closest('.relative').remove();
    });

    $(document).on('change', '#installation_images_input', function () {
        const files = this.files || [];
        Array.from(files).forEach(function (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#installationImagesPreview').append(`
                    <div class="inline-block border rounded p-1 bg-white inst-new-preview">
                        <img src="${e.target.result}" class="w-20 h-16 object-cover rounded">
                    </div>
                `);
            };
            reader.readAsDataURL(file);
        });
    });

    $(document).on('click', '#addDynamicVariantBtn', function () {
        const idx = $('#dynamicVariantContainer .variant-dynamic-card').length;
        $('#dynamicVariantContainer').append(buildVariantCard({}, idx));
    });

    $(document).on('click', '.v-remove-btn', function () {
        $(this).closest('.variant-dynamic-card').remove();
    });

    $(document).on('change', '.v-status-chk', function () {
        $(this).closest('.variant-dynamic-card').find('.v-status-val').val($(this).is(':checked') ? '1' : '0');
    });

    $(document).on('input change', '.variant-dynamic-card .v-regular-price, .variant-dynamic-card .v-offer-enabled-chk, .variant-dynamic-card .v-offer-type, .variant-dynamic-card .v-offer-value', function () {
        refreshVariantOfferRow($(this).closest('.variant-dynamic-card'));
    });

    $(document).on('change', '.v-img-input', function () {
        const input = this;
        const file = input.files && input.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            const $prev = $(input).closest('.variant-dynamic-card').find('.v-img-preview');
            $prev.removeClass('hidden').find('img').attr('src', e.target.result);
        };
        reader.readAsDataURL(file);
    });

    $(document).on('click', '#addSpecBtn', function () {
        const idx = $('#dynamicSpecsContainer .spec-dynamic-row').length;
        $('#dynamicSpecsContainer').append(buildSpecRow({}, idx));
    });

    $(document).on('click', '.spec-remove-btn', function () {
        $(this).closest('.spec-dynamic-row').remove();
    });

    // Global reset / populate API called from productmanagement.js openModal()
    window.resetProductExtensions = function () {
        $('#offer_enabled').prop('checked', false);
        $('#offer_type').val('fixed');
        $('#offer_value').val('');
        $('#offer_start_date').val('');
        $('#offer_end_date').val('');
        $('#compare_at_price').val('0');
        refreshProductOfferUI();

        if (typeof tinymce !== 'undefined' && tinymce.get('features_benefits')) {
            tinymce.get('features_benefits').setContent('');
        } else {
            $('#features_benefits').val('');
        }
        $('#meta_keywords').val('');

        $('#dynamicVariantContainer').empty();
        $('#dynamicSpecsContainer').empty();

        $('#installation_required').prop('checked', false);
        $('#installation_title').val('');
        $('#installation_charges').val('');
        $('#installation_description').val('');
        $('#installation_instructions').val('');
        $('#installation_video_url').val('');
        $('#installation_images_input').val('');
        $('#installationImagesPreview').empty();
        syncInstallationVisibility();
    };

    window.populateProductExtensions = function (result) {
        if (!result) return;

        // Rich Features & Benefits
        const fbHtml = result.features_benefits || '';
        if (typeof tinymce !== 'undefined' && tinymce.get('features_benefits')) {
            tinymce.get('features_benefits').setContent(fbHtml);
        } else {
            $('#features_benefits').val(fbHtml);
        }
        $('#meta_keywords').val(result.seo_keywords || '');

        // Offer Pricing (bridge legacy compare_price gracefully if offer_enabled is null)
        if (result.offer_enabled !== null && result.offer_enabled !== undefined) {
            $('#offer_enabled').prop('checked', parseInt(result.offer_enabled, 10) === 1);
            $('#offer_type').val(result.offer_type || 'fixed');
            $('#offer_value').val(result.offer_value > 0 ? result.offer_value : '');
            $('#offer_start_date').val(result.offer_start_date || '');
            $('#offer_end_date').val(result.offer_end_date || '');
        } else if (parseFloat(result.compare_price || 0) > 0) {
            const legacyType = parseInt(result.price_offer_type || 1, 10);
            const reg = parseFloat(result.price || 0);
            const cmp = parseFloat(result.compare_price || 0);
            $('#offer_enabled').prop('checked', true);
            if (legacyType === 2) {
                $('#offer_type').val('percentage');
                $('#offer_value').val(cmp);
            } else {
                $('#offer_type').val('fixed');
                $('#offer_value').val(Math.max(0, reg - cmp).toFixed(2));
            }
        }
        refreshProductOfferUI();

        // Variants
        const variants = Array.isArray(result.product_variants) ? result.product_variants : [];
        $('#dynamicVariantContainer').empty();
        variants.forEach(function (v, idx) {
            $('#dynamicVariantContainer').append(buildVariantCard(v, idx));
        });

        // Specifications
        const specs = Array.isArray(result.product_specifications) ? result.product_specifications : [];
        $('#dynamicSpecsContainer').empty();
        specs.forEach(function (s, idx) {
            $('#dynamicSpecsContainer').append(buildSpecRow(s, idx));
        });

        // Installation
        const inst = result.product_installation || null;
        if (inst && parseInt(inst.installation_required || 0, 10) === 1) {
            $('#installation_required').prop('checked', true);
            $('#installation_title').val(inst.installation_title || '');
            $('#installation_charges').val(inst.installation_charges || '');
            $('#installation_description').val(inst.installation_description || '');
            $('#installation_instructions').val(inst.installation_instructions || '');
            $('#installation_video_url').val(inst.installation_video_url || '');
            renderExistingInstallationImages(inst.images_list || []);
        } else {
            $('#installation_required').prop('checked', false);
        }
        syncInstallationVisibility();
    };
})();
