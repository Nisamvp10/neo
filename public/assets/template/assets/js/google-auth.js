/**
 * Google Sign-In Frontend Handler for Neon Stories login page
 */
(function () {
    'use strict';

    var container = document.getElementById('googleSignInContainer');
    if (!container) return;

    var clientId = container.getAttribute('data-client-id') || '';
    var endpointUrl = container.getAttribute('data-token-url') || '';
    var redirectUrl = container.getAttribute('data-redirect-url') || '';
    var redirectEnabled = container.getAttribute('data-redirect-enabled') === '1';

    var gisBtnWrap = document.getElementById('googleSignInBtn');
    var fallbackBtn = document.getElementById('googleFallbackBtn');
    var statusEl = document.getElementById('googleAuthStatus');
    var errorEl = document.getElementById('googleAuthError');

    function showError(msg) {
        if (errorEl) {
            errorEl.textContent = msg;
            errorEl.classList.remove('d-none');
        }
        if (window.toastr) {
            window.toastr.error(msg);
        }
    }

    function clearError() {
        if (errorEl) {
            errorEl.textContent = '';
            errorEl.classList.add('d-none');
        }
    }

    function setLoading(loading) {
        if (!statusEl) return;
        if (loading) {
            statusEl.classList.remove('d-none');
        } else {
            statusEl.classList.add('d-none');
        }
    }

    window.handleGoogleCredentialResponse = function (response) {
        if (!response || !response.credential) {
            showError('Google did not return a valid credential.');
            return;
        }

        clearError();
        setLoading(true);

        fetch(endpointUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ credential: response.credential })
        })
        .then(function (r) { return r.json(); })
        .then(function (res) {
            setLoading(false);
            if (res && res.success) {
                if (window.toastr) {
                    window.toastr.success(res.message || 'Signed in with Google!');
                }
                window.location.href = res.url || '/';
            } else {
                showError((res && res.message) ? res.message : 'Google Sign-In failed. Please try again.');
            }
        })
        .catch(function () {
            setLoading(false);
            showError('Network error while verifying Google Sign-In. Please try again.');
        });
    };

    function renderGoogleButton() {
        if (!clientId || !window.google || !window.google.accounts || !window.google.accounts.id || !gisBtnWrap) {
            return false;
        }

        try {
            var isLight = document.documentElement.getAttribute('data-theme') === 'light';
            window.google.accounts.id.initialize({
                client_id: clientId,
                callback: window.handleGoogleCredentialResponse,
                auto_select: false,
                cancel_on_tap_outside: true
            });

            var btnWidth = Math.min(340, Math.max(240, gisBtnWrap.parentElement ? gisBtnWrap.parentElement.clientWidth : 320));
            gisBtnWrap.innerHTML = '';
            window.google.accounts.id.renderButton(gisBtnWrap, {
                type: 'standard',
                theme: isLight ? 'outline' : 'filled_black',
                size: 'large',
                text: 'continue_with',
                shape: 'pill',
                logo_alignment: 'left',
                width: btnWidth
            });

            if (fallbackBtn) {
                fallbackBtn.classList.add('d-none');
            }
            return true;
        } catch (e) {
            return false;
        }
    }

    if (fallbackBtn) {
        fallbackBtn.addEventListener('click', function (e) {
            if (redirectEnabled && redirectUrl) {
                return; // allow anchor navigation to /auth/google
            }
            e.preventDefault();
            if (window.google && window.google.accounts && window.google.accounts.id) {
                window.google.accounts.id.prompt();
            } else if (!clientId) {
                showError('Google Sign-In is not configured yet. Please add google.clientId in .env.');
            } else {
                showError('Google Sign-In script could not load. Please check your internet connection or configure google.clientSecret for redirect login.');
            }
        });
    }

    // Wait for async GIS script to load
    if (clientId) {
        var attempts = 0;
        var poll = setInterval(function () {
            attempts++;
            if (renderGoogleButton() || attempts >= 25) {
                clearInterval(poll);
            }
        }, 200);

        window.addEventListener('neoThemeChanged', function () {
            renderGoogleButton();
        });
    }
})();
