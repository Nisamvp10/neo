<!-- Exit Intent Pop-up Container -->
<div id="neoExitPopupOverlay" class="neo-exit-overlay" role="dialog" aria-modal="true" aria-labelledby="neoExitTitle" aria-hidden="true">
    <div class="neo-exit-modal" id="neoExitModal">
        <button type="button" class="neo-exit-close" id="neoExitCloseBtn" aria-label="Close popup">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="neo-exit-grid" id="neoExitGrid">
            <div class="neo-exit-media" id="neoExitMediaWrap" style="display: none;">
                <img src="" alt="Special Offer" id="neoExitImage">
            </div>

            <div class="neo-exit-body">
                <div class="neo-exit-badge" id="neoExitBadge" style="display: none;">
                    <i class="fa-solid fa-bolt"></i>
                    <span id="neoExitBadgeText"></span>
                </div>

                <h3 class="neo-exit-title" id="neoExitTitle"></h3>
                <p class="neo-exit-desc" id="neoExitDesc"></p>

                <!-- Lead Capture State -->
                <form id="neoExitLeadForm" class="neo-exit-form" style="display: none;" novalidate>
                    <div class="neo-exit-input-group">
                        <input type="email" id="neoExitEmail" name="email" class="neo-exit-input" placeholder="Enter your email address" autocomplete="email">
                    </div>
                    <div class="neo-exit-input-group">
                        <input type="tel" id="neoExitPhone" name="phone" class="neo-exit-input" placeholder="Phone / WhatsApp (optional)" autocomplete="tel">
                    </div>
                    <div class="neo-exit-error" id="neoExitFormError" style="display: none;"></div>
                    <button type="submit" class="neo-exit-submit-btn" id="neoExitSubmitBtn">
                        <span id="neoExitSubmitLabel">Unlock My Discount</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>

                <!-- Direct Offer / Unlocked State -->
                <div id="neoExitOfferBox" class="neo-exit-offer-box" style="display: none;">
                    <div class="neo-exit-coupon-wrap" id="neoExitCouponWrap" style="display: none;">
                        <span class="neo-exit-coupon-label">Use Coupon Code:</span>
                        <div class="neo-exit-coupon-row">
                            <code class="neo-exit-coupon-code" id="neoExitCouponCode"></code>
                            <button type="button" class="neo-exit-copy-btn" id="neoExitCopyBtn">
                                <i class="fa-regular fa-copy"></i> <span>Copy</span>
                            </button>
                        </div>
                    </div>

                    <a href="#" class="neo-exit-cta-btn" id="neoExitCtaBtn">
                        <span id="neoExitCtaLabel">Claim Offer</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <button type="button" class="neo-exit-dismiss-link" id="neoExitDismissBtn">
                    No thanks, I'll pass on this offer
                </button>
            </div>
        </div>
    </div>
</div>
