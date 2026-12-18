<?= $this->extend('template/layout/main') ?>
<?= $this->section('content') ?>
    <!-- Dynamic @font-face rules injected by fonts_admin.js -->
    <style id="adminDynamicFontsStyle"></style>

    <!-- Titlebar -->
    <div class="flex items-center justify-between mb-4">
        <div class="col-lg-12">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-0">
                <div>
                    <h1 class="h3 mb-1"><?= esc($page ?? 'Fonts') ?></h1>
                    <p class="text-muted small mb-0">Upload custom typography files (.ttf, .otf, .woff, .woff2, .eot) and assign them to customized products in Product Management.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= base_url('admin/' . slugify(getappdata('product_management'))) ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-box-seam me-1"></i> Go to Product Management
                    </a>
                    <button type="button" onclick="openFontModal()" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Upload Font
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-100">
                <div class="text-muted small fw-semibold text-uppercase">Total Fonts</div>
                <div class="h3 fw-bold text-dark mb-0 mt-1" id="fontStatTotal">0</div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-100">
                <div class="text-muted small fw-semibold text-uppercase">Active in Products</div>
                <div class="h3 fw-bold text-success mb-0 mt-1" id="fontStatActive">0</div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12">
            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-100">
                <div class="text-muted small fw-semibold text-uppercase">With Uploaded Font File</div>
                <div class="h3 fw-bold text-primary mb-0 mt-1" id="fontStatWithFiles">0</div>
            </div>
        </div>
    </div>

    <!-- Fonts Listing -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden p-4">
        <div class="flex flex-col md:flex-row gap-3 mb-4">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search text-gray-400">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                </div>
                <input type="text" id="searchFontsInput" placeholder="Search fonts by name or file name..."
                    class="pl-10 pr-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
            </div>
            <div class="w-full md:w-52">
                <select id="filterFontStatus" class="px-3 py-2 w-full border border-gray-300 rounded-lg bg-white">
                    <option value="all">All Statuses</option>
                    <option value="1">Active Only</option>
                    <option value="0">Inactive Only</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <div id="fontsTableContainer">
                <div class="text-center py-8 text-gray-500">Loading fonts...</div>
            </div>
        </div>
    </div>

    <?= view('modal/fontModal') ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('public/assets/js/fonts_admin.js') ?>"></script>
<?= $this->endSection() ?>
