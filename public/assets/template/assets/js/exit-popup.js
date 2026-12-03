/**
 * Exit Intent Pop-up Frontend Controller
 * Non-intrusive, respects cooldowns & page rules, supports Day & Dark modes.
 */
(function () {
    'use strict';

    var STORAGE_PREFIX = 'neo_exit_popup_seen_';
    var hasShown = false;
    var popupConfig = null;
    var pageReady = false;

    function getSiteUrl() {
        if (window.App && typeof window.App.getSiteurl === 'function') {
            var url = window.App.getSiteurl();
            return url.endsWith('/') ? url : url + '/';
        }
        return '/';
    }

    function normalizePath(urlStr) {
        try {
            var u = new URL(urlStr, window.location.origin);
            return u.pathname.replace(/\/+$/, '') || '/';
        } catch (e) {
            return window.location.pathname.replace(/\/+$/, '') || '/';
        }
    }

    function shouldDisplayOnCurrentPage(showOn) {
        var path = window.location.pathname.toLowerCase();
        var blockedAuthPaths = ['/admin', '/login', '/register', '/forgot-password', '/otp-verification', '/reset-password'];
        for (var i = 0; i < blockedAuthPaths.length; i++) {
            if (path.indexOf(blockedAuthPaths[i]) !== -1) {
                return false;
            }
        }

        if (showOn === 'home_only') {
            var currentNorm = normalizePath(window.location.href);
            var siteNorm = normalizePath(getSiteUrl());
            return currentNorm === siteNorm || currentNorm === siteNorm + '/index';
        }

        if (showOn === 'exclude_checkout') {
            var skip = ['/cart', '/checkout', '/order-success'];
            for (var j = 0; j < skip.length; j++) {
                if (path.indexOf(skip[j]) !== -1) {
                    return false;
                }
            }
        }

        return true;
    }

    function isOnCooldown(popup) {
        var key = STORAGE_PREFIX + popup.id;
        try {
            if (popup.cooldown_days <= 0) {
                return sessionStorage.getItem(key) === '1';
            }
            var raw = localStorage.getItem(key);
            if (!raw) return false;
            var expiresAt = parseInt(raw, 10);
            if (!isNaN(expiresAt) && Date.now() < expiresAt) {
                return true;
            }
            localStorage.removeItem(key);
        } catch (e) { }
        return false;
    }

    function markSeen(popup) {
        var key = STORAGE_PREFIX + popup.id;
        try {
            if (popup.cooldown_days <= 0) {
                sessionStorage.setItem(key, '1');
            } else {
                var expiresAt = Date.now() + popup.cooldown_days * 24 * 60 * 60 * 1000;
                localStorage.setItem(key, String(expiresAt));
            }
        } catch (e) { }
    }

    function trackEvent(popupId, type) {
        try {
            fetch(getSiteUrl() + 'exit-popup/track', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ popup_id: popupId, type: type })
            }).catch(function () { });
        } catch (e) { }
    }

    function escapeHtml(text) {
        var div = document.createElement('div');
        div.textContent = text || '';
        return div.innerHTML;
    }

    function formatTitle(title, highlight) {
        var safeTitle = escapeHtml(title);
        if (!highlight) return safeTitle;
        var safeHighlight = escapeHtml(highlight);
        var regex = new RegExp('(' + safeHighlight.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'i');
        return safeTitle.replace(regex, '<span class="neo-exit-highlight">$1</span>');
    }

    function renderPopup(popup) {
        var overlay = document.getElementById('neoExitPopupOverlay');
        if (!overlay) return;

        var grid = document.getElementById('neoExitGrid');
        var mediaWrap = document.getElementById('neoExitMediaWrap');
        var imgEl = document.getElementById('neoExitImage');
        var badgeEl = document.getElementById('neoExitBadge');
        var badgeTextEl = document.getElementById('neoExitBadgeText');
        var titleEl = document.getElementById('neoExitTitle');
        var descEl = document.getElementById('neoExitDesc');

        var leadForm = document.getElementById('neoExitLeadForm');
        var submitLabel = document.getElementById('neoExitSubmitLabel');
        var offerBox = document.getElementById('neoExitOfferBox');
        var couponWrap = document.getElementById('neoExitCouponWrap');
        var couponCodeEl = document.getElementById('neoExitCouponCode');
        var ctaBtn = document.getElementById('neoExitCtaBtn');
        var ctaLabel = document.getElementById('neoExitCtaLabel');

        if (popup.image_url) {
            imgEl.src = popup.image_url;
            mediaWrap.style.display = 'block';
            grid.classList.add('has-media');
        } else {
            mediaWrap.style.display = 'none';
            grid.classList.remove('has-media');
        }

        if (popup.badge_text) {
            badgeTextEl.textContent = popup.badge_text;
            badgeEl.style.display = 'inline-flex';
        } else {
            badgeEl.style.display = 'none';
        }

        titleEl.innerHTML = formatTitle(popup.title, popup.highlight_text);
        descEl.textContent = popup.description || '';
        descEl.style.display = popup.description ? 'block' : 'none';

        ctaBtn.href = popup.cta_url || getSiteUrl();
        ctaLabel.textContent = popup.cta_text || 'Shop Now';

        if (popup.coupon_code) {
            couponCodeEl.textContent = popup.coupon_code;
            couponWrap.style.display = 'block';
        } else {
            couponWrap.style.display = 'none';
        }

        if (popup.collect_email) {
            submitLabel.textContent = popup.cta_text || 'Unlock My Discount';
            leadForm.style.display = 'block';
            offerBox.style.display = 'none';
        } else {
            leadForm.style.display = 'none';
            offerBox.style.display = 'block';
        }
    }

    function openPopup() {
        if (hasShown || !popupConfig) return;
        if (isOnCooldown(popupConfig)) return;

        var overlay = document.getElementById('neoExitPopupOverlay');
        if (!overlay) return;

        hasShown = true;
        renderPopup(popupConfig);
        overlay.classList.add('is-open');
        overlay.setAttribute('aria-hidden', 'false');
        markSeen(popupConfig);
        trackEvent(popupConfig.id, 'impression');
    }

    function closePopup() {
        var overlay = document.getElementById('neoExitPopupOverlay');
        if (!overlay) return;
        overlay.classList.remove('is-open');
        overlay.setAttribute('aria-hidden', 'true');
        if (popupConfig) {
            markSeen(popupConfig);
        }
    }

    function copyCoupon(code, btn) {
        if (!code) return;
        var span = btn ? btn.querySelector('span') : null;
        var done = function () {
            if (span) span.textContent = 'Copied!';
            if (window.toastr) {
                window.toastr.success('Coupon code ' + code + ' copied!');
            }
            setTimeout(function () {
                if (span) span.textContent = 'Copy';
            }, 2500);
        };

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(code).then(done).catch(function () {
                fallbackCopy(code);
                done();
            });
        } else {
            fallbackCopy(code);
            done();
        }
    }

    function fallbackCopy(text) {
        var ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); } catch (e) { }
        document.body.removeChild(ta);
    }

    function bindEvents(popup) {
        var overlay = document.getElementById('neoExitPopupOverlay');
        var closeBtn = document.getElementById('neoExitCloseBtn');
        var dismissBtn = document.getElementById('neoExitDismissBtn');
        var leadForm = document.getElementById('neoExitLeadForm');
        var copyBtn = document.getElementById('neoExitCopyBtn');
        var ctaBtn = document.getElementById('neoExitCtaBtn');

        if (closeBtn) closeBtn.addEventListener('click', closePopup);
        if (dismissBtn) dismissBtn.addEventListener('click', closePopup);

        if (overlay) {
            overlay.addEventListener('click', function (e) {
                if (e.target === overlay) {
                    closePopup();
                }
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && overlay && overlay.classList.contains('is-open')) {
                closePopup();
            }
        });

        if (copyBtn) {
            copyBtn.addEventListener('click', function () {
                var code = document.getElementById('neoExitCouponCode').textContent;
                copyCoupon(code, copyBtn);
                if (!popup.collect_email) {
                    trackEvent(popup.id, 'conversion');
                }
            });
        }

        if (ctaBtn) {
            ctaBtn.addEventListener('click', function () {
                if (!popup.collect_email) {
                    trackEvent(popup.id, 'conversion');
                }
            });
        }

        if (leadForm) {
            leadForm.addEventListener('submit', function (e) {
                e.preventDefault();
                var emailInput = document.getElementById('neoExitEmail');
                var phoneInput = document.getElementById('neoExitPhone');
                var errBox = document.getElementById('neoExitFormError');
                var submitBtn = document.getElementById('neoExitSubmitBtn');

                var email = emailInput ? emailInput.value.trim() : '';
                var phone = phoneInput ? phoneInput.value.trim() : '';

                errBox.style.display = 'none';
                errBox.textContent = '';

                if (!email && !phone) {
                    errBox.textContent = 'Please enter your email address or phone number.';
                    errBox.style.display = 'block';
                    return;
                }

                submitBtn.disabled = true;

                fetch(getSiteUrl() + 'exit-popup/submit', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        popup_id: popup.id,
                        email: email,
                        phone: phone,
                        page_url: window.location.href
                    })
                })
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        submitBtn.disabled = false;
                        if (res.success) {
                            leadForm.style.display = 'none';
                            document.getElementById('neoExitOfferBox').style.display = 'block';
                            if (res.coupon_code) {
                                document.getElementById('neoExitCouponCode').textContent = res.coupon_code;
                                document.getElementById('neoExitCouponWrap').style.display = 'block';
                                copyCoupon(res.coupon_code, copyBtn);
                            }
                            if (window.toastr) {
                                window.toastr.success(res.message || 'Offer unlocked!');
                            }
                        } else {
                            errBox.textContent = res.message || 'Unable to submit. Please try again.';
                            errBox.style.display = 'block';
                        }
                    })
                    .catch(function () {
                        submitBtn.disabled = false;
                        errBox.textContent = 'Something went wrong. Please try again.';
                        errBox.style.display = 'block';
                    });
            });
        }

        // Wait 2 seconds before arming exit triggers so initial load mouse position doesn't misfire
        setTimeout(function () {
            pageReady = true;
        }, 1000);

        if (popup.trigger_mouse_leave) {
            document.addEventListener('mouseout', function (e) {
                if (!pageReady || hasShown) return;
                var from = e.relatedTarget || e.toElement;
                if (!from && e.clientY <= 12) {
                    openPopup();
                }
            });
        }

        if (popup.inactivity_seconds > 0) {
            var inactivityTimer = null;
            var resetTimer = function () {
                if (hasShown) return;
                clearTimeout(inactivityTimer);
                inactivityTimer = setTimeout(function () {
                    openPopup();
                }, popup.inactivity_seconds * 1000);
            };
            ['mousemove', 'keydown', 'scroll', 'touchstart'].forEach(function (evt) {
                document.addEventListener(evt, resetTimer, { passive: true });
            });
            resetTimer();
        }
    }

    function init() {
        if (!document.getElementById('neoExitPopupOverlay')) return;

        fetch(getSiteUrl() + 'exit-popup/config', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (!res || !res.active || !res.popup) return;
                var popup = res.popup;
                if (!shouldDisplayOnCurrentPage(popup.show_on)) return;
                if (isOnCooldown(popup)) return;

                popupConfig = popup;
                bindEvents(popup);

                setTimeout(function () {
                    openPopup();
                }, 20000);
            })
            .catch(function () { });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Optional manual preview helper
    window.NeoExitPopup = {
        open: openPopup,
        close: closePopup
    };
})();
