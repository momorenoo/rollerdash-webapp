<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f9fffe">
        <title>@yield('title', 'Rollerdash — Skate shop')</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    <body class="blade-style-113">
    @include('components.page-transition')
    <header class="storefront-nav-wrap">
        <div class="storefront-nav">
            <a class="storefront-nav__brand" href="{{ route('storefront.index') }}">
                ROLLERDASH<span>.</span>
            </a>
            <nav class="storefront-nav__links" aria-label="Navigasi utama">
                <a href="{{ route('storefront.index') }}#home">Home</a>
                <a href="{{ route('storefront.index') }}#shop">Product</a>
                <a href="{{ route('storefront.index') }}#contact">Contact</a>
            </nav>
            <div class="storefront-nav__actions">
                <a class="storefront-nav__bag" href="{{ route('cart.index') }}">
                    Bag <span>({{ array_sum(session('cart', [])) }})</span>
                </a>
            </div>
        </div>
    </header>

        @auth
            @if (! auth()->user()->is_admin)
                <div class="storefront-profile" data-account-menu>
                    <button
                        class="storefront-profile__trigger"
                        type="button"
                        aria-label="Open account menu"
                        aria-expanded="{{ $errors->has('name') ? 'true' : 'false' }}"
                        aria-controls="storefront-profile-panel"
                        data-profile-trigger
                    >
                        @if (auth()->user()->avatar)
                            <img src="{{ auth()->user()->avatar }}" alt="" referrerpolicy="no-referrer">
                        @else
                            <span>{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</span>
                        @endif
                    </button>
                    <div
                        class="storefront-profile__panel"
                        id="storefront-profile-panel"
                        role="region"
                        aria-label="Account details"
                        data-account-panel
                        data-open="{{ $errors->has('name') ? 'true' : 'false' }}"
                        hidden
                    >
                        <div class="storefront-profile__details" data-account-details>
                            <div class="storefront-profile__identity">
                                @if (auth()->user()->avatar)
                                    <img src="{{ auth()->user()->avatar }}" alt="" referrerpolicy="no-referrer">
                                @else
                                    <span class="storefront-profile__avatar-fallback">
                                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}
                                    </span>
                                @endif
                                <div class="storefront-profile__identity-copy">
                                    <p class="storefront-profile__name">{{ auth()->user()->name }}</p>
                                    <p class="storefront-profile__email">{{ auth()->user()->email }}</p>
                                </div>
                            </div>
                            <button class="storefront-profile__edit-button" type="button" data-profile-edit>
                                Edit profile
                            </button>
                            <a class="storefront-profile__orders-link" href="{{ route('customer.orders.index') }}">My Orders</a>
                            <form class="storefront-profile__logout" method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">Log out</button>
                            </form>
                        </div>
                        <form
                            class="storefront-profile__edit-form"
                            method="POST"
                            action="{{ route('account.profile.update') }}"
                            data-account-edit-form
                            hidden
                        >
                            @csrf
                            @method('PATCH')
                            <h2>Edit profile</h2>
                            <div>
                                <label for="profile-name">Name</label>
                                <input
                                    id="profile-name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name', auth()->user()->name) }}"
                                    autocomplete="name"
                                    maxlength="120"
                                    required
                                    data-profile-name
                                >
                                @error('name')
                                    <p class="storefront-profile__error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="profile-email">Google email</label>
                                <input id="profile-email" type="email" value="{{ auth()->user()->email }}" readonly>
                                <p class="storefront-profile__hint">Email is linked to your Google account and can't be changed here.</p>
                            </div>
                            <div class="storefront-profile__edit-actions">
                                <button class="storefront-profile__save" type="submit">Save changes</button>
                                <button class="storefront-profile__cancel" type="button" data-profile-cancel>Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        @endauth

        @if (session('profile_updated'))
            <div class="storefront-profile__notice" role="status" aria-live="polite">
                Profile updated.
            </div>
        @endif

        @if (session('success'))
            <div class="blade-style-123">
                <p class="notice--success blade-style-124">{{ session('success') }}</p>
            </div>
        @endif
        @if ($errors->any())
            <div class="blade-style-123">
                <div class="notice--error blade-style-124">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        <main>
            @yield('content')
        </main>

        @unless (request()->routeIs('login'))
        <footer class="storefront-footer">
            <div class="storefront-footer__main">
                <div class="storefront-footer__contacts" aria-label="Informasi kontak">
                    <div class="storefront-footer__contact">
                        <span class="storefront-footer__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                                <circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.8"/>
                            </svg>
                        </span>
                        <a href="https://maps.app.goo.gl/UUZZik7eg7GS7rMM7" target="_blank" rel="noreferrer" aria-label="Kunjungi lokasi Rollerdash di Google Maps">
                            Offline Store &amp; Fitting<br><strong>Rollerdash, Yogyakarta - Indonesia</strong>
                        </a>
                    </div>
                    <div class="storefront-footer__contact">
                        <span class="storefront-footer__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M5 4h4l2 5-2.5 1.5a15 15 0 0 0 5 5L15 13l5 2v4a1 1 0 0 1-1 1A16 16 0 0 1 4 5a1 1 0 0 1 1-1Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                            </svg>
                        </span>
                        <a href="tel:+6281234567890">+62 812-3456-7890</a>
                    </div>
                    <div class="storefront-footer__contact">
                        <span class="storefront-footer__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="5" width="18" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                                <path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                            </svg>
                        </span>
                        <a href="mailto:hello@rollerdash.id">hello@rollerdash.id</a>
                    </div>
                </div>

                <div class="storefront-footer__about">
                    <h2>About Rollerdash</h2>
                    <p>Built for the ones who find their own rhythm. Temukan gear skating pilihan dan tumbuh bersama komunitas skate.</p>
                    <a class="storefront-footer__instagram" href="https://www.instagram.com/rollerdash" target="_blank" rel="noreferrer" aria-label="Kunjungi Instagram Rollerdash">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/>
                            <circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/>
                            <circle cx="17.4" cy="6.6" r="1.2" fill="currentColor"/>
                        </svg>
                    </a>
                </div>
            </div>
            <p class="storefront-footer__copyright">© {{ now()->year }} Rollerdash. All rights reserved.</p>
        </footer>
        @endunless
        @stack('scripts')
        @auth
            @if (! auth()->user()->is_admin)
                <script>
                    (() => {
                        const menu = document.querySelector('[data-account-menu]');
                        const trigger = menu.querySelector('[data-profile-trigger]');
                        const panel = menu.querySelector('[data-account-panel]');
                        const details = menu.querySelector('[data-account-details]');
                        const editForm = menu.querySelector('[data-account-edit-form]');
                        const nameInput = menu.querySelector('[data-profile-name]');

                        const setOpen = (isOpen) => {
                            panel.hidden = !isOpen;
                            trigger.setAttribute('aria-expanded', String(isOpen));
                        };

                        const setEditing = (isEditing) => {
                            details.hidden = isEditing;
                            editForm.hidden = !isEditing;

                            if (isEditing) {
                                nameInput.focus();
                            }
                        };

                        trigger.addEventListener('click', () => {
                            setOpen(panel.hidden);
                        });

                        menu.addEventListener('click', (event) => {
                            if (event.target.closest('[data-profile-edit]')) {
                                setEditing(true);
                            }

                            if (event.target.closest('[data-profile-cancel]')) {
                                editForm.reset();
                                setEditing(false);
                            }
                        });

                        document.addEventListener('click', (event) => {
                            if (!menu.contains(event.target)) {
                                setOpen(false);
                            }
                        });

                        document.addEventListener('keydown', (event) => {
                            if (event.key === 'Escape' && !panel.hidden) {
                                setOpen(false);
                                trigger.focus();
                            }
                        });

                        if (panel.dataset.open === 'true') {
                            setOpen(true);
                            setEditing(true);
                        }
                    })();
                </script>
            @endif
        @endauth
        @guest
            @unless (request()->routeIs('login'))
            <div
                class="customer-login-modal"
                id="customer-login-modal"
                data-intended="{{ session('open_login_modal') }}"
                hidden
            >
                <div class="customer-login-modal__backdrop"></div>
                <section
                    class="customer-login-modal__panel"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="customer-login-modal-title"
                    aria-describedby="customer-login-modal-description"
                >
                    <button class="customer-login-modal__close" type="button" aria-label="Close sign-in dialog">✕</button>
                    <span class="customer-login-modal__eyebrow">WELCOME TO ROLLERDASH</span>
                    <h2 id="customer-login-modal-title">Sign in to view gear &amp; order.</h2>
                    <p id="customer-login-modal-description">
                        We use your Google name and email to personalize your order and contact you about it.
                    </p>
                    <a class="customer-login-modal__google" id="google-oauth-trigger" href="{{ route('auth.google') }}">
                        <svg viewBox="0 0 48 48" aria-hidden="true">
                            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5Z" transform="translate(0 4)"/>
                            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.76 7.18l7.73 6C44.42 38.05 46.98 31.9 46.98 24.55Z"/>
                            <path fill="#FBBC05" d="M10.53 28.59a14.4 14.4 0 0 1 0-9.18l-7.98-6.19a23.9 23.9 0 0 0 0 21.56l7.98-6.19Z" transform="translate(0 4)"/>
                            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.91-5.8l-7.73-6c-2.15 1.45-4.9 2.3-8.18 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48Z" transform="translate(0 -4)"/>
                        </svg>
                        <span>Continue with Google</span>
                    </a>
                    <p class="customer-login-modal__privacy">Secure sign-in. Your details stay with Rollerdash.</p>
                </section>
            </div>
            <script>
                (() => {
                    const modal = document.getElementById('customer-login-modal');
                    const closeButton = modal.querySelector('.customer-login-modal__close');
                    const oauthTrigger = document.getElementById('google-oauth-trigger');
                    let previouslyFocusedElement = null;

                    const setIntendedUrl = (href) => {
                        const oauthUrl = new URL(oauthTrigger.href);

                        if (href) {
                            oauthUrl.searchParams.set('intended', href);
                        } else {
                            oauthUrl.searchParams.delete('intended');
                        }

                        oauthTrigger.href = oauthUrl.toString();
                    };

                    const openModal = (intendedUrl = '') => {
                        previouslyFocusedElement = document.activeElement;
                        setIntendedUrl(intendedUrl);
                        modal.hidden = false;
                        document.body.classList.add('customer-login-modal-open');
                        closeButton.focus();
                    };

                    const closeModal = () => {
                        modal.hidden = true;
                        document.body.classList.remove('customer-login-modal-open');
                        previouslyFocusedElement?.focus();
                    };

                    document.addEventListener('click', (event) => {
                        const productLink = event.target.closest('[data-requires-customer-auth]');

                        if (productLink) {
                            event.preventDefault();
                            openModal(productLink.href);
                        }

                        if (event.target === modal || event.target.classList.contains('customer-login-modal__backdrop')) {
                            closeModal();
                        }
                    });

                    closeButton.addEventListener('click', closeModal);
                    document.addEventListener('keydown', (event) => {
                        if (event.key === 'Escape' && ! modal.hidden) {
                            closeModal();
                        }
                    });

                    if (modal.dataset.intended) {
                        openModal(modal.dataset.intended);
                    }
                })();
            </script>
            @endunless
        @endguest
    </body>
</html>
