let exploreCardsData = [];

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function updateCsrfField(csrf) {
    if (!csrf || !csrf.token || !csrf.hash) return;
    $('input[name="' + csrf.token + '"]').val(csrf.hash);
}

function syncLinkTypeFields() {
    const type = $('#explore_link_type').val();
    $('#exploreCategoryPickerWrap').toggleClass('hidden', type !== 'category');
    $('#exploreProductPickerWrap').toggleClass('hidden', type !== 'product');

    const destInput = $('#explore_destination_link');
    if (type === 'category') {
        destInput.prop('readonly', true).addClass('bg-gray-100');
        const slug = $('#explore_category_target_id option:selected').data('slug');
        if (slug) destInput.val('collections/' + slug);
    } else if (type === 'product') {
        destInput.prop('readonly', true).addClass('bg-gray-100');
        const slug = $('#explore_product_target_id option:selected').data('slug');
        if (slug) destInput.val('product-details/' + slug);
    } else {
        destInput.prop('readonly', false).removeClass('bg-gray-100');
    }
}

function openExploreProductModal(id = false) {
    toggleModal('exploreProductModal', true);
    const modal = $('#exploreProductModal');
    const form = document.getElementById('exploreProductForm');
    form.reset();

    modal.find('.head').text('Add Explore Category Card');
    $('#explore_edit_id').val('');
    $('#explore_selected_image').val('');
    $('#explore_clear_image').val('0');
    $('#exploreSelectedPreview').addClass('hidden');
    $('#explorePreviewImg').attr('src', '');
    $('#exploreClearImgBtn').addClass('hidden');
    $('#explore_is_active').prop('checked', true);
    $('#explore_link_type').val('custom');
    $('#explore_category_target_id').val('');
    $('#explore_product_target_id').val('');
    $('#explore_sort_order').val(exploreCardsData.length + 1);

    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').empty();
    syncLinkTypeFields();

    if (id) {
        $('#explore_edit_id').val(id);
        modal.find('.head').text('Edit Explore Category Card');
        fetch(App.getSiteurl() + 'admin/explore-products/edit/' + encodeURIComponent(id))
            .then(res => res.json())
            .then(res => {
                if (res.success && res.data) {
                    const d = res.data;
                    $('#explore_title').val(d.title || '');
                    $('#explore_short_description').val(d.short_description || '');
                    $('#explore_image_alt').val(d.image_alt || '');
                    $('#explore_link_type').val(d.link_type || 'custom');
                    $('#explore_destination_link').val(d.destination_link || '');
                    $('#explore_sort_order').val(d.sort_order ?? 0);
                    $('#explore_is_active').prop('checked', parseInt(d.is_active, 10) === 1);

                    if (d.link_type === 'category' && d.target_id) {
                        $('#explore_category_target_id').val(String(d.target_id));
                    } else if (d.link_type === 'product' && d.target_id) {
                        $('#explore_product_target_id').val(String(d.target_id));
                    }
                    syncLinkTypeFields();

                    if (d.image_url) {
                        $('#explore_selected_image').val(d.image || '');
                        $('#explorePreviewImg').attr('src', d.image_url);
                        $('#exploreSelectedPreview').removeClass('hidden');
                        $('#exploreClearImgBtn').removeClass('hidden');
                    }
                } else {
                    toastr.error(res.message || 'Unable to load card details.');
                }
            })
            .catch(() => toastr.error('Network error while loading card details.'));
    }
}

$('#explore_link_type').on('change', syncLinkTypeFields);
$('#explore_category_target_id').on('change', syncLinkTypeFields);
$('#explore_product_target_id').on('change', syncLinkTypeFields);

$(function () {
    const fileInput = $('#exploreImageInput');
    const preview = $('#exploreSelectedPreview');
    const previewImg = $('#explorePreviewImg');
    const imgModal = $('#imageModal');
    const gallery = $('#imageGallery');

    $('#exploreUploadBtn').on('click', function () {
        fileInput.click();
    });

    $('#exploreGalleryBtn').on('click', function () {
        imgModal.removeClass('hidden').addClass('flex');
        gallery.html('<p class="text-gray-500 col-span-full text-center">Loading images...</p>');
        $.getJSON(App.getSiteurl() + 'admin/slider/getUploadedImages', { folder: 'explore_products' }, function (images) {
            if (!images || images.length === 0) {
                gallery.html('<p class="text-gray-500 col-span-full text-center">No uploaded images yet. Click "Upload From Device" or upload below.</p>');
                return;
            }
            gallery.empty();
            images.forEach(function (src) {
                const wrap = $('<div class="cursor-pointer border rounded p-1 hover:ring-2 hover:ring-blue-500 transition">');
                const img = $('<img>').attr('src', src).addClass('w-full h-24 object-cover rounded');
                wrap.append(img);
                wrap.on('click', function () {
                    $('#explore_selected_image').val(src);
                    $('#explore_clear_image').val('0');
                    fileInput.val('');
                    previewImg.attr('src', src);
                    preview.removeClass('hidden');
                    $('#exploreClearImgBtn').removeClass('hidden');
                    imgModal.addClass('hidden').removeClass('flex');
                });
                gallery.append(wrap);
            });
        });
    });

    fileInput.on('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            previewImg.attr('src', e.target.result);
            preview.removeClass('hidden');
            $('#exploreClearImgBtn').removeClass('hidden');
            $('#explore_selected_image').val('');
            $('#explore_clear_image').val('0');
        };
        reader.readAsDataURL(file);
    });

    $('#exploreClearImgBtn').on('click', function () {
        fileInput.val('');
        $('#explore_selected_image').val('');
        $('#explore_clear_image').val('1');
        previewImg.attr('src', '');
        preview.addClass('hidden');
        $(this).addClass('hidden');
    });
});

function loadExploreCards() {
    const search = $('#searchExploreProductsInput').val() || '';
    const status = $('#filterExploreStatus').val() || 'all';

    $.ajax({
        url: App.getSiteurl() + 'admin/explore-products/list',
        method: 'POST',
        data: { search: search, status: status },
        dataType: 'json',
        success: function (response) {
            if (response.csrf) updateCsrfField(response.csrf);
            if (response.success) {
                exploreCardsData = response.data || [];
                const stats = response.stats || { total: 0, active: 0, inactive: 0 };
                $('#exploreStatTotal').text(stats.total);
                $('#exploreStatActive').text(stats.active);
                $('#exploreStatInactive').text(stats.inactive);
                renderExploreCardsTable(exploreCardsData);
            } else {
                toastr.error(response.message || 'Failed to load category cards.');
            }
        },
        error: function () {
            $('#exploreProductsTable').html('<div class="text-center py-6 text-danger">Unable to load category cards.</div>');
        }
    });
}

function getLinkTypeBadge(type) {
    if (type === 'category') return '<span class="badge bg-info text-dark">Category</span>';
    if (type === 'product') return '<span class="badge bg-primary">Product</span>';
    return '<span class="badge bg-secondary">Custom URL</span>';
}

function renderExploreCardsTable(cards) {
    let html = '';
    if (!cards || cards.length === 0) {
        html = `<div class="text-center py-10">
            <h4 class="text-lg font-medium text-gray-700">No Explore Category Cards Found</h4>
            <p class="text-gray-500 mt-1 mb-4">Add your first category card to showcase on the homepage.</p>
            <button type="button" onclick="openExploreProductModal()" class="btn btn-primary btn-sm">Add Category Card</button>
        </div>`;
    } else {
        html = `<table class="min-w-full border border-gray-200 divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-3 py-3 text-left font-medium w-20">Order</th>
                    <th class="px-3 py-3 text-left font-medium w-24">Image</th>
                    <th class="px-4 py-3 text-left font-medium">Title & Description</th>
                    <th class="px-4 py-3 text-left font-medium">Destination Link</th>
                    <th class="px-3 py-3 text-center font-medium">Status</th>
                    <th class="px-4 py-3 text-center font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">`;

        cards.forEach((item) => {
            const isActive = parseInt(item.is_active, 10) === 1;
            const statusChecked = isActive ? 'checked' : '';
            const statusLabel = isActive
                ? '<span class="badge bg-success ms-1">Active</span>'
                : '<span class="badge bg-secondary ms-1">Inactive</span>';

            html += `<tr>
                <td class="px-3 py-3 border border-gray-200">
                    <div class="d-flex align-items-center gap-1">
                        <input type="number" min="0"
                            class="form-control form-control-sm text-center explore-order-input"
                            style="width: 68px;"
                            value="${parseInt(item.sort_order ?? 0, 10)}"
                            data-id="${escapeHtml(item.encrypted_id)}"
                            title="Change order and press Enter or blur to save" />
                    </div>
                </td>
                <td class="px-3 py-3 border border-gray-200">
                    <img src="${escapeHtml(item.image_url)}" alt="${escapeHtml(item.image_alt || item.title)}"
                        class="w-20 h-16 object-cover rounded border border-gray-200 bg-gray-900" />
                </td>
                <td class="px-4 py-3 border border-gray-200">
                    <div class="fw-semibold text-gray-900">${escapeHtml(item.title)}</div>
                    <div class="text-xs text-gray-500 mt-1" style="max-width: 300px;">${escapeHtml(item.short_description || '')}</div>
                    ${item.image_alt ? `<div class="text-xs text-gray-400 mt-1">Alt: ${escapeHtml(item.image_alt)}</div>` : ''}
                </td>
                <td class="px-4 py-3 border border-gray-200">
                    <div class="mb-1">${getLinkTypeBadge(item.link_type)}</div>
                    <a href="${escapeHtml(item.resolved_url)}" target="_blank" rel="noopener"
                        class="text-xs text-blue-600 hover:underline d-inline-block text-truncate" style="max-width: 240px;"
                        title="${escapeHtml(item.resolved_url)}">${escapeHtml(item.destination_link || item.resolved_url)}</a>
                </td>
                <td class="px-3 py-3 border border-gray-200 text-center whitespace-nowrap">
                    <div class="form-check form-switch d-inline-flex align-items-center justify-content-center mb-0">
                        <input class="form-check-input cursor-pointer" type="checkbox" ${statusChecked}
                            onchange="toggleExploreCardStatus('${escapeHtml(item.encrypted_id)}')">
                        ${statusLabel}
                    </div>
                </td>
                <td class="px-3 py-3 border border-gray-200 text-center whitespace-nowrap">
                    <button type="button" class="btn btn-sm btn-primary me-1" onclick="openExploreProductModal('${escapeHtml(item.encrypted_id)}')">
                        <i class="bi bi-pencil-square"></i> Edit
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteExploreCard('${escapeHtml(item.encrypted_id)}', '${escapeHtml(item.title)}')">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </td>
            </tr>`;
        });

        html += `</tbody></table>`;
    }

    $('#exploreProductsTable').html(html);
}

$(document).on('change', '.explore-order-input', function () {
    const id = $(this).data('id');
    const sortOrder = Math.max(0, parseInt($(this).val() || '0', 10));
    $(this).val(sortOrder);

    $.post(App.getSiteurl() + 'admin/explore-products/reorder', {
        id: id,
        sort_order: sortOrder
    }, function (res) {
        if (res.csrf) updateCsrfField(res.csrf);
        if (res.success) {
            toastr.success(res.message);
            loadExploreCards();
        } else {
            toastr.error(res.message || 'Could not update display order.');
        }
    }, 'json').fail(() => toastr.error('Network error updating order.'));
});

$('#exploreProductForm').on('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').empty();
    $('#exploreSubmitBtn').prop('disabled', true).text('Saving...');

    $.ajax({
        url: App.getSiteurl() + 'admin/explore-products/save',
        method: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function (response) {
            if (response.csrf) updateCsrfField(response.csrf);
            if (response.success) {
                toastr.success(response.message);
                toggleModal('exploreProductModal', false);
                loadExploreCards();
            } else if (response.errors) {
                $.each(response.errors, function (field, message) {
                    const input = $('#explore_' + field);
                    if (input.length) input.addClass('is-invalid');
                    $('#' + field + '_error').text(message).show();
                });
            } else {
                toastr.error(response.message || 'Unable to save category card.');
            }
        },
        error: function () {
            toastr.error('An error occurred while saving.');
        },
        complete: function () {
            $('#exploreSubmitBtn').prop('disabled', false).text('Save Category Card');
        }
    });
});

function toggleExploreCardStatus(id) {
    $.post(App.getSiteurl() + 'admin/explore-products/toggle/' + encodeURIComponent(id), function (res) {
        if (res.csrf) updateCsrfField(res.csrf);
        if (res.success) {
            toastr.success(res.message);
            loadExploreCards();
        } else {
            toastr.error(res.message || 'Failed to update status.');
        }
    }, 'json').fail(() => toastr.error('Network error updating status.'));
}

function deleteExploreCard(id, title) {
    const doDelete = () => {
        $.ajax({
            url: App.getSiteurl() + 'admin/explore-products/delete/' + encodeURIComponent(id),
            type: 'DELETE',
            dataType: 'json',
            success: function (res) {
                if (res.csrf) updateCsrfField(res.csrf);
                if (res.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ title: 'Deleted!', text: res.message, icon: 'success' });
                    } else {
                        toastr.success(res.message);
                    }
                    loadExploreCards();
                } else {
                    toastr.error(res.message || 'Unable to delete category card.');
                }
            },
            error: function () {
                toastr.error('Network error deleting card.');
            }
        });
    };

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Delete "' + title + '"?',
            text: 'This category card will be removed from Explore Our Products.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it'
        }).then((result) => {
            if (result.isConfirmed) doDelete();
        });
    } else if (confirm('Are you sure you want to delete "' + title + '"?')) {
        doDelete();
    }
}

$('#searchExploreProductsInput').on('input', function () {
    loadExploreCards();
});

$('#filterExploreStatus').on('change', function () {
    loadExploreCards();
});

$(document).ready(function () {
    loadExploreCards();
});
