<?= $this->extend('template/layout/main') ?>
<?= $this->section('content') ?>
    <!-- Titlebar -->
    <div class="flex items-center justify-between mb-4">
        <div class="col-lg-12">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-0">
                <div>
                    <h1 class="h3 mb-1"><?= $page ?? 'Explore Products Management' ?></h1>
                    <p class="text-muted small mb-0">Manage homepage "Explore Our Products" category cards, images, destination links, order, and visibility.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= base_url() ?>#explore-our-products" target="_blank" rel="noopener" class="btn btn-outline-secondary">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Preview Section
                    </a>
                    <button type="button" onclick="openExploreProductModal()" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Add Category Card
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-100">
                <div class="text-muted small fw-semibold text-uppercase">Total Cards</div>
                <div class="h3 fw-bold text-dark mb-0 mt-1" id="exploreStatTotal">0</div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-100">
                <div class="text-muted small fw-semibold text-uppercase">Active on Homepage</div>
                <div class="h3 fw-bold text-success mb-0 mt-1" id="exploreStatActive">0</div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12">
            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-100">
                <div class="text-muted small fw-semibold text-uppercase">Inactive / Hidden</div>
                <div class="h3 fw-bold text-secondary mb-0 mt-1" id="exploreStatInactive">0</div>
            </div>
        </div>
    </div>

    <!-- Search, Filter & Listing Card -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden p-4">
        <div class="flex flex-col md:flex-row gap-3 mb-4">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search text-gray-400">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                </div>
                <input type="text" id="searchExploreProductsInput" placeholder="Search by title, description, alt text, or destination link..."
                    class="pl-10 pr-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
            </div>
            <div class="w-full md:w-52">
                <select id="filterExploreStatus" class="px-3 py-2 w-full border border-gray-300 rounded-lg bg-white">
                    <option value="all">All Statuses</option>
                    <option value="1">Active Only</option>
                    <option value="0">Inactive Only</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <div id="exploreProductsTable">
                <div class="text-center py-8 text-gray-500">Loading category cards...</div>
            </div>
        </div>
    </div>

    <?= view('modal/exploreProductModal', [
        'categories' => $categories ?? [],
        'products'   => $products ?? [],
    ]) ?>
    <?= view('modal/uploadGalleryModal') ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('public/assets/js/explore_products_admin.js') ?>"></script>
<?= $this->endSection() ?>
