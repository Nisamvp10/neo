<?= $this->extend('template/layout/main') ?>
<?= $this->section('content') ?>
    <!-- Titlebar -->
    <div class="flex items-center justify-between mb-4">
        <div class="col-lg-12">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-0">
                <div>
                    <h1 class="h3 mb-1"><?= $page ?? 'AI Sales Chatbot' ?></h1>
                    <p class="text-muted small mb-0">Monitor conversations, manage FAQs &amp; knowledge base, review unanswered questions, and configure AI behavior.</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span id="botStatusPill" class="badge bg-success px-3 py-2">Loading...</span>
                    <button type="button" onclick="openFaqModal()" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Add FAQ
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Metrics -->
    <div class="row g-3 mb-4">
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="bg-white rounded-lg shadow-sm p-3 border border-gray-100">
                <div class="text-muted small fw-semibold text-uppercase">Conversations</div>
                <div class="h3 fw-bold text-primary mb-0 mt-1" id="cbStatConvs">0</div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="bg-white rounded-lg shadow-sm p-3 border border-gray-100">
                <div class="text-muted small fw-semibold text-uppercase">Questions</div>
                <div class="h3 fw-bold text-dark mb-0 mt-1" id="cbStatQuestions">0</div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="bg-white rounded-lg shadow-sm p-3 border border-gray-100">
                <div class="text-muted small fw-semibold text-uppercase">Unanswered</div>
                <div class="h3 fw-bold text-danger mb-0 mt-1" id="cbStatUnanswered">0</div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="bg-white rounded-lg shadow-sm p-3 border border-gray-100">
                <div class="text-muted small fw-semibold text-uppercase">Active FAQs</div>
                <div class="h3 fw-bold text-success mb-0 mt-1" id="cbStatFaqs">0</div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="bg-white rounded-lg shadow-sm p-3 border border-gray-100">
                <div class="text-muted small fw-semibold text-uppercase">KB Documents</div>
                <div class="h3 fw-bold text-info mb-0 mt-1" id="cbStatDocs">0</div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="bg-white rounded-lg shadow-sm p-3 border border-gray-100">
                <div class="text-muted small fw-semibold text-uppercase">Avg Speed</div>
                <div class="h3 fw-bold text-secondary mb-0 mt-1" id="cbStatSpeed">0ms</div>
            </div>
        </div>
    </div>

    <!-- Main Admin Tabs -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden p-4">
        <ul class="nav nav-tabs mb-4" id="chatbotAdminTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#cbConvsPane" type="button" role="tab" onclick="loadConversations()">
                    <i class="bi bi-chat-dots me-1"></i> Conversations
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#cbUnansweredPane" type="button" role="tab" onclick="loadUnanswered()">
                    <i class="bi bi-exclamation-circle me-1"></i> Unanswered Questions
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#cbFaqsPane" type="button" role="tab" onclick="loadFaqs()">
                    <i class="bi bi-question-circle me-1"></i> Manage FAQs
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#cbDocsPane" type="button" role="tab" onclick="loadDocuments()">
                    <i class="bi bi-file-earmark-text me-1"></i> Knowledge Base Docs
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#cbAnalyticsPane" type="button" role="tab" onclick="loadChatbotStats()">
                    <i class="bi bi-bar-chart me-1"></i> Top Questions &amp; Insights
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#cbSettingsPane" type="button" role="tab" onclick="loadChatbotSettings()">
                    <i class="bi bi-sliders me-1"></i> AI Settings &amp; Instructions
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- Tab 1: Conversations -->
            <div class="tab-pane fade show active" id="cbConvsPane" role="tabpanel">
                <div class="mb-3">
                    <input type="text" id="cbConvSearch" class="form-control" placeholder="Search conversations by customer name, email, IP, or session token...">
                </div>
                <div class="overflow-x-auto" id="cbConvsTable"></div>
            </div>

            <!-- Tab 2: Unanswered Questions -->
            <div class="tab-pane fade" id="cbUnansweredPane" role="tabpanel">
                <p class="text-muted small mb-3">Customer questions where the bot couldn't find a confident match. Convert them into FAQs with one click to continuously train the assistant.</p>
                <div class="overflow-x-auto" id="cbUnansweredTable"></div>
            </div>

            <!-- Tab 3: FAQs -->
            <div class="tab-pane fade" id="cbFaqsPane" role="tabpanel">
                <div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
                    <input type="text" id="cbFaqSearch" class="form-control" style="max-width: 380px;" placeholder="Search FAQs by question, answer, or keywords...">
                    <button type="button" class="btn btn-primary btn-sm" onclick="openFaqModal()">
                        <i class="bi bi-plus-lg me-1"></i> New FAQ
                    </button>
                </div>
                <div class="overflow-x-auto" id="cbFaqsTable"></div>
            </div>

            <!-- Tab 4: Knowledge Base Documents -->
            <div class="tab-pane fade" id="cbDocsPane" role="tabpanel">
                <div class="row g-4">
                    <div class="col-lg-5">
                        <div class="p-4 border rounded-lg bg-gray-50">
                            <h5 class="fw-bold mb-3">Upload Knowledge Base Document</h5>
                            <form id="cbDocUploadForm" enctype="multipart/form-data" class="space-y-3">
                                <div>
                                    <label class="form-label fw-semibold small">Document Title *</label>
                                    <input type="text" name="title" id="cb_doc_title" class="form-control" placeholder="e.g., Installation &amp; Warranty Guide" required>
                                </div>
                                <div>
                                    <label class="form-label fw-semibold small">Upload File (.txt, .md, .csv, .json, .html, .pdf)</label>
                                    <input type="file" name="kb_file" id="cb_doc_file" class="form-control" accept=".txt,.md,.csv,.json,.html,.htm,.pdf">
                                </div>
                                <div>
                                    <label class="form-label fw-semibold small">Or Paste Knowledge Text Directly</label>
                                    <textarea name="manual_text" id="cb_doc_text" rows="4" class="form-control" placeholder="Paste product specs, warranty rules, installation instructions..."></textarea>
                                </div>
                                <button type="submit" id="cbDocSubmitBtn" class="btn btn-primary w-100">
                                    <i class="bi bi-upload me-1"></i> Save to Knowledge Base
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="overflow-x-auto" id="cbDocsTable"></div>
                    </div>
                </div>
            </div>

            <!-- Tab 5: Analytics & Frequent Questions -->
            <div class="tab-pane fade" id="cbAnalyticsPane" role="tabpanel">
                <div class="row g-4">
                    <div class="col-lg-7">
                        <h5 class="fw-bold mb-3">Frequently Asked Customer Questions</h5>
                        <div id="cbTopQuestionsList" class="list-group"></div>
                    </div>
                    <div class="col-lg-5">
                        <h5 class="fw-bold mb-3">Intent Distribution</h5>
                        <div id="cbIntentBreakdown" class="list-group"></div>
                    </div>
                </div>
            </div>

            <!-- Tab 6: AI Settings & System Instructions -->
            <div class="tab-pane fade" id="cbSettingsPane" role="tabpanel">
                <form id="cbSettingsForm" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Chatbot Status</label>
                        <div class="form-check form-switch mt-1">
                            <input class="form-check-input" type="checkbox" name="is_enabled" id="cb_is_enabled" value="1" checked>
                            <label class="form-check-label fw-semibold" for="cb_is_enabled">Enable AI Sales Chatbot on Website Frontend</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Assistant Display Name</label>
                        <input type="text" name="bot_name" id="cb_bot_name" class="form-control" placeholder="Neon AI Assistant">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Welcome Message</label>
                        <textarea name="welcome_message" id="cb_welcome_message" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">AI System Instructions (Persona &amp; Guardrails)</label>
                        <textarea name="system_instructions" id="cb_system_instructions" rows="4" class="form-control"></textarea>
                        <small class="text-muted">Guides tone, sales style, and response rules. Live products, prices, discounts &amp; policies are injected automatically.</small>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">AI Provider</label>
                        <select name="ai_provider" id="cb_ai_provider" class="form-select">
                            <option value="gemini">Google Gemini API</option>
                            <option value="openai">OpenAI Chat Completions API</option>
                            <option value="smart_fallback">Built-in Smart Engine (No External API Key)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">AI Model (Upgrade Anytime)</label>
                        <input type="text" name="ai_model" id="cb_ai_model" class="form-control" placeholder="gemini-2.5-flash or gpt-4o-mini">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Creativity / Temperature (0.0 – 1.0)</label>
                        <input type="number" step="0.05" min="0" max="1" name="temperature" id="cb_temperature" class="form-control" value="0.40">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Backend AI API Key <span id="cbKeyBadge" class="badge bg-secondary ms-1">Not Set</span></label>
                        <input type="password" name="api_key" id="cb_api_key" class="form-control" placeholder="Enter new API key to update (kept strictly on backend)">
                        <div class="form-check mt-1">
                            <input type="checkbox" class="form-check-input" name="clear_api_key" id="cb_clear_api_key" value="1">
                            <label class="form-check-label small text-muted" for="cb_clear_api_key">Clear saved DB API key (fall back to .env or built-in engine)</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">WhatsApp Number (with country code)</label>
                        <input type="text" name="whatsapp_number" id="cb_whatsapp_number" class="form-control" placeholder="919876543210">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">WhatsApp Pre-filled Message</label>
                        <input type="text" name="whatsapp_message" id="cb_whatsapp_message" class="form-control">
                    </div>
                    <div class="col-12 pt-2">
                        <button type="submit" id="cbSaveSettingsBtn" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Save Chatbot Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Transcript Modal -->
    <div id="cbTranscriptModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 wrapModal">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-3xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between p-4 border-b border-gray-200">
                <h4 class="fw-bold mb-0">Conversation Transcript</h4>
                <button type="button" data-close="cbTranscriptModal" class="btn btn-sm btn-light">✕</button>
            </div>
            <div class="p-4 space-y-3" id="cbTranscriptBody"></div>
        </div>
    </div>

    <!-- Add/Edit FAQ Modal -->
    <div id="cbFaqModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 wrapModal">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between p-4 border-b border-gray-200">
                <h4 class="fw-bold mb-0 head">Add FAQ</h4>
                <button type="button" data-close="cbFaqModal" class="btn btn-sm btn-light">✕</button>
            </div>
            <form id="cbFaqForm" class="p-4 space-y-3">
                <input type="hidden" name="itmId" id="cb_faq_id">
                <input type="hidden" name="unanswered_id" id="cb_faq_unanswered_id">
                <div>
                    <label class="form-label fw-semibold small">Question *</label>
                    <input type="text" name="question" id="cb_faq_question" class="form-control" required>
                </div>
                <div>
                    <label class="form-label fw-semibold small">Answer *</label>
                    <textarea name="answer" id="cb_faq_answer" rows="4" class="form-control" required></textarea>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Category</label>
                        <input type="text" name="category" id="cb_faq_category" class="form-control" value="General">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold small">Keywords (comma-separated)</label>
                        <input type="text" name="keywords" id="cb_faq_keywords" class="form-control" placeholder="warranty, install, power">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Sort Order</label>
                        <input type="number" name="sort_order" id="cb_faq_sort" class="form-control" value="0">
                    </div>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="is_active" id="cb_faq_active" value="1" checked class="form-check-input">
                    <label class="form-check-label small" for="cb_faq_active">Active in AI Knowledge Base</label>
                </div>
                <div class="d-flex justify-content-end gap-2 pt-3 border-t">
                    <button type="button" data-close="cbFaqModal" class="btn btn-light">Cancel</button>
                    <button type="submit" id="cbFaqSubmitBtn" class="btn btn-primary">Save FAQ</button>
                </div>
            </form>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('public/assets/js/chatbot_admin.js') ?>"></script>
<?= $this->endSection() ?>
