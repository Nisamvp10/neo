let websiteFaqList = [];

function escapeFaqHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function updateFaqCsrf(csrf) {
    if (!csrf || !csrf.token || !csrf.hash) return;
    $('input[name="' + csrf.token + '"]').val(csrf.hash);
}

function openWebsiteFaqModal(id = false) {
    toggleModal('websiteFaqModal', true);
    const modal = $('#websiteFaqModal');
    const form = document.getElementById('websiteFaqForm');
    form.reset();

    modal.find('.head').text('Add FAQ');
    $('#wfaq_edit_id').val('');
    $('#wfaq_status').prop('checked', true);
    $('#wfaq_sort_order').val(websiteFaqList.length + 1);
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').empty();

    if (id) {
        $('#wfaq_edit_id').val(id);
        modal.find('.head').text('Edit FAQ');
        fetch(App.getSiteurl() + 'admin/website-faqs/edit/' + encodeURIComponent(id))
            .then(res => res.json())
            .then(res => {
                if (res.success && res.data) {
                    const d = res.data;
                    $('#wfaq_question').val(d.question || '');
                    $('#wfaq_answer').val(d.answer || '');
                    $('#wfaq_sort_order').val(d.sort_order ?? 0);
                    $('#wfaq_status').prop('checked', parseInt(d.status, 10) === 1);
                } else {
                    toastr.error(res.message || 'Unable to load FAQ details.');
                }
            })
            .catch(() => toastr.error('Network error loading FAQ.'));
    }
}

function loadWebsiteFaqs() {
    const search = $('#searchWebsiteFaqInput').val() || '';
    const status = $('#filterWebsiteFaqStatus').val() || 'all';

    $.ajax({
        url: App.getSiteurl() + 'admin/website-faqs/list',
        method: 'POST',
        data: { search: search, status: status },
        dataType: 'json',
        success: function (res) {
            if (res.csrf) updateFaqCsrf(res.csrf);
            if (res.success) {
                websiteFaqList = res.data || [];
                const stats = res.stats || { total: 0, active: 0, inactive: 0 };
                $('#faqStatTotal').text(stats.total);
                $('#faqStatActive').text(stats.active);
                $('#faqStatInactive').text(stats.inactive);
                renderWebsiteFaqsTable(websiteFaqList);
            } else {
                toastr.error(res.message || 'Failed to load FAQs.');
            }
        },
        error: function () {
            $('#websiteFaqTable').html('<div class="text-center py-6 text-danger">Unable to load FAQs.</div>');
        }
    });
}

function renderWebsiteFaqsTable(faqs) {
    let html = '';
    if (!faqs || faqs.length === 0) {
        html = `<div class="text-center py-10">
            <h4 class="text-lg font-medium text-gray-700">No FAQs Found</h4>
            <p class="text-gray-500 mt-1 mb-4">Add your first FAQ item to display before the website footer.</p>
            <button type="button" onclick="openWebsiteFaqModal()" class="btn btn-primary btn-sm">Add FAQ</button>
        </div>`;
    } else {
        html = `<table class="min-w-full border border-gray-200 divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-3 py-3 text-left font-medium w-24">Order</th>
                    <th class="px-4 py-3 text-left font-medium">Question & Answer</th>
                    <th class="px-3 py-3 text-center font-medium w-32">Status</th>
                    <th class="px-4 py-3 text-center font-medium w-44">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">`;

        faqs.forEach((item) => {
            const isActive = parseInt(item.status, 10) === 1;
            const statusChecked = isActive ? 'checked' : '';
            const statusBadge = isActive
                ? '<span class="badge bg-success ms-1">Active</span>'
                : '<span class="badge bg-secondary ms-1">Inactive</span>';

            html += `<tr>
                <td class="px-3 py-3 border border-gray-200">
                    <input type="number" min="0"
                        class="form-control form-control-sm text-center wfaq-order-input"
                        style="width: 70px;"
                        value="${parseInt(item.sort_order ?? 0, 10)}"
                        data-id="${escapeFaqHtml(item.encrypted_id)}"
                        title="Change sort order and blur/Enter to save" />
                </td>
                <td class="px-4 py-3 border border-gray-200">
                    <div class="fw-semibold text-gray-900">${escapeFaqHtml(item.question)}</div>
                    <div class="text-xs text-gray-500 mt-1">${escapeFaqHtml(item.answer)}</div>
                </td>
                <td class="px-3 py-3 border border-gray-200 text-center whitespace-nowrap">
                    <div class="form-check form-switch d-inline-flex align-items-center justify-content-center mb-0">
                        <input class="form-check-input cursor-pointer" type="checkbox" ${statusChecked}
                            onchange="toggleWebsiteFaqStatus('${escapeFaqHtml(item.encrypted_id)}')">
                        ${statusBadge}
                    </div>
                </td>
                <td class="px-3 py-3 border border-gray-200 text-center whitespace-nowrap">
                    <button type="button" class="btn btn-sm btn-primary me-1" onclick="openWebsiteFaqModal('${escapeFaqHtml(item.encrypted_id)}')">
                        <i class="bi bi-pencil-square"></i> Edit
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteWebsiteFaq('${escapeFaqHtml(item.encrypted_id)}', '${escapeFaqHtml(item.question)}')">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </td>
            </tr>`;
        });

        html += `</tbody></table>`;
    }

    $('#websiteFaqTable').html(html);
}

$(document).on('change', '.wfaq-order-input', function () {
    const id = $(this).data('id');
    const sortOrder = Math.max(0, parseInt($(this).val() || '0', 10));
    $(this).val(sortOrder);

    $.post(App.getSiteurl() + 'admin/website-faqs/reorder', {
        id: id,
        sort_order: sortOrder
    }, function (res) {
        if (res.csrf) updateFaqCsrf(res.csrf);
        if (res.success) {
            toastr.success(res.message);
            loadWebsiteFaqs();
        } else {
            toastr.error(res.message || 'Unable to update sort order.');
        }
    }, 'json').fail(() => toastr.error('Network error updating sort order.'));
});

$('#websiteFaqForm').on('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').empty();
    $('#wfaqSubmitBtn').prop('disabled', true).text('Saving...');

    $.ajax({
        url: App.getSiteurl() + 'admin/website-faqs/save',
        method: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function (res) {
            if (res.csrf) updateFaqCsrf(res.csrf);
            if (res.success) {
                toastr.success(res.message);
                toggleModal('websiteFaqModal', false);
                loadWebsiteFaqs();
            } else if (res.errors) {
                $.each(res.errors, function (field, msg) {
                    const input = $('#wfaq_' + field);
                    if (input.length) input.addClass('is-invalid');
                    $('#' + field + '_error').text(msg).show();
                });
            } else {
                toastr.error(res.message || 'Unable to save FAQ.');
            }
        },
        error: function () {
            toastr.error('An error occurred while saving FAQ.');
        },
        complete: function () {
            $('#wfaqSubmitBtn').prop('disabled', false).text('Save FAQ');
        }
    });
});

function toggleWebsiteFaqStatus(id) {
    $.post(App.getSiteurl() + 'admin/website-faqs/toggle/' + encodeURIComponent(id), function (res) {
        if (res.csrf) updateFaqCsrf(res.csrf);
        if (res.success) {
            toastr.success(res.message);
            loadWebsiteFaqs();
        } else {
            toastr.error(res.message || 'Unable to toggle status.');
        }
    }, 'json').fail(() => toastr.error('Network error updating status.'));
}

function deleteWebsiteFaq(id, question) {
    const doDelete = () => {
        $.ajax({
            url: App.getSiteurl() + 'admin/website-faqs/delete/' + encodeURIComponent(id),
            type: 'DELETE',
            dataType: 'json',
            success: function (res) {
                if (res.csrf) updateFaqCsrf(res.csrf);
                if (res.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ title: 'Deleted!', text: res.message, icon: 'success' });
                    } else {
                        toastr.success(res.message);
                    }
                    loadWebsiteFaqs();
                } else {
                    toastr.error(res.message || 'Unable to delete FAQ.');
                }
            },
            error: function () {
                toastr.error('Network error deleting FAQ.');
            }
        });
    };

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Delete this FAQ?',
            text: question,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it'
        }).then((result) => {
            if (result.isConfirmed) doDelete();
        });
    } else if (confirm('Are you sure you want to delete "' + question + '"?')) {
        doDelete();
    }
}

$('#searchWebsiteFaqInput').on('input', function () {
    loadWebsiteFaqs();
});

$('#filterWebsiteFaqStatus').on('change', function () {
    loadWebsiteFaqs();
});

$(document).ready(function () {
    loadWebsiteFaqs();
});
