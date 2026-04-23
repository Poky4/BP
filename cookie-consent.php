<?php
if (!isset($_COOKIE['cookie_consent'])) {
    ?>
    <style>
        .form-check-input:checked {
            background-color: #198754 !important;
            border-color: #198754 !important;
        }
        .form-check-input:focus {
            border-color: #198754 !important;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25) !important;
        }
        .form-check-input {
            height: 1.2em !important;
            width: 2.4em !important;
            margin-top: 0.2em !important;
            margin-right: 0.8em !important;
        }
        .form-check {
            display: flex !important;
            align-items: flex-start !important;
            gap: 0.8em !important;
        }
        .form-check-label {
            padding-top: 0 !important;
            line-height: 1.2em !important;
        }
        @media (max-width: 768px) {
            .form-check-input {
                height: 1.2em !important;
                width: 3.4em !important;
            }
        }
    </style>

    <div class="cookie-consent-banner position-fixed bottom-0 start-0 w-100 bg-black text-white p-3" style="z-index: 9999;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h6 class="mb-2">Nastavení cookies</h6>
                    <p class="mb-0 small text-secondary">Tento web používá soubory cookie pro zlepšení vašeho zážitku. Některé jsou nezbytné pro fungování webu, jiné nám pomáhají s analýzou návštěvnosti.</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <button type="button" class="btn btn-outline-light me-2" data-bs-toggle="modal" data-bs-target="#cookieSettingsModal">
                        Nastavení
                    </button>
                    <button type="button" class="btn btn-success" onclick="acceptAllCookies()">
                        Přijmout vše
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Cookie Settings Modal -->
    <div class="modal fade" id="cookieSettingsModal" tabindex="-1" aria-labelledby="cookieSettingsModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-black text-white">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title" id="cookieSettingsModalLabel">Nastavení soukromí</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="essentialCookies" checked disabled style="background-color: #4a4a4a;">
                            <label class="form-check-label text-white" for="essentialCookies">
                                Nezbytné cookies
                                <small class="d-block text-white">Vyžadovány pro základní funkce webu (košík, přihlášení)</small>
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="analyticsCookies" checked style="background-color: #4a4a4a;">
                            <label class="form-check-label text-white" for="analyticsCookies">
                                Analytické cookies
                                <small class="d-block text-white">Pomáhají nám zlepšovat web pomocí analýzy návštěvnosti</small>
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="marketingCookies" checked style="background-color: #4a4a4a;">
                            <label class="form-check-label text-white" for="marketingCookies">
                                Marketingové cookies
                                <small class="d-block text-white">Používány pro personalizaci reklam a marketingových sdělení</small>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Zavřít</button>
                    <button type="button" class="btn btn-success" onclick="saveCookiePreferences()">Uložit nastavení</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function setCookie(name, value, days) {
            let expires = "";
            if (days) {
                const date = new Date();
                date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                expires = "; expires=" + date.toUTCString();
            }
            document.cookie = name + "=" + (value || "") + expires + "; path=/";
        }

        function acceptAllCookies() {
            setCookie('cookie_consent', 'all', 365);
            setCookie('analytics_cookies', 'true', 365);
            setCookie('marketing_cookies', 'true', 365);
            document.querySelector('.cookie-consent-banner').style.display = 'none';
            // Enable Google Tag Manager
            window['dataLayer'] = window['dataLayer'] || [];
            window['dataLayer'].push({'event': 'cookie_consent_accepted'});
        }

        function saveCookiePreferences() {
            const analytics = document.getElementById('analyticsCookies').checked;
            const marketing = document.getElementById('marketingCookies').checked;
            
            setCookie('cookie_consent', 'custom', 365);
            setCookie('analytics_cookies', analytics.toString(), 365);
            setCookie('marketing_cookies', marketing.toString(), 365);
            
            document.querySelector('.cookie-consent-banner').style.display = 'none';
            
            // Enable/disable Google Tag Manager based on preferences
            if (analytics || marketing) {
                window['dataLayer'] = window['dataLayer'] || [];
                window['dataLayer'].push({'event': 'cookie_consent_custom'});
            }
            
            // Close the modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('cookieSettingsModal'));
            modal.hide();
        }

        // Check existing preferences when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const analytics = document.getElementById('analyticsCookies');
            const marketing = document.getElementById('marketingCookies');
            
            if (getCookie('analytics_cookies') === 'true') {
                analytics.checked = true;
            }
            if (getCookie('marketing_cookies') === 'true') {
                marketing.checked = true;
            }
        });

        function getCookie(name) {
            const value = `; ${document.cookie}`;
            const parts = value.split(`; ${name}=`);
            if (parts.length === 2) return parts.pop().split(';').shift();
        }
    </script>
    <?php
}
?> 