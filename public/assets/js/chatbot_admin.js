function cbEscape(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function loadChatbotStats() {
    $.getJSON(App.getSiteurl() + 'admin/chatbot/stats', function (res) {
        if (!res.success || !res.stats) return;
        const s = res.stats;
        $('#cbStatConvs').text(s.total_convs);
        $('#cbStatQuestions').text(s.total_questions);
        $('#cbStatUnanswered').text(s.unanswered_count);
        $('#cbStatFaqs').text(s.active_faqs);
        $('#cbStatDocs').text(s.active_docs);
        $('#cbStatSpeed').text((s.avg_response_ms || 0) + 'ms');

        const pill = $('#botStatusPill');
        if (s.is_enabled) {
            pill.removeClass('bg-secondary').addClass('bg-success').text('Chatbot Online (' + s.ai_provider + ')');
        } else {
            pill.removeClass('bg-success').addClass('bg-secondary').text('Chatbot Disabled');
        }

        // Top questions
        let qHtml = '';
        if (!s.top_questions || s.top_questions.length === 0) {
            qHtml = '<div class="list-group-item text-muted">No customer questions recorded yet.</div>';
        } else {
            s.top_questions.forEach(item => {
                qHtml += `<div class="list-group-item d-flex justify-content-between align-items-center">
                    <span>${cbEscape(item.message)}</span>
                    <span class="badge bg-primary rounded-pill">${item.ask_count}x</span>
                </div>`;
            });
        }
        $('#cbTopQuestionsList').html(qHtml);

        // Intent breakdown
        let iHtml = '';
        if (!s.intent_breakdown || s.intent_breakdown.length === 0) {
            iHtml = '<div class="list-group-item text-muted">No intent analytics yet.</div>';
        } else {
            s.intent_breakdown.forEach(item => {
                iHtml += `<div class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="text-capitalize">${cbEscape((item.intent || 'general').replaceAll('_', ' '))}</span>
                    <span class="badge bg-dark rounded-pill">${item.total}</span>
                </div>`;
            });
        }
        $('#cbIntentBreakdown').html(iHtml);
    });
}

function loadConversations(search = '') {
    $.post(App.getSiteurl() + 'admin/chatbot/conversations', { search: search }, function (res) {
        if (!res.success) return;
        const rows = res.data || [];
        if (rows.length === 0) {
            $('#cbConvsTable').html('<div class="text-center py-5 text-muted">No chatbot conversations yet.</div>');
            return;
        }
        let html = `<table class="min-w-full border border-gray-200 divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-3 py-2 text-left">Customer / Session</th>
                    <th class="px-3 py-2 text-left">Last Question</th>
                    <th class="px-3 py-2 text-center">Messages</th>
                    <th class="px-3 py-2 text-left">Last Activity</th>
                    <th class="px-3 py-2 text-center">Actions</th>
                </tr>
            </thead><tbody>`;
        rows.forEach(r => {
            const who = r.customer_name
                ? `<strong>${cbEscape(r.customer_name)}</strong><br><small class="text-muted">${cbEscape(r.customer_email || '')}</small>`
                : `<span class="fw-semibold">Guest Visitor</span><br><small class="text-muted">${cbEscape(r.visitor_ip || '')}</small>`;
            html += `<tr>
                <td class="px-3 py-2 border border-gray-200">${who}</td>
                <td class="px-3 py-2 border border-gray-200">${cbEscape(r.last_question || '-')}</td>
                <td class="px-3 py-2 border border-gray-200 text-center"><span class="badge bg-info text-dark">${r.message_count || 0}</span></td>
                <td class="px-3 py-2 border border-gray-200 text-xs">${cbEscape(r.last_message_fmt)}</td>
                <td class="px-3 py-2 border border-gray-200 text-center whitespace-nowrap">
                    <button class="btn btn-sm btn-primary" onclick="viewTranscript('${r.encrypted_id}')">View</button>
                    <button class="btn btn-sm btn-danger" onclick="deleteConversation('${r.encrypted_id}')">Delete</button>
                </td>
            </tr>`;
        });
        html += '</tbody></table>';
        $('#cbConvsTable').html(html);
    }, 'json');
}

function viewTranscript(id) {
    $.getJSON(App.getSiteurl() + 'admin/chatbot/conversation/' + encodeURIComponent(id), function (res) {
        if (!res.success) return;
        let html = '';
        (res.messages || []).forEach(m => {
            const isUser = m.sender === 'user';
            html += `<div class="p-3 rounded ${isUser ? 'bg-light border' : 'bg-blue-50 border border-blue-200'}">
                <div class="d-flex justify-content-between small text-muted mb-1">
                    <strong>${isUser ? 'Customer' : 'Neon AI Assistant'} ${m.intent ? '(' + cbEscape(m.intent) + ')' : ''}</strong>
                    <span>${cbEscape(m.time_fmt)}</span>
                </div>
                <div>${cbEscape(m.message).replace(/\n/g, '<br>')}</div>
            </div>`;
        });
        $('#cbTranscriptBody').html(html || '<p class="text-muted">No messages found.</p>');
        toggleModal('cbTranscriptModal', true);
    });
}

function deleteConversation(id) {
    if (!confirm('Delete this conversation transcript?')) return;
    $.ajax({
        url: App.getSiteurl() + 'admin/chatbot/conversation/' + encodeURIComponent(id),
        type: 'DELETE',
        dataType: 'json',
        success: function (res) {
            if (res.success) {
                toastr.success(res.message);
                loadConversations($('#cbConvSearch').val());
                loadChatbotStats();
            }
        }
    });
}

function loadUnanswered() {
    $.post(App.getSiteurl() + 'admin/chatbot/unanswered', function (res) {
        if (!res.success) return;
        const rows = res.data || [];
        if (rows.length === 0) {
            $('#cbUnansweredTable').html('<div class="text-center py-5 text-success fw-semibold">Great! Zero unanswered questions pending review.</div>');
            return;
        }
        let html = `<table class="min-w-full border border-gray-200 divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-3 py-2 text-left">Customer Question</th>
                    <th class="px-3 py-2 text-left">Asked On</th>
                    <th class="px-3 py-2 text-center">Actions</th>
                </tr>
            </thead><tbody>`;
        rows.forEach(r => {
            html += `<tr>
                <td class="px-3 py-2 border border-gray-200 fw-medium">${cbEscape(r.question || '(Empty)')}</td>
                <td class="px-3 py-2 border border-gray-200 text-xs">${cbEscape(r.date_fmt)}</td>
                <td class="px-3 py-2 border border-gray-200 text-center whitespace-nowrap">
                    <button class="btn btn-sm btn-primary" onclick='convertQuestionToFaq(${JSON.stringify(r.question || "")}, "${r.encrypted_id}")'>Add as FAQ</button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="resolveUnanswered('${r.encrypted_id}')">Dismiss</button>
                </td>
            </tr>`;
        });
        html += '</tbody></table>';
        $('#cbUnansweredTable').html(html);
    }, 'json');
}

function convertQuestionToFaq(question, unansweredId) {
    openFaqModal();
    $('#cb_faq_question').val(question);
    $('#cb_faq_unanswered_id').val(unansweredId);
}

function resolveUnanswered(id) {
    $.post(App.getSiteurl() + 'admin/chatbot/resolve-unanswered/' + encodeURIComponent(id), function (res) {
        if (res.success) {
            toastr.success(res.message);
            loadUnanswered();
            loadChatbotStats();
        }
    }, 'json');
}

function loadFaqs(search = '') {
    $.post(App.getSiteurl() + 'admin/chatbot/faqs', { search: search }, function (res) {
        if (!res.success) return;
        const rows = res.data || [];
        if (rows.length === 0) {
            $('#cbFaqsTable').html('<div class="text-center py-5 text-muted">No FAQs found.</div>');
            return;
        }
        let html = `<table class="min-w-full border border-gray-200 divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-3 py-2 text-left">Question &amp; Answer</th>
                    <th class="px-3 py-2 text-left">Category</th>
                    <th class="px-3 py-2 text-center">Status</th>
                    <th class="px-3 py-2 text-center">Actions</th>
                </tr>
            </thead><tbody>`;
        rows.forEach(f => {
            const active = parseInt(f.is_active) === 1;
            const statusBtn = active
                ? `<button class="badge bg-success border-0 px-2 py-1" onclick="toggleFaq('${f.encrypted_id}')">Active</button>`
                : `<button class="badge bg-secondary border-0 px-2 py-1" onclick="toggleFaq('${f.encrypted_id}')">Disabled</button>`;
            html += `<tr>
                <td class="px-3 py-2 border border-gray-200">
                    <div class="fw-semibold">${cbEscape(f.question)}</div>
                    <div class="text-xs text-muted">${cbEscape(f.answer)}</div>
                </td>
                <td class="px-3 py-2 border border-gray-200">${cbEscape(f.category)}</td>
                <td class="px-3 py-2 border border-gray-200 text-center">${statusBtn}</td>
                <td class="px-3 py-2 border border-gray-200 text-center whitespace-nowrap">
                    <button class="btn btn-sm btn-primary" onclick='editFaq(${JSON.stringify(f)})'>Edit</button>
                    <button class="btn btn-sm btn-danger" onclick="deleteFaq('${f.encrypted_id}')">Delete</button>
                </td>
            </tr>`;
        });
        html += '</tbody></table>';
        $('#cbFaqsTable').html(html);
    }, 'json');
}

function openFaqModal() {
    document.getElementById('cbFaqForm').reset();
    $('#cb_faq_id').val('');
    $('#cb_faq_unanswered_id').val('');
    $('#cb_faq_active').prop('checked', true);
    $('#cbFaqModal .head').text('Add FAQ');
    toggleModal('cbFaqModal', true);
}

function editFaq(f) {
    openFaqModal();
    $('#cbFaqModal .head').text('Edit FAQ');
    $('#cb_faq_id').val(f.encrypted_id);
    $('#cb_faq_question').val(f.question || '');
    $('#cb_faq_answer').val(f.answer || '');
    $('#cb_faq_category').val(f.category || 'General');
    $('#cb_faq_keywords').val(f.keywords || '');
    $('#cb_faq_sort').val(f.sort_order || 0);
    $('#cb_faq_active').prop('checked', parseInt(f.is_active) === 1);
}

$('#cbFaqForm').on('submit', function (e) {
    e.preventDefault();
    $.post(App.getSiteurl() + 'admin/chatbot/faq/save', $(this).serialize(), function (res) {
        if (res.success) {
            toastr.success(res.message);
            toggleModal('cbFaqModal', false);
            loadFaqs($('#cbFaqSearch').val());
            loadUnanswered();
            loadChatbotStats();
        } else {
            toastr.error(res.message || 'Please check required fields.');
        }
    }, 'json');
});

function toggleFaq(id) {
    $.post(App.getSiteurl() + 'admin/chatbot/faq/toggle/' + encodeURIComponent(id), function (res) {
        if (res.success) {
            toastr.success(res.message);
            loadFaqs($('#cbFaqSearch').val());
            loadChatbotStats();
        }
    }, 'json');
}

function deleteFaq(id) {
    if (!confirm('Delete this FAQ?')) return;
    $.ajax({
        url: App.getSiteurl() + 'admin/chatbot/faq/' + encodeURIComponent(id),
        type: 'DELETE',
        dataType: 'json',
        success: function (res) {
            if (res.success) {
                toastr.success(res.message);
                loadFaqs($('#cbFaqSearch').val());
                loadChatbotStats();
            }
        }
    });
}

function loadDocuments() {
    $.post(App.getSiteurl() + 'admin/chatbot/documents', function (res) {
        if (!res.success) return;
        const rows = res.data || [];
        if (rows.length === 0) {
            $('#cbDocsTable').html('<div class="text-center py-5 text-muted">No knowledge base documents uploaded yet.</div>');
            return;
        }
        let html = `<table class="min-w-full border border-gray-200 divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-3 py-2 text-left">Document</th>
                    <th class="px-3 py-2 text-center">Status</th>
                    <th class="px-3 py-2 text-center">Actions</th>
                </tr>
            </thead><tbody>`;
        rows.forEach(d => {
            const active = parseInt(d.is_active) === 1;
            const badge = active
                ? `<button class="badge bg-success border-0 px-2 py-1" onclick="toggleDoc('${d.encrypted_id}')">Active</button>`
                : `<button class="badge bg-secondary border-0 px-2 py-1" onclick="toggleDoc('${d.encrypted_id}')">Disabled</button>`;
            html += `<tr>
                <td class="px-3 py-2 border border-gray-200">
                    <div class="fw-semibold">${cbEscape(d.title)}</div>
                    <div class="text-xs text-muted">${cbEscape(d.file_name)} • ${cbEscape(d.date_fmt)}</div>
                    <div class="text-xs text-gray-600 mt-1">${cbEscape(d.preview || '')}...</div>
                </td>
                <td class="px-3 py-2 border border-gray-200 text-center">${badge}</td>
                <td class="px-3 py-2 border border-gray-200 text-center">
                    <button class="btn btn-sm btn-danger" onclick="deleteDoc('${d.encrypted_id}')">Delete</button>
                </td>
            </tr>`;
        });
        html += '</tbody></table>';
        $('#cbDocsTable').html(html);
    }, 'json');
}

$('#cbDocUploadForm').on('submit', function (e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#cbDocSubmitBtn').prop('disabled', true).text('Uploading...');
    $.ajax({
        url: App.getSiteurl() + 'admin/chatbot/document/upload',
        method: 'POST',
        data: fd,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function (res) {
            if (res.success) {
                toastr.success(res.message);
                document.getElementById('cbDocUploadForm').reset();
                loadDocuments();
                loadChatbotStats();
            } else {
                toastr.error(res.message || 'Upload failed.');
            }
        },
        complete: function () {
            $('#cbDocSubmitBtn').prop('disabled', false).html('<i class="bi bi-upload me-1"></i> Save to Knowledge Base');
        }
    });
});

function toggleDoc(id) {
    $.post(App.getSiteurl() + 'admin/chatbot/document/toggle/' + encodeURIComponent(id), function (res) {
        if (res.success) {
            toastr.success(res.message);
            loadDocuments();
            loadChatbotStats();
        }
    }, 'json');
}

function deleteDoc(id) {
    if (!confirm('Delete this document?')) return;
    $.ajax({
        url: App.getSiteurl() + 'admin/chatbot/document/' + encodeURIComponent(id),
        type: 'DELETE',
        dataType: 'json',
        success: function (res) {
            if (res.success) {
                toastr.success(res.message);
                loadDocuments();
                loadChatbotStats();
            }
        }
    });
}

function loadChatbotSettings() {
    $.getJSON(App.getSiteurl() + 'admin/chatbot/settings', function (res) {
        if (!res.success || !res.data) return;
        const s = res.data;
        $('#cb_is_enabled').prop('checked', parseInt(s.is_enabled) === 1);
        $('#cb_bot_name').val(s.bot_name || '');
        $('#cb_welcome_message').val(s.welcome_message || '');
        $('#cb_system_instructions').val(s.system_instructions || '');
        $('#cb_ai_provider').val(s.ai_provider || 'gemini');
        $('#cb_ai_model').val(s.ai_model || 'gemini-2.5-flash');
        $('#cb_temperature').val(s.temperature ?? 0.4);
        $('#cb_whatsapp_number').val(s.whatsapp_number || '');
        $('#cb_whatsapp_message').val(s.whatsapp_message || '');
        $('#cb_api_key').val('');
        $('#cb_clear_api_key').prop('checked', false);

        const badge = $('#cbKeyBadge');
        if (s.has_api_key) {
            badge.removeClass('bg-secondary').addClass('bg-success').text('Configured (' + s.api_key_masked + ')');
        } else {
            badge.removeClass('bg-success').addClass('bg-secondary').text('Built-in Engine Active');
        }
    });
}

$('#cbSettingsForm').on('submit', function (e) {
    e.preventDefault();
    $('#cbSaveSettingsBtn').prop('disabled', true).text('Saving...');
    $.post(App.getSiteurl() + 'admin/chatbot/settings/save', $(this).serialize(), function (res) {
        if (res.success) {
            toastr.success(res.message);
            loadChatbotSettings();
            loadChatbotStats();
        } else {
            toastr.error(res.message || 'Unable to save settings');
        }
    }, 'json').always(function () {
        $('#cbSaveSettingsBtn').prop('disabled', false).html('<i class="bi bi-save me-1"></i> Save Chatbot Settings');
    });
});

$('#cbConvSearch').on('input', function () {
    loadConversations($(this).val());
});

$('#cbFaqSearch').on('input', function () {
    loadFaqs($(this).val());
});

$(document).ready(function () {
    loadChatbotStats();
    loadConversations();
});
