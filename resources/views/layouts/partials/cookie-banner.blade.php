@once
    <style>
        .cookie-banner {
            position: fixed;
            left: 1.5rem;
            right: 1.5rem;
            bottom: 1.5rem;
            z-index: 9999;
            background: #0d1f1c;
            color: #ffffff;
            border-radius: 18px;
            padding: 1.25rem 1.5rem;
            box-shadow: 0 20px 45px rgba(13, 31, 28, 0.25);
            display: none;
            flex-direction: column;
            gap: 0.75rem;
        }

        .cookie-banner.is-visible {
            display: flex;
        }

        .cookie-banner__content {
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .cookie-banner__content a {
            color: #f5c259;
            text-decoration: underline;
        }

        .cookie-banner__actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            justify-content: flex-start;
        }

        .cookie-banner__button {
            border: none;
            border-radius: 999px;
            padding: 0.55rem 1.5rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .cookie-banner__button--accept {
            background: #f5c259;
            color: #0d1f1c;
        }

        .cookie-banner__button--accept:hover {
            background: #ffd27c;
        }

        .cookie-banner__button--decline {
            background: transparent;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .cookie-banner__button--decline:hover {
            border-color: #ffffff;
            color: #f5c259;
        }

        @media (min-width: 768px) {
            .cookie-banner {
                flex-direction: row;
                align-items: center;
                gap: 1.5rem;
            }

            .cookie-banner__actions {
                margin-left: auto;
            }
        }
    </style>
@endonce

<div class="cookie-banner" data-cookie-banner>
    <div class="cookie-banner__content">
        We use cookies to keep Belfor Tech Consultants running smoothly, improve performance, and personalise your
        experience. Choose “Accept” to allow all cookies or “Decline” to opt out of non-essential ones. Read our
        <a href="{{ route('cookies') }}">Cookies Policy</a> for details.
    </div>
    <div class="cookie-banner__actions">
        <button class="cookie-banner__button cookie-banner__button--accept" type="button"
            data-cookie-consent-accept>Accept</button>
        <button class="cookie-banner__button cookie-banner__button--decline" type="button"
            data-cookie-consent-decline>Decline</button>
        <a class="cookie-banner__button cookie-banner__button--decline" href="{{ route('cookies') }}">Manage</a>
    </div>
</div>

@once
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var storageKey = 'belfor_cookie_consent';
            var banner = document.querySelector('[data-cookie-banner]');
            var acceptBtn = banner ? banner.querySelector('[data-cookie-consent-accept]') : null;
            var declineBtn = banner ? banner.querySelector('[data-cookie-consent-decline]') : null;

            if (!banner || !acceptBtn || !declineBtn) {
                return;
            }

            var status = localStorage.getItem(storageKey);
            if (status !== 'accepted' && status !== 'rejected') {
                banner.classList.add('is-visible');
            }

            function storeConsent(value) {
                localStorage.setItem(storageKey, value);
                banner.classList.remove('is-visible');
                window.dispatchEvent(new CustomEvent('cookie-consent', { detail: { status: value } }));
            }

            acceptBtn.addEventListener('click', function () {
                storeConsent('accepted');
            });

            declineBtn.addEventListener('click', function () {
                storeConsent('rejected');
            });
        });
    </script>
@endonce
