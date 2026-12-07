<?= view('frontend/inc/header') ?>
<?php 
if (!function_exists('money_format_custom')) {
    helper('moneyformat');
}
$userInitial = !empty($userData->name) ? strtoupper(substr($userData->name, 0, 1)) : 'U';
$totalOrdersCount = !empty($orders) ? count($orders) : 0;
$deliveredOrdersCount = 0;
$pendingOrdersCount = 0;
if (!empty($orders)) {
    foreach ($orders as $ord) {
        $st = strtolower($ord['status'] ?? '');
        if ($st === 'delivered' || $st === 'completed') {
            $deliveredOrdersCount++;
        } elseif (in_array($st, ['pending', 'processing', 'confirmed', 'on-the-way', 'on the way'])) {
            $pendingOrdersCount++;
        }
    }
}
?>
   <main class="main-area fix">

<!-- 1. Hero Breadcrumb Section -->
<section class="kk-account-breadcrumb" style="">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <span class="kk-account-subtitle">Customer Portal</span>
                <h1 class="kk-account-title">My Account</h1>
                <ul class="kk-account-nav">
                    <li><a href="<?= base_url() ?>"><i class="fa fa-home"></i> Home</a></li>
                    <li><i class="fa fa-angle-right"></i></li>
                    <li class="active">My Account Dashboard</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- 2. Customer Dashboard Section -->
<section class="kk-dashboard-section">
    <div class="container">
        <div class="row">
            <!-- Left Sidebar Navigation -->
            <div class="col-lg-4 col-xl-3 mb-4 mb-lg-0">
                <div class="kk-dashboard-sidebar">
                    <!-- User Header Card -->
                    <div class="kk-sidebar-user-header">
                        <div class="kk-user-avatar">
                            <?= esc($userInitial) ?>
                        </div>
                        <h4 class="kk-user-name"><?= esc($userData->name ?? 'Valued Customer') ?></h4>
                        <p class="kk-user-email"><?= esc($userData->email ?? '') ?></p>
                        <span class="kk-user-badge"><i class="fa fa-shield"></i> Verified Customer</span>
                    </div>

                    <!-- Navigation Pills -->
                    <div class="nav flex-column kk-dashboard-menu" id="accountPillsTab" role="tablist">
                        <a class="nav-link active" 
                           id="tab-dashboard" 
                           data-toggle="pill" 
                           data-bs-toggle="pill" 
                           data-target="#pane-dashboard" 
                           data-bs-target="#pane-dashboard" 
                           href="#pane-dashboard" 
                           role="tab" 
                           aria-controls="pane-dashboard" 
                           aria-selected="true">
                            <i class="fa fa-th-large"></i> Dashboard
                        </a>

                        <a class="nav-link" 
                           id="tab-orders" 
                           data-toggle="pill" 
                           data-bs-toggle="pill" 
                           data-target="#pane-orders" 
                           data-bs-target="#pane-orders" 
                           href="#pane-orders" 
                           role="tab" 
                           aria-controls="pane-orders" 
                           aria-selected="false">
                            <i class="fa fa-shopping-bag"></i> Order History
                        </a>

                        <a class="nav-link" 
                           id="tab-settings" 
                           data-toggle="pill" 
                           data-bs-toggle="pill" 
                           data-target="#pane-settings" 
                           data-bs-target="#pane-settings" 
                           href="#pane-settings" 
                           role="tab" 
                           aria-controls="pane-settings" 
                           aria-selected="false">
                            <i class="fa fa-user-circle-o"></i> Account Details
                        </a>

                        <a class="nav-link" 
                           id="tab-password" 
                           data-toggle="pill" 
                           data-bs-toggle="pill" 
                           data-target="#pane-password" 
                           data-bs-target="#pane-password" 
                           href="#pane-password" 
                           role="tab" 
                           aria-controls="pane-password" 
                           aria-selected="false">
                            <i class="fa fa-key"></i> Change Password
                        </a>

                        <a href="<?= base_url('user-logout') ?>" class="nav-link logout-link">
                            <i class="fa fa-sign-out"></i> Log Out
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Main Content Area -->
            <div class="col-lg-8 col-xl-9">
                <div class="tab-content" id="accountPillsTabContent">
                    
                    <!-- TAB 1: Dashboard Overview -->
                    <div class="tab-pane fade show active" id="pane-dashboard" role="tabpanel" aria-labelledby="tab-dashboard">
                        
                        <!-- Welcome Header Card -->
                        <div class="kk-card">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                <div>
                                    <h3 class="kk-card-title mb-1">Welcome back, <?= esc($userData->name ?? 'Friend') ?>!</h3>
                                    <p class="text-muted mb-0" style="font-size: 14px;">
                                        Manage your recent orders, review delivery addresses, and keep your contact details updated.
                                    </p>
                                </div>
                                <div>
                                    <a href="<?= base_url('products') ?>" class="kk-view-order-btn" style="background: var(--kk-primary); color: #fff; border-color: var(--kk-primary);">
                                        <i class="fa fa-shopping-cart"></i> Browse Remedies
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- 3 Stat Counter Cards -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-4 col-sm-6">
                                <div class="kk-stat-card">
                                    <div class="kk-stat-icon">
                                        <i class="fa fa-shopping-basket"></i>
                                    </div>
                                    <div class="kk-stat-info">
                                        <h3><?= $totalOrdersCount ?></h3>
                                        <p>Total Orders</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="kk-stat-card">
                                    <div class="kk-stat-icon" style="color: #2e7d32; background: #e8f5e9;">
                                        <i class="fa fa-check-circle"></i>
                                    </div>
                                    <div class="kk-stat-info">
                                        <h3><?= $deliveredOrdersCount ?></h3>
                                        <p>Delivered</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="kk-stat-card">
                                    <div class="kk-stat-icon" style="color: #f57f17; background: #fff8e1;">
                                        <i class="fa fa-truck"></i>
                                    </div>
                                    <div class="kk-stat-info">
                                        <h3><?= $pendingOrdersCount ?></h3>
                                        <p>In Progress</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2-Panel Row: Profile Summary & Default Delivery Address -->
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <div class="kk-info-panel">
                                    <h5>
                                        <span><i class="fa fa-user-o me-2 text-muted"></i> Profile Information</span>
                                        <a href="#pane-settings" data-switch-tab="#tab-settings" class="small">Edit <i class="fa fa-pencil ms-1"></i></a>
                                    </h5>
                                    <p><strong>Name:</strong> <?= esc($userData->name ?? 'N/A') ?></p>
                                    <p><strong>Email:</strong> <?= esc($userData->email ?? 'N/A') ?></p>
                                    <p><strong>Phone:</strong> <?= !empty($userData->phone) ? esc($userData->phone) : '<span class="text-muted">Not added yet</span>' ?></p>
                                    <p class="mb-0"><small class="text-muted">Member since your first <?=getappdata('name');?> order.</small></p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="kk-info-panel">
                                    <h5>
                                        <span><i class="fa fa-map-marker me-2 text-muted"></i> Default Delivery Address</span>
                                    </h5>
                                    <?php if (!empty($defaultSHippingAddress)): ?>
                                        <p><strong><?= esc($defaultSHippingAddress->full_name ?? $userData->name) ?></strong></p>
                                        <p><?= esc($defaultSHippingAddress->address_line1 ?? '') ?></p>
                                        <?php if (!empty($defaultSHippingAddress->city) || !empty($defaultSHippingAddress->state)): ?>
                                            <p><?= esc($defaultSHippingAddress->city ?? '') ?><?= !empty($defaultSHippingAddress->state) ? ', ' . esc($defaultSHippingAddress->state) : '' ?> <?= esc($defaultSHippingAddress->pincode ?? $defaultSHippingAddress->zip ?? '') ?></p>
                                        <?php endif; ?>
                                        <p class="mb-0"><strong>Phone:</strong> <?= esc($defaultSHippingAddress->phone ?? $userData->phone ?? '') ?></p>
                                    <?php else: ?>
                                        <p class="text-muted mb-2">No default shipping address saved yet.</p>
                                        <p class="small text-muted mb-0">Your shipping address will be saved securely upon checkout.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Orders Card -->
                        <div class="kk-card mb-0">
                            <div class="kk-card-header">
                                <h3 class="kk-card-title">Recent Order History</h3>
                                <?php if (!empty($recentOrders)): ?>
                                    <a href="#pane-orders" data-switch-tab="#tab-orders" class="kk-card-header-btn">
                                        View All Orders <i class="fa fa-arrow-right ms-1"></i>
                                    </a>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($recentOrders)): ?>
                                <div class="kk-table-responsive">
                                    <table class="kk-orders-table">
                                        <thead>
                                            <tr>
                                                <th>Order ID</th>
                                                <th>Date</th>
                                                <th>Total Amount</th>
                                                <th>Status</th>
                                                <th style="text-align: right;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recentOrders as $order): 
                                                $orderNum = esc($order['order_number'] ?? '');
                                                $status = strtolower($order['status'] ?? 'pending');
                                                $statusClass = 'status-processing';
                                                if ($status === 'delivered' || $status === 'completed') {
                                                    $statusClass = 'status-delivered';
                                                } elseif ($status === 'confirmed' || $status === 'on-the-way' || $status === 'on the way') {
                                                    $statusClass = 'status-on-the-way';
                                                } elseif ($status === 'cancelled') {
                                                    $statusClass = 'status-cancelled';
                                                }
                                                $amountFormatted = function_exists('money_format_custom') 
                                                    ? money_format_custom($order['total_amount']) 
                                                    : '₹' . number_format((float)$order['total_amount'], 2);
                                                $itemCount = (int)($order['total_items'] ?? 1);
                                            ?>
                                            <tr>
                                                <td>
                                                    <a href="<?= base_url('order-details?order=' . $orderNum) ?>" class="kk-order-id">
                                                        #<?= $orderNum ?>
                                                    </a>
                                                </td>
                                                <td>
                                                    <span class="kk-order-date">
                                                        <?= date('d M Y', strtotime($order['created_at'])) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="kk-order-total"><?= $amountFormatted ?></span>
                                                    <span class="kk-order-items-count"><?= $itemCount . ($itemCount > 1 ? ' items' : ' item') ?></span>
                                                </td>
                                                <td>
                                                    <span class="kk-status-pill <?= $statusClass ?>">
                                                        <i class="fa fa-circle" style="font-size: 7px;"></i> <?= strtoupper($order['status'] ?? 'PENDING') ?>
                                                    </span>
                                                </td>
                                                <td style="text-align: right;">
                                                    <a href="<?= base_url('order-details?order=' . $orderNum) ?>" class="kk-view-order-btn">
                                                        <i class="fa fa-eye"></i> Details
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="kk-empty-state">
                                    <div class="kk-empty-icon">
                                        <i class="fa fa-shopping-bag"></i>
                                    </div>
                                    <h4>No Orders Found</h4>
                                    <p>You haven't placed any wellness orders yet. Start exploring our authentic remedies today.</p>
                                    <a href="<?= base_url('products') ?>" class="kk-btn-save">
                                        <i class="fa fa-leaf"></i> Explore <?=getappdata('name');?> Store
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>

                    </div>

                    <!-- TAB 2: Complete Order History -->
                    <div class="tab-pane fade" id="pane-orders" role="tabpanel" aria-labelledby="tab-orders">
                        <div class="kk-card mb-0">
                            <div class="kk-card-header">
                                <div>
                                    <h3 class="kk-card-title mb-1">Your Order History</h3>
                                    <p class="text-muted small mb-0">Track real-time shipment updates, check invoice summaries, and review ordered items.</p>
                                </div>
                            </div>

                            <?php if (!empty($orders)): ?>
                                <div class="kk-table-responsive">
                                    <table class="kk-orders-table">
                                        <thead>
                                            <tr>
                                                <th>Order ID</th>
                                                <th>Date</th>
                                                <th>Total Paid</th>
                                                <th>Status</th>
                                                <th style="text-align: right;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($orders as $order): 
                                                $orderNum = esc($order['order_number'] ?? '');
                                                $status = strtolower($order['status'] ?? 'pending');
                                                $statusClass = 'status-processing';
                                                if ($status === 'delivered' || $status === 'completed') {
                                                    $statusClass = 'status-delivered';
                                                } elseif ($status === 'confirmed' || $status === 'on-the-way' || $status === 'on the way') {
                                                    $statusClass = 'status-on-the-way';
                                                } elseif ($status === 'cancelled') {
                                                    $statusClass = 'status-cancelled';
                                                }
                                                $amountFormatted = function_exists('money_format_custom') 
                                                    ? money_format_custom($order['total_amount']) 
                                                    : '₹' . number_format((float)$order['total_amount'], 2);
                                                $itemCount = (int)($order['total_items'] ?? 1);
                                            ?>
                                            <tr>
                                                <td>
                                                    <a href="<?= base_url('order-details?order=' . $orderNum) ?>" class="kk-order-id">
                                                        #<?= $orderNum ?>
                                                    </a>
                                                </td>
                                                <td>
                                                    <span class="kk-order-date">
                                                        <?= date('d M Y', strtotime($order['created_at'])) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="kk-order-total"><?= $amountFormatted ?></span>
                                                    <span class="kk-order-items-count"><?= $itemCount . ($itemCount > 1 ? ' items' : ' item') ?></span>
                                                </td>
                                                <td>
                                                    <span class="kk-status-pill <?= $statusClass ?>">
                                                        <i class="fa fa-circle" style="font-size: 7px;"></i> <?= strtoupper($order['status'] ?? 'PENDING') ?>
                                                    </span>
                                                </td>
                                                <td style="text-align: right;">
                                                    <div class="kk-action-group">
                                                        <a href="<?= base_url('order-details?order=' . $orderNum) ?>" class="kk-view-order-btn">
                                                            <i class="fa fa-truck"></i> Track Order
                                                        </a>
                                                        <a href="<?= base_url('invoice/' . rawurlencode($order['order_number'] ?? '')) ?>"
                                                           target="_blank"
                                                           rel="noopener noreferrer"
                                                           class="kk-view-order-btn kk-invoice-btn"
                                                           title="Preview &amp; Download Invoice">
                                                            <i class="fa-solid fa-file-invoice"></i> Download Invoice
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="kk-empty-state">
                                    <div class="kk-empty-icon">
                                        <i class="fa fa-shopping-basket"></i>
                                    </div>
                                    <h4>No Orders Found</h4>
                                    <p>You haven't placed any orders yet. Discover our 400-year Ayurvedic healing formulations.</p>
                                    <a href="<?= base_url('products') ?>" class="kk-btn-save">
                                        <i class="fa fa-shopping-cart"></i> Browse Products
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- TAB 3: Account Settings / Personal Details -->
                    <div class="tab-pane fade" id="pane-settings" role="tabpanel" aria-labelledby="tab-settings">
                        <div class="kk-card mb-0">
                            <div class="kk-card-header">
                                <div>
                                    <h3 class="kk-card-title mb-1">Personal Details</h3>
                                    <p class="text-muted small mb-0">Update your account name and phone number for shipping communications.</p>
                                </div>
                            </div>

                            <form id="accountUpdateForm" method="POST" novalidate>
                                <?= csrf_field() ?>
                                <input type="hidden" name="userId" value="<?= esc($userData->id ?? '') ?>">

                                <div class="row g-3">
                                    <!-- Full Name -->
                                    <div class="col-md-6 col-12">
                                        <label for="acc_name" class="kk-form-label">Full Name <span class="req">*</span></label>
                                        <div class="kk-input-group">
                                            <input type="text" 
                                                   id="name" 
                                                   name="name" 
                                                   value="<?= esc($userData->name ?? '') ?>" 
                                                   class="kk-form-input" 
                                                   placeholder="Enter your full name" 
                                                   required>
                                            <i class="fa fa-user input-icon"></i>
                                        </div>
                                        <div class="invalid-feedback d-block text-danger small mt-1" id="nameError"></div>
                                    </div>

                                    <!-- Phone Number -->
                                    <div class="col-md-6 col-12">
                                        <label for="acc_phone" class="kk-form-label">Phone Number (10 digits) <span class="req">*</span></label>
                                        <div class="kk-input-group">
                                            <input type="tel" 
                                                   id="phone" 
                                                   name="phone" 
                                                   value="<?= esc($userData->phone ?? '') ?>" 
                                                   class="kk-form-input" 
                                                   placeholder="10-digit mobile number" 
                                                   maxlength="10" 
                                                   required>
                                            <i class="fa fa-phone input-icon"></i>
                                        </div>
                                        <div class="invalid-feedback d-block text-danger small mt-1" id="phoneError"></div>
                                    </div>

                                    <!-- Email Address (Read-only) -->
                                    <div class="col-12">
                                        <label for="acc_email" class="kk-form-label">Email Address (Registered)</label>
                                        <div class="kk-input-group">
                                            <input type="email" 
                                                   id="email" 
                                                   name="email" 
                                                   value="<?= esc($userData->email ?? '') ?>" 
                                                   class="kk-form-input" 
                                                   readonly>
                                            <i class="fa fa-lock input-icon"></i>
                                        </div>
                                        <small class="text-muted mt-1 d-block">Email address is permanently tied to your customer account login.</small>
                                        <div class="invalid-feedback d-block text-danger small mt-1" id="emailError"></div>
                                    </div>

                                    <div class="col-12 mt-4">
                                        <button type="submit" id="saveAccountBtn" class="kk-btn-save">
                                            <i class="fa fa-check"></i>
                                            <span class="btn-text">Save Changes</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- TAB 4: Change Password -->
                    <div class="tab-pane fade" id="pane-password" role="tabpanel" aria-labelledby="tab-password">
                        <div class="kk-card mb-0">
                            <div class="kk-card-header">
                                <div>
                                    <h3 class="kk-card-title mb-1">Security &amp; Password</h3>
                                    <p class="text-muted small mb-0">Choose a secure password with at least 6 characters to protect your account.</p>
                                </div>
                            </div>

                            <form id="changePasswordForm" method="POST" novalidate>
                                <?= csrf_field() ?>

                                <div class="row g-3">
                                    <!-- Current Password -->
                                    <div class="col-md-6 col-12">
                                        <label for="currentPassword" class="kk-form-label">Current Password <span class="req">*</span></label>
                                        <div class="kk-input-group">
                                            <input type="password" 
                                                   id="currentPassword" 
                                                   name="currentPassword" 
                                                   class="kk-form-input" 
                                                   placeholder="••••••••" 
                                                   required>
                                            <i class="fa fa-key input-icon"></i>
                                            <button type="button" class="toggle-password toggle-password-btn" data-target="currentPassword" title="Show/Hide Password">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                        </div>
                                        <div class="invalid-feedback d-block text-danger small mt-1" id="currentPasswordError"></div>
                                    </div>

                                    <div class="col-12 d-none d-md-block"></div>

                                    <!-- New Password -->
                                    <div class="col-md-6 col-12">
                                        <label for="newPassword" class="kk-form-label">New Password <span class="req">*</span></label>
                                        <div class="kk-input-group">
                                            <input type="password" 
                                                   id="newPassword" 
                                                   name="newPassword" 
                                                   class="kk-form-input" 
                                                   placeholder="At least 6 characters" 
                                                   required>
                                            <i class="fa fa-lock input-icon"></i>
                                            <button type="button" class="toggle-password toggle-password-btn" data-target="newPassword" title="Show/Hide Password">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                        </div>
                                        <div class="invalid-feedback d-block text-danger small mt-1" id="newPasswordError"></div>
                                    </div>

                                    <!-- Confirm Password -->
                                    <div class="col-md-6 col-12">
                                        <label for="confirmPassword" class="kk-form-label">Confirm New Password <span class="req">*</span></label>
                                        <div class="kk-input-group">
                                            <input type="password" 
                                                   id="confirmPassword" 
                                                   name="confirmPassword" 
                                                   class="kk-form-input" 
                                                   placeholder="Confirm new password" 
                                                   required>
                                            <i class="fa fa-lock input-icon"></i>
                                            <button type="button" class="toggle-password toggle-password-btn" data-target="confirmPassword" title="Show/Hide Password">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                        </div>
                                        <div class="invalid-feedback d-block text-danger small mt-1" id="confirmPasswordError"></div>
                                    </div>

                                    <div class="col-12 mt-4">
                                        <button type="submit" id="changePasswordBtn" class="kk-btn-save">
                                            <i class="fa fa-shield"></i>
                                            <span class="btn-text">Update Password</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
                            </main>
<?= view('frontend/inc/footerLink') ?>
<script>
$(document).ready(function () {
    // Ensure dark header background on account subpage
    try {
        $('body').addClass('account-page');
        $('header').css('background', '#000000');
    } catch (e) {}

    // Infallible Tab switching support across Bootstrap versions
    $('.kk-dashboard-menu .nav-link:not(.logout-link)').on('click', function (e) {
        e.preventDefault();
        var target = $(this).attr('data-target') || $(this).attr('data-bs-target') || $(this).attr('href');
        if (target) {
            $('.kk-dashboard-menu .nav-link').removeClass('active');
            $(this).addClass('active');
            $('.tab-pane').removeClass('show active');
            $(target).addClass('show active');
        }
    });

    // Cross-tab shortcuts (e.g. from Dashboard cards)
    $('[data-switch-tab]').on('click', function(e) {
        e.preventDefault();
        var targetTabSelector = $(this).attr('data-switch-tab');
        if (targetTabSelector) {
            $(targetTabSelector).trigger('click');
            $('html, body').animate({
                scrollTop: $('.kk-dashboard-section').offset().top - 90
            }, 300);
        }
    });

    // Support direct navigation back to Order History tab via #orders hash
    if (window.location.hash === '#orders' || window.location.hash === '#pane-orders') {
        $('#tab-orders').trigger('click');
    }

    // Password visibility toggle
    $('.toggle-password-btn').on('click', function() {
        var targetId = $(this).data('target');
        var $input = $('#' + targetId);
        var $icon = $(this).find('i');
        if ($input.attr('type') === 'password') {
            $input.attr('type', 'text');
            $icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            $input.attr('type', 'password');
            $icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    // Account Details Update Form
    $(document).on('submit', '#accountUpdateForm', function (e) {
        e.preventDefault();
        var $btn = $('#saveAccountBtn');
        var originalBtnHtml = $btn.html();

        $btn.prop('disabled', true).find('.btn-text').html('<i class="fa fa-spinner fa-spin"></i> Saving...');
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        const formData = new FormData(this);

        $.ajax({
            url: "<?= base_url('account-update') ?>",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (response) {
                $btn.prop('disabled', false).html(originalBtnHtml);

                if (response && response.success) {
                    if (typeof toastr !== 'undefined') {
                        toastr.success(response.message || 'Personal details updated successfully!');
                    } else {
                        alert(response.message || 'Personal details updated successfully!');
                    }
                    // Update user name on sidebar
                    var updatedName = $.trim($('#name').val());
                    if (updatedName) {
                        $('.kk-user-name').text(updatedName);
                        $('.kk-user-avatar').text(updatedName.charAt(0).toUpperCase());
                    }
                } else {
                    if (response && response.errors) {
                        $.each(response.errors, function (field, msg) {
                            $('#' + field).addClass('is-invalid');
                            $('#' + field + 'Error').text(msg.replaceAll('_', ' '));
                        });
                    }
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Please check the form inputs.');
                    }
                }
            },
            error: function () {
                $btn.prop('disabled', false).html(originalBtnHtml);
                if (typeof toastr !== 'undefined') {
                    toastr.error('Failed to update details. Please try again later.');
                }
            }
        });
    });

    // Change Password Form
    $(document).on('submit', '#changePasswordForm', function (e) {
        e.preventDefault();
        var $btn = $('#changePasswordBtn');
        var originalBtnHtml = $btn.html();

        $btn.prop('disabled', true).find('.btn-text').html('<i class="fa fa-spinner fa-spin"></i> Updating...');
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        const formData = new FormData(this);

        $.ajax({
            url: "<?= base_url('change-password') ?>",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (response) {
                $btn.prop('disabled', false).html(originalBtnHtml);

                if (response && response.success) {
                    if (typeof toastr !== 'undefined') {
                        toastr.success(response.message || 'Password changed successfully!');
                    } else {
                        alert(response.message || 'Password changed successfully!');
                    }
                    $('#changePasswordForm')[0].reset();
                } else {
                    if (response && response.errors) {
                        $.each(response.errors, function (field, msg) {
                            $('#' + field).addClass('is-invalid');
                            $('#' + field + 'Error').text(msg.replaceAll('_', ' '));
                        });
                    }
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Please resolve the errors with your password.');
                    }
                }
            },
            error: function () {
                $btn.prop('disabled', false).html(originalBtnHtml);
                if (typeof toastr !== 'undefined') {
                    toastr.error('An unexpected error occurred. Please try again.');
                }
            }
        });
    });
});
</script>
<style>
    .kk-action-group {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }
    .kk-invoice-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }
    @media (max-width: 575px) {
        .kk-action-group {
            justify-content: flex-start;
        }
    }
</style>
