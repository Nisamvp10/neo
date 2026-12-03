<?= $this->extend('template/layout/main') ?>
<?= $this->section('content') ?>
    <!-- Titlebar -->
    <div class="flex items-center justify-between mb-4">
        <div class="col-lg-12">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-0">
                <div>
                    <h1 class="h3 mb-1"><?= $page ?? 'Exit Intent Pop-up' ?></h1>
                    <p class="text-muted small mb-0">Configure exit-intent offers, discount codes, trigger rules, and view captured leads.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= base_url('admin/exit-popup/leads-export') ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-download me-1"></i> Export Leads CSV
                    </a>
                    <a onclick="openExitPopupModal()" class="btn btn-primary cursor-pointer">
                        <i class="bi bi-plus-circle me-1"></i> Add Exit Pop-up
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-100">
                <div class="text-muted small fw-semibold text-uppercase">Active Campaigns</div>
                <div class="h3 fw-bold text-primary mb-0 mt-1" id="statActiveCount">0</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-100">
                <div class="text-muted small fw-semibold text-uppercase">Total Impressions</div>
                <div class="h3 fw-bold text-dark mb-0 mt-1" id="statImpressions">0</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-100">
                <div class="text-muted small fw-semibold text-uppercase">Captured Leads</div>
                <div class="h3 fw-bold text-success mb-0 mt-1" id="statTotalLeads">0</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-100">
                <div class="text-muted small fw-semibold text-uppercase">Conversion Rate</div>
                <div class="h3 fw-bold text-info mb-0 mt-1" id="statConvRate">0%</div>
            </div>
        </div>
    </div>

    <!-- Main Card with Tabs -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden p-4">
        <ul class="nav nav-tabs mb-4" id="exitPopupTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-semibold" id="campaigns-tab" data-bs-toggle="tab" data-bs-target="#campaignsPane" type="button" role="tab">
                    <i class="bi bi-window-stack me-1"></i> Pop-up Campaigns
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold" id="leads-tab" data-bs-toggle="tab" data-bs-target="#leadsPane" type="button" role="tab" onclick="loadExitPopupLeads()">
                    <i class="bi bi-people me-1"></i> Captured Leads
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- Tab 1: Campaigns -->
            <div class="tab-pane fade show active" id="campaignsPane" role="tabpanel">
                <div class="flex flex-col md:flex-row gap-4 mb-4">
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search text-gray-400">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.3-4.3"></path>
                            </svg>
                        </div>
                        <input type="text" id="searchExitPopupInput" placeholder="Search by title, badge, or coupon code..." class="pl-10 pr-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <div id="exitPopupTable"></div>
                </div>
            </div>

            <!-- Tab 2: Captured Leads -->
            <div class="tab-pane fade" id="leadsPane" role="tabpanel">
                <div class="flex flex-col md:flex-row gap-4 mb-4">
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search text-gray-400">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.3-4.3"></path>
                            </svg>
                        </div>
                        <input type="text" id="searchLeadsInput" placeholder="Search leads by email, phone, or coupon..." class="pl-10 pr-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <div id="exitPopupLeadsTable"></div>
                </div>
            </div>
        </div>
    </div>

    <?= view('modal/exitPopupModal', ['coupons' => $coupons ?? []]) ?>
    <?= view('modal/uploadGalleryModal') ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('public/assets/js/exit_popup_admin.js') ?>"></script>
<?= $this->endSection() ?>
