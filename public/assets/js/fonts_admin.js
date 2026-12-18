let fontsDataList = [];
let previewBlobUrl = null;

function escapeFontHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function updateFontCsrf(csrf) {
    if (!csrf || !csrf.token || !csrf.hash) return;
    $('input[name="' + csrf.token + '"]').val(csrf.hash);
}

function injectFontFacesCss(fonts) {
    let css = '';
    (fonts || []).forEach((f) => {
        if (f.font_url && f.font_name) {
            const safeName = String(f.font_name).replace(/['"\\]/g, '');
            const fmt = f.font_format || 'truetype';
            css += `@font-face { font-family: '${safeName}'; src: url('${f.font_url}') format('${fmt}'); font-display: swap; }\n`;
        }
    });
    $('#adminDynamicFontsStyle').html(css);
}

function previewModalFontUrl(fontUrl, fontFamilyName) {
    const $preview = $('#fontModalLivePreview');
    if (!fontUrl) {
        $preview.css('font-family', "'Plus Jakarta Sans', sans-serif");
        return;
    }

    if (typeof FontFace !== 'undefined') {
        const tempFamily = 'PreviewTemp_' + Date.now();
        const face = new FontFace(tempFamily, `url(${fontUrl})`);
        face.load().then((loadedFace) => {
            document.fonts.add(loadedFace);
            $preview.css('font-family', `'${tempFamily}', sans-serif`);
        }).catch(() => {
            $preview.css('font-family', fontFamilyName ? `'${fontFamilyName}', sans-serif` : 'sans-serif');
        });
    } else if (fontFamilyName) {
        $preview.css('font-family', `'${fontFamilyName}', sans-serif`);
    }
}

function openFontModal(id = false) {
    toggleModal('fontModal', true);
    const modal = $('#fontModal');
    const form = document.getElementById('fontManageForm');
    form.reset();

    if (previewBlobUrl) {
        URL.revokeObjectURL(previewBlobUrl);
        previewBlobUrl = null;
    }

    modal.find('.head').text('Upload New Font');
    $('#font_edit_id').val('');
    $('#font_status_input').prop('checked', true);
    $('#fontFileRequiredStar').removeClass('hidden');
    $('#currentFontFileInfo').text('Max 10MB. Uploaded fonts immediately become available in Product Management for customized products.');
    $('#fontModalLivePreview').text('Neon Stories Glow').css('font-family', "'Plus Jakarta Sans', sans-serif");
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').empty();

    if (id) {
        $('#font_edit_id').val(id);
        modal.find('.head').text('Edit Font');
        $('#fontFileRequiredStar').addClass('hidden');

        fetch(App.getSiteurl() + 'admin/fonts/edit/' + encodeURIComponent(id))
            .then(res => res.json())
            .then(res => {
                if (res.success && res.data) {
                    const d = res.data;
                    $('#font_name_input').val(d.font_name || '');
                    $('#font_status_input').prop('checked', parseInt(d.status ?? 1, 10) === 1);
                    if (d.font_file) {
                        $('#currentFontFileInfo').html(
                            'Current file: <strong>' + escapeFontHtml(d.file_name || d.font_file) + '</strong> (leave empty to keep current file)'
                        );
                    }
                    if (d.font_url) {
                        previewModalFontUrl(d.font_url, d.font_name);
                    }
                } else {
                    toastr.error(res.message || 'Unable to load font.');
                }
            })
            .catch(() => toastr.error('Network error loading font.'));
    }
}

$('#font_name_input').on('input', function () {
    const val = $(this).val().trim();
    $('#fontModalLivePreview').text(val || 'Neon Stories Glow');
});

$('#font_file_input').on('change', function () {
    const file = this.files && this.files[0];
    if (!file) return;

    if (previewBlobUrl) {
        URL.revokeObjectURL(previewBlobUrl);
    }
    previewBlobUrl = URL.createObjectURL(file);
    previewModalFontUrl(previewBlobUrl, $('#font_name_input').val().trim());

    // Convenience: auto-fill Font Name from filename if Font Name input is still blank
    if ($('#font_name_input').val().trim() === '') {
        const cleanName = file.name.replace(/\.[^/.]+$/, '').replace(/[_-]+/g, ' ').trim();
        $('#font_name_input').val(cleanName).trigger('input');
    }
});

function loadFontsList() {
    const search = $('#searchFontsInput').val() || '';
    const status = $('#filterFontStatus').val() || 'all';

    $.ajax({
        url: App.getSiteurl() + 'admin/fonts/list',
        method: 'POST',
        data: { search: search, status: status },
        dataType: 'json',
        success: function (res) {
            if (res.csrf) updateFontCsrf(res.csrf);
            if (res.success) {
                fontsDataList = res.data || [];
                const stats = res.stats || { total: 0, active: 0, with_files: 0 };
                $('#fontStatTotal').text(stats.total);
                $('#fontStatActive').text(stats.active);
                $('#fontStatWithFiles').text(stats.with_files);
                injectFontFacesCss(fontsDataList);
                renderFontsTable(fontsDataList);
            } else {
                toastr.error(res.message || 'Failed to load fonts.');
            }
        },
        error: function () {
            $('#fontsTableContainer').html('<div class="text-center py-6 text-danger">Unable to load fonts.</div>');
        }
    });
}

function renderFontsTable(fonts) {
    let html = '';
    if (!fonts || fonts.length === 0) {
        html = `<div class="text-center py-10">
            <h4 class="text-lg font-medium text-gray-700">No Fonts Found</h4>
            <p class="text-gray-500 mt-1 mb-4">Upload your first custom font to assign it in Product Management.</p>
            <button type="button" onclick="openFontModal()" class="btn btn-primary btn-sm">Upload Font</button>
        </div>`;
    } else {
        html = `<table class="min-w-full border border-gray-200 divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left font-medium">#</th>
                    <th class="px-4 py-3 text-left font-medium">Font Name</th>
                    <th class="px-4 py-3 text-left font-medium">Live Preview</th>
                    <th class="px-4 py-3 text-left font-medium">Font File</th>
                    <th class="px-3 py-3 text-center font-medium">Status</th>
                    <th class="px-4 py-3 text-center font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">`;

        fonts.forEach((f, idx) => {
            const isActive = parseInt(f.status ?? 1, 10) === 1;
            const statusChecked = isActive ? 'checked' : '';
            const statusBadge = isActive
                ? '<span class="badge bg-success ms-1">Active</span>'
                : '<span class="badge bg-secondary ms-1">Inactive</span>';

            const safeFontFamily = String(f.font_name || '').replace(/['"\\]/g, '');
            const previewStyle = f.font_url
                ? `font-family: '${safeFontFamily}', sans-serif; font-size: 20px;`
                : `font-size: 16px;`;

            const fileCell = f.font_file
                ? `<span class="badge bg-dark me-1">${escapeFontHtml(f.file_ext)}</span>
                   <a href="${escapeFontHtml(f.font_url)}" target="_blank" rel="noopener" class="text-xs text-blue-600 hover:underline">${escapeFontHtml(f.file_name)}</a>`
                : `<span class="text-xs text-muted fst-italic">No file uploaded</span>`;

            html += `<tr>
                <td class="px-4 py-3 border border-gray-200">${idx + 1}</td>
                <td class="px-4 py-3 border border-gray-200 fw-semibold text-gray-900">${escapeFontHtml(f.font_name)}</td>
                <td class="px-4 py-3 border border-gray-200">
                    <div class="px-3 py-2 rounded" style="background: #0b1220; color: #1CE8E8; display: inline-block; ${previewStyle}">
                        Neon Stories
                    </div>
                </td>
                <td class="px-4 py-3 border border-gray-200">${fileCell}</td>
                <td class="px-3 py-3 border border-gray-200 text-center whitespace-nowrap">
                    <div class="form-check form-switch d-inline-flex align-items-center justify-content-center mb-0">
                        <input class="form-check-input cursor-pointer" type="checkbox" ${statusChecked}
                            onchange="toggleFontStatus('${escapeFontHtml(f.encrypted_id)}')">
                        ${statusBadge}
                    </div>
                </td>
                <td class="px-4 py-3 border border-gray-200 text-center whitespace-nowrap">
                    <button type="button" class="btn btn-sm btn-primary me-1" onclick="openFontModal('${escapeFontHtml(f.encrypted_id)}')">
                        <i class="bi bi-pencil-square"></i> Edit
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteFontItem('${escapeFontHtml(f.encrypted_id)}', '${escapeFontHtml(f.font_name)}')">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </td>
            </tr>`;
        });

        html += `</tbody></table>`;
    }

    $('#fontsTableContainer').html(html);
}

$('#fontManageForm').on('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').empty();
    $('#fontSubmitBtn').prop('disabled', true).text('Uploading...');

    $.ajax({
        url: App.getSiteurl() + 'admin/fonts/save',
        method: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function (res) {
            if (res.csrf) updateFontCsrf(res.csrf);
            if (res.success) {
                toastr.success(res.message);
                toggleModal('fontModal', false);
                loadFontsList();
            } else if (res.errors) {
                $.each(res.errors, function (field, msg) {
                    const $input = field === 'font_name' ? $('#font_name_input') : (field === 'font_file' ? $('#font_file_input') : $('#' + field));
                    if ($input.length) $input.addClass('is-invalid');
                    $('#' + field + '_error').text(msg).show();
                });
            } else {
                toastr.error(res.message || 'Unable to save font.');
            }
        },
        error: function () {
            toastr.error('Network error while saving font.');
        },
        complete: function () {
            $('#fontSubmitBtn').prop('disabled', false).text('Save Font');
        }
    });
});

function toggleFontStatus(id) {
    $.post(App.getSiteurl() + 'admin/fonts/toggle/' + encodeURIComponent(id), function (res) {
        if (res.csrf) updateFontCsrf(res.csrf);
        if (res.success) {
            toastr.success(res.message);
            loadFontsList();
        } else {
            toastr.error(res.message || 'Unable to update status.');
        }
    }, 'json').fail(() => toastr.error('Network error updating font status.'));
}

function deleteFontItem(id, fontName) {
    const doDelete = () => {
        $.ajax({
            url: App.getSiteurl() + 'admin/fonts/delete/' + encodeURIComponent(id),
            type: 'DELETE',
            dataType: 'json',
            success: function (res) {
                if (res.csrf) updateFontCsrf(res.csrf);
                if (res.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ title: 'Deleted!', text: res.message, icon: 'success' });
                    } else {
                        toastr.success(res.message);
                    }
                    loadFontsList();
                } else {
                    toastr.error(res.message || 'Unable to delete font.');
                }
            },
            error: function () {
                toastr.error('Network error deleting font.');
            }
        });
    };

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Delete "' + fontName + '"?',
            text: 'Existing products already mapped will keep their saved records, and this font will be removed from the Fonts library.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it'
        }).then((result) => {
            if (result.isConfirmed) doDelete();
        });
    } else if (confirm('Are you sure you want to delete font "' + fontName + '"?')) {
        doDelete();
    }
}

$('#searchFontsInput').on('input', loadFontsList);
$('#filterFontStatus').on('change', loadFontsList);

$(document).ready(function () {
    loadFontsList();
});
