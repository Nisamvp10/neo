let exitPopupData = [];
let exitLeadsData = [];

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function openExitPopupModal(id = false) {
    toggleModal('exitPopupModal', true);
    const modal = $('#exitPopupModal');
    const form = document.getElementById('exitPopupForm');
    form.reset();

    modal.find('.head').text('Add Exit Intent Pop-up');
    $('#exit_edit_id').val('');
    $('#exit_selected_image').val('');
    $('#exit_clear_image').val('0');
    $('#exitSelectedPreview').addClass('hidden');
    $('#exitPreviewImg').attr('src', '');
    $('#exitClearImgBtn').addClass('hidden');
    $('#exit_collect_email').prop('checked', true);
    $('#exit_trigger_mouse_leave').prop('checked', true);
    $('#exit_is_active').prop('checked', true);
    $('#exit_cooldown_days').val(1);
    $('#exit_inactivity_seconds').val(0);
    $('#exit_show_on').val('exclude_checkout');

    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').empty();

    if (id) {
        $('#exit_edit_id').val(id);
        modal.find('.head').text('Edit Exit Intent Pop-up');
        fetch(App.getSiteurl() + 'admin/exit-popup/edit/' + encodeURIComponent(id))
            .then(res => res.json())
            .then(res => {
                if (res.success && res.data) {
                    const d = res.data;
                    $('#exit_title').val(d.title || '');
                    $('#exit_highlight_text').val(d.highlight_text || '');
                    $('#exit_badge_text').val(d.badge_text || '');
                    $('#exit_description').val(d.description || '');
                    $('#exit_coupon_code').val(d.coupon_code || '');
                    $('#exit_cta_text').val(d.cta_text || '');
                    $('#exit_cta_url').val(d.cta_url || '');
                    $('#exit_show_on').val(d.show_on || 'all');
                    $('#exit_cooldown_days').val(d.cooldown_days ?? 1);
                    $('#exit_inactivity_seconds').val(d.inactivity_seconds ?? 0);
                    $('#exit_collect_email').prop('checked', parseInt(d.collect_email) === 1);
                    $('#exit_trigger_mouse_leave').prop('checked', parseInt(d.trigger_mouse_leave) === 1);
                    $('#exit_is_active').prop('checked', parseInt(d.is_active) === 1);

                    if (d.image_url) {
                        $('#exit_selected_image').val(d.image || '');
                        $('#exitPreviewImg').attr('src', d.image_url);
                        $('#exitSelectedPreview').removeClass('hidden');
                        $('#exitClearImgBtn').removeClass('hidden');
                    }
                }
            });
    }
}

$('#exit_coupon_picker').on('change', function () {
    const code = $(this).val();
    if (code) {
        $('#exit_coupon_code').val(code);
    }
});

// Dedicated uploader handling for Exit Popup modal (avoids any conflict with bannerImage script)
$(function () {
    const imgModal = $('#imageModal');
    const gallery = $('#imageGallery');
    const fileInput = $('#exitImageInput');
    const preview = $('#exitSelectedPreview');
    const previewImg = $('#exitPreviewImg');

    $('#exitOpenUploader').on('click', function () {
        imgModal.removeClass('hidden').addClass('flex');
        gallery.html('<p class="text-gray-500 col-span-full text-center">Loading images...</p>');
        $.getJSON(App.getSiteurl() + 'admin/slider/getUploadedImages', { folder: 'exit_popup' }, function (images) {
            if (!images || images.length === 0) {
                gallery.html('<p class="text-gray-500 col-span-full text-center">No uploaded images yet. Click "Add New Image" below.</p>');
            } else {
                gallery.html('');
                images.forEach(url => {
                    const imgEl = $(`<img src="${url}" class="border rounded cursor-pointer hover:opacity-80 transition w-full h-24 object-cover" />`);
                    imgEl.on('click', function () {
                        $('#exit_selected_image').val(url);
                        $('#exit_clear_image').val('0');
                        previewImg.attr('src', url);
                        preview.removeClass('hidden');
                        $('#exitClearImgBtn').removeClass('hidden');
                        imgModal.addClass('hidden').removeClass('flex');
                    });
                    gallery.append(imgEl);
                });
            }
        });
    });

    // When modal is open and user clicks "Add New Image" inside uploadGalleryModal
    $(document).on('click', '#addNewImage', function () {
        if (!$('#exitPopupModal').hasClass('hidden')) {
            fileInput.trigger('click');
        }
    });

    fileInput.on('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.attr('src', e.target.result);
                preview.removeClass('hidden');
                $('#exitClearImgBtn').removeClass('hidden');
                $('#exit_selected_image').val('');
                $('#exit_clear_image').val('0');
                imgModal.addClass('hidden').removeClass('flex');
            };
            reader.readAsDataURL(file);
        }
    });

    $('#exitClearImgBtn').on('click', function () {
        fileInput.val('');
        $('#exit_selected_image').val('');
        $('#exit_clear_image').val('1');
        previewImg.attr('src', '');
        preview.addClass('hidden');
        $(this).addClass('hidden');
    });
});

function loadExitPopups(search = '') {
    $.ajax({
        url: App.getSiteurl() + 'admin/exit-popup/list',
        method: 'POST',
        data: { search: search },
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                exitPopupData = response.data || [];
                if (response.stats) {
                    $('#statActiveCount').text(response.stats.active_count);
                    $('#statImpressions').text(response.stats.total_impressions);
                    $('#statTotalLeads').text(response.stats.total_leads);
                    $('#statConvRate').text(response.stats.overall_rate + '%');
                }
                renderExitPopupTable(exitPopupData);
            }
        }
    });
}

function renderExitPopupTable(items) {
    let html = '';
    if (!items || items.length === 0) {
        html = `<div class="text-center py-8">
                    <h4 class="text-lg font-medium text-gray-700">No Exit Intent Pop-ups Found</h4>
                    <p class="text-gray-500 mt-1">Click "Add Exit Pop-up" to create your first exit-intent offer.</p>
                </div>`;
    } else {
        html = `<table class="min-w-full border border-gray-200 divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left font-medium">#</th>
                    <th class="px-4 py-3 text-left font-medium">Offer &amp; Title</th>
                    <th class="px-4 py-3 text-left font-medium">Coupon</th>
                    <th class="px-4 py-3 text-left font-medium">Rules</th>
                    <th class="px-4 py-3 text-center font-medium">Stats</th>
                    <th class="px-4 py-3 text-center font-medium">Status</th>
                    <th class="px-4 py-3 text-center font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">`;

        items.forEach((item, idx) => {
            const isActive = parseInt(item.is_active) === 1;
            const statusBadge = isActive
                ? `<button type="button" onclick="toggleExitPopupStatus('${item.encrypted_id}')" class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 hover:bg-green-200">Active</button>`
                : `<button type="button" onclick="toggleExitPopupStatus('${item.encrypted_id}')" class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 hover:bg-gray-200">Paused</button>`;

            const thumb = item.image_url
                ? `<img src="${escapeHtml(item.image_url)}" class="w-12 h-12 rounded object-cover border me-3 flex-shrink-0" alt="popup">`
                : '';

            html += `<tr>
                <td class="px-3 py-3 border border-gray-200">${idx + 1}</td>
                <td class="px-3 py-3 border border-gray-200">
                    <div class="d-flex align-items-center">
                        ${thumb}
                        <div>
                            ${item.badge_text ? `<span class="badge bg-info text-dark mb-1">${escapeHtml(item.badge_text)}</span><br>` : ''}
                            <div class="fw-semibold text-gray-900">${escapeHtml(item.title)}</div>
                            <div class="text-xs text-muted">${escapeHtml((item.description || '').substring(0, 80))}</div>
                        </div>
                    </div>
                </td>
                <td class="px-3 py-3 border border-gray-200">
                    ${item.coupon_code ? `<span class="badge bg-dark text-white px-2 py-1">${escapeHtml(item.coupon_code)}</span>` : '<span class="text-muted">None</span>'}
                </td>
                <td class="px-3 py-3 border border-gray-200 text-xs text-gray-600">
                    <div>Show: <strong>${escapeHtml(item.show_on)}</strong></div>
                    <div>Cooldown: <strong>${item.cooldown_days == 0 ? 'Once/Session' : item.cooldown_days + ' day(s)'}</strong></div>
                    <div>Lead Capture: <strong>${parseInt(item.collect_email) === 1 ? 'Yes' : 'Direct CTA'}</strong></div>
                </td>
                <td class="px-3 py-3 border border-gray-200 text-center text-xs">
                    <div><strong>${item.impressions || 0}</strong> views</div>
                    <div><strong>${item.conversions || 0}</strong> conv (${item.conv_rate || 0}%)</div>
                </td>
                <td class="px-3 py-3 border border-gray-200 text-center">${statusBadge}</td>
                <td class="px-3 py-3 border border-gray-200 text-center whitespace-nowrap">
                    <button class="btn btn-sm btn-primary" onclick="openExitPopupModal('${item.encrypted_id}')">Edit</button>
                    <button class="btn btn-sm btn-danger" onclick="deleteExitPopup('${item.encrypted_id}')">Delete</button>
                </td>
            </tr>`;
        });

        html += `</tbody></table>`;
    }
    $('#exitPopupTable').html(html);
}

function loadExitPopupLeads(search = '') {
    $.ajax({
        url: App.getSiteurl() + 'admin/exit-popup/leads',
        method: 'POST',
        data: { search: search },
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                exitLeadsData = response.data || [];
                renderExitLeadsTable(exitLeadsData);
            }
        }
    });
}

function renderExitLeadsTable(leads) {
    let html = '';
    if (!leads || leads.length === 0) {
        html = `<div class="text-center py-8">
                    <h4 class="text-lg font-medium text-gray-700">No Leads Captured Yet</h4>
                    <p class="text-gray-500 mt-1">Visitors who submit their email or phone in the Exit Intent Pop-up will appear here.</p>
                </div>`;
    } else {
        html = `<table class="min-w-full border border-gray-200 divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left font-medium">#</th>
                    <th class="px-4 py-3 text-left font-medium">Email</th>
                    <th class="px-4 py-3 text-left font-medium">Phone</th>
                    <th class="px-4 py-3 text-left font-medium">Coupon</th>
                    <th class="px-4 py-3 text-left font-medium">Campaign</th>
                    <th class="px-4 py-3 text-left font-medium">Page</th>
                    <th class="px-4 py-3 text-left font-medium">Captured At</th>
                    <th class="px-4 py-3 text-center font-medium">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">`;

        leads.forEach((lead, idx) => {
            html += `<tr>
                <td class="px-3 py-2 border border-gray-200">${idx + 1}</td>
                <td class="px-3 py-2 border border-gray-200 fw-medium">${escapeHtml(lead.email || '-')}</td>
                <td class="px-3 py-2 border border-gray-200">${escapeHtml(lead.phone || '-')}</td>
                <td class="px-3 py-2 border border-gray-200">${lead.coupon_code ? `<span class="badge bg-dark">${escapeHtml(lead.coupon_code)}</span>` : '-'}</td>
                <td class="px-3 py-2 border border-gray-200 text-xs">${escapeHtml(lead.popup_title || '-')}</td>
                <td class="px-3 py-2 border border-gray-200 text-xs text-truncate" style="max-width: 180px;" title="${escapeHtml(lead.page_url || '')}">${escapeHtml(lead.page_url || '-')}</td>
                <td class="px-3 py-2 border border-gray-200 text-xs">${escapeHtml(lead.created_at_fmt || '-')}</td>
                <td class="px-3 py-2 border border-gray-200 text-center">
                    <button class="btn btn-sm btn-danger" onclick="deleteExitLead('${lead.encrypted_id}')">Delete</button>
                </td>
            </tr>`;
        });

        html += `</tbody></table>`;
    }
    $('#exitPopupLeadsTable').html(html);
}

$('#exitPopupForm').on('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').empty();
    $('#exitSubmitBtn').prop('disabled', true).text('Saving...');

    $.ajax({
        url: App.getSiteurl() + 'admin/exit-popup/save',
        method: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                toastr.success(response.message);
                toggleModal('exitPopupModal', false);
                loadExitPopups($('#searchExitPopupInput').val());
            } else if (response.errors) {
                $.each(response.errors, function (field, message) {
                    $('#exit_' + field).addClass('is-invalid');
                    $('#' + field + '_error').text(message);
                });
            } else {
                toastr.error(response.message || 'Failed to save.');
            }
        },
        error: function () {
            toastr.error('An error occurred while saving.');
        },
        complete: function () {
            $('#exitSubmitBtn').prop('disabled', false).text('Save Pop-up');
        }
    });
});

function toggleExitPopupStatus(id) {
    $.post(App.getSiteurl() + 'admin/exit-popup/toggle/' + encodeURIComponent(id), function (res) {
        if (res.success) {
            toastr.success(res.message);
            loadExitPopups($('#searchExitPopupInput').val());
        } else {
            toastr.error(res.message || 'Failed to update status');
        }
    }, 'json');
}

function deleteExitPopup(id) {
    if (!confirm('Are you sure you want to delete this Exit Intent Pop-up?')) return;
    $.ajax({
        url: App.getSiteurl() + 'admin/exit-popup/delete/' + encodeURIComponent(id),
        type: 'DELETE',
        dataType: 'json',
        success: function (res) {
            if (res.success) {
                Swal.fire({ title: 'Deleted!', text: res.message, icon: 'success' });
                loadExitPopups($('#searchExitPopupInput').val());
            } else {
                Swal.fire({ title: 'Oops!', text: res.message, icon: 'error' });
            }
        }
    });
}

function deleteExitLead(id) {
    if (!confirm('Delete this lead?')) return;
    $.ajax({
        url: App.getSiteurl() + 'admin/exit-popup/lead-delete/' + encodeURIComponent(id),
        type: 'DELETE',
        dataType: 'json',
        success: function (res) {
            if (res.success) {
                toastr.success(res.message);
                loadExitPopupLeads($('#searchLeadsInput').val());
                loadExitPopups($('#searchExitPopupInput').val());
            } else {
                toastr.error(res.message);
            }
        }
    });
}

$('#searchExitPopupInput').on('input', function () {
    loadExitPopups($(this).val());
});

$('#searchLeadsInput').on('input', function () {
    loadExitPopupLeads($(this).val());
});

$(document).ready(function () {
    loadExitPopups();
});
