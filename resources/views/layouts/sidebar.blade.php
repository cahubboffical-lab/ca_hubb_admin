<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header position-relative">
            <div class="d-block">
                <div class="logo text-center">
                    <a href="{{ url('home') }}">
                        <img src="{{ asset('images/ca_hubb_logo.png') }}"
                            data-custom-image="{{ url('assets/images/logo/sidebar_logo.png') }}" alt="Logo"
                            srcset="">
                    </a>
                </div>
            </div>
        </div>

        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-item">
                    <a href="{{ url('home') }}" class='sidebar-link'>
                        <i class="bi  bi-house"></i>
                        <span class="menu-item">{{ __('Dashboard') }}</span>
                    </a>
                </li>
                @canany(['category-list', 'category-create', 'category-update', 'category-delete', 'custom-field-list',
                    'custom-field-create', 'custom-field-update', 'custom-field-delete'])
                    <div class="sidebar-new-title">{{ __('Ads Listing') }}</div>
                    @canany(['category-list', 'category-create', 'category-update', 'category-delete'])
                        <li class="sidebar-item sidebar-submenus">
                            <a href="{{ route('category.index') }}" class='sidebar-link'>
                                <i class="bi bi-list-task"></i>
                                <span class="menu-item">{{ __('Categories') }}</span>
                            </a>
                        </li>
                    @endcanany

                    @canany(['custom-field-list', 'custom-field-create', 'custom-field-update', 'custom-field-delete'])
                        <li class="sidebar-item sidebar-submenus">
                            <a href="{{ route('custom-fields.index') }} " class='sidebar-link'>
                                <i class="bi bi-columns-gap"></i>
                                <span class="menu-item">{{ __('Custom Fields') }}</span>
                            </a>
                        </li>
                    @endcanany
                @endcanany

                @canany(['advertisement-list', 'advertisement-update', 'advertisement-delete', 'tip-list', 'tip-create',
                    'tip-update', 'tip-delete', 'startup-ad-list', 'startup-ad-create', 'startup-ad-update',
                    'startup-ad-delete'])

                    <div class="sidebar-new-title">{{ __('Advertisement Management') }}</div>
                    @php
                        $pendingAdvertisementCount = \App\Models\Item::where('status', '!=', 'approved')
                            ->whereNull('deleted_at')
                            ->count();
                    @endphp

                    @canany(['advertisement-list', 'advertisement-update', 'advertisement-delete'])
                        <li class="sidebar-item">
                            <a href="{{ route('advertisement.index') }}" class='sidebar-link'>
                                <i class="bi bi-ui-radios-grid"></i>
                                <span class="menu-item">
                                    {{ __('Advertisement') }}

                                    @if ($pendingAdvertisementCount > 0)
                                        <span class="badge bg-danger rounded-pill ms-2">
                                            {{ $pendingAdvertisementCount }}
                                        </span>
                                    @endif
                                </span>
                            </a>
                        </li>
                    @endcanany

                    @canany(['startup-ad-list', 'startup-ad-create', 'startup-ad-update', 'startup-ad-delete'])
                        <li class="sidebar-item sidebar-submenus">
                            <a href="{{ route('startup-ads.index', ['section' => 'startup']) }}" class='sidebar-link'>
                                <i class="bi bi-image"></i>
                                <span class="menu-item">{{ __('Startup Ads') }}</span>
                            </a>
                        </li>
                    @endcanany

                    @canany(['tip-list', 'tip-create', 'tip-update', 'tip-delete'])
                        <li class="sidebar-item sidebar-submenus">
                            <a href="{{ route('tips.index') }}" class='sidebar-link'>
                                <i class="bi bi-info-circle"></i>
                                <span class="menu-item">{{ __('Tips') }}</span>
                            </a>
                        </li>
                    @endcanany
                @endcanany

                @canany(['advertisement-listing-package-list', 'advertisement-listing-package-create',
                    'advertisement-listing-package-update', 'advertisement-listing-package-delete',
                    'featured-advertisement-package-list', 'featured-advertisement-package-create',
                    'featured-advertisement-package-update', 'featured-advertisement-package-delete', 'user-package-list',
                    'payment-transactions-list'])

                    <div class="sidebar-new-title">{{ __('Package Management') }}</div>
                    @canany(['advertisement-listing-package-list', 'advertisement-listing-package-create',
                        'advertisement-listing-package-update', 'advertisement-listing-package-delete',
                        'featured-advertisement-package-list', 'featured-advertisement-package-create',
                        'featured-advertisement-package-update', 'featured-advertisement-package-delete'])
                        <li class="sidebar-item sidebar-submenus">
                            <a href="{{ route('package.index') }}" class='sidebar-link'>
                                <i class="bi bi-box-seam"></i>
                                <span class="menu-item">{{ __('Subscription Packages') }}</span>
                            </a>
                        </li>
                    @endcanany
                    @can('user-package-list')
                        <li class="sidebar-item sidebar-submenus">
                            <a href="{{ route('package.users.index') }}" class='sidebar-link'>
                                <i class="bi bi-person-badge-fill"></i>
                                <span class="menu-item">{{ __('User Packages') }}</span>
                            </a>
                        </li>
                    @endcan

                    @can('payment-transactions-list')
                        <li class="sidebar-item sidebar-submenus">
                            <a href="{{ route('package.payment-transactions.index') }}" class='sidebar-link'>
                                <i class="bi bi-cash-coin"></i>
                                <span class="menu-item">{{ __('All Transactions') }}</span>
                            </a>
                        </li>
                    @endcan
                    @can('payment-transactions-list')
                        <li class="sidebar-item sidebar-submenus">
                            <a href="{{ route('package.bank-transfer.index') }}" class='sidebar-link'>
                                <i class="bi bi-bank"></i>
                                <span class="menu-item">{{ __('Payment Requests') }}</span>
                            </a>
                        </li>
                    @endcan
                @endcanany

                @canany([
                    'car-model-list',
                    'car-model-create',
                    'car-model-update',
                    'car-model-delete',
                    'car-inspection-request-list',
                    'car-inspection-request-update',
                    'car-inspection-package-list',
                    'car-inspection-package-create',
                    'car-inspection-package-update',
                    'car-inspection-package-delete',
                    'inspection-ad-list',
                    'inspection-ad-create',
                    'inspection-ad-update',
                    'inspection-ad-delete',
                    'sell-for-me-request-list',
                    'sell-for-me-request-update',
                    'sell-for-me-package-list',
                    'sell-for-me-package-create',
                    'sell-for-me-package-update',
                    'sell-for-me-package-delete',
                    'auction-sheet-verification-request-list',
                    'auction-sheet-verification-request-update',
                    'car-registration-request-list',
                    'car-registration-request-update',
                    'car-ownership-request-list',
                    'car-ownership-request-update',
                    'car-finance-bank-list',
                    'car-finance-bank-create',
                    'car-finance-bank-update',
                    'car-finance-bank-delete',
                    'car-finance-request-list',
                    'car-finance-request-update',
                ])
                    <div class="sidebar-new-title">{{ __('Service Management') }}</div>

                    @canany(['car-model-list', 'car-model-create', 'car-model-update', 'car-model-delete'])
                        <li class="sidebar-item sidebar-submenus">
                            <a href="{{ route('car-models.index') }}" class='sidebar-link'>
                                <i class="fa fa-car"></i>
                                <span class="menu-item">{{ __('Car Models') }}</span>
                            </a>
                        </li>
                    @endcanany

                    @canany(['car-inspection-request-list', 'car-inspection-request-update', 'car-inspection-package-list', 'car-inspection-package-create', 'car-inspection-package-update', 'car-inspection-package-delete', 'inspection-ad-list', 'inspection-ad-create', 'inspection-ad-update', 'inspection-ad-delete'])
                        <div class="sidebar-new-title mt-2">
                            @if ($pendingServices['car_inspection'] ?? false)<span class="service-pending-dot" title="{{ __('Pending request') }}" aria-label="{{ __('Pending request') }}"></span>@endif
                            {{ __('Car Inspection') }}
                        </div>
                        
                        @can('car-inspection-lead-list')
                            <li class="sidebar-item">
                                <a href="{{ route('car-inspection-leads.index') }}" class="sidebar-link">
                                    <i class="fas fa-user-plus"></i>
                                    <span class="menu-item">{{ __('Inspection Leads') }}</span>
                                </a>
                            </li>
                        @endcan


                        @can('car-inspection-report-list')
                            <li class="sidebar-item">
                                <a
                                    href="{{ route('car-inspection-reports.index') }}"
                                    class="sidebar-link"
                                >
                                    <i class="fas fa-clipboard-check"></i>
                                    <span class="menu-item">
                                        {{ __('Inspection Reports') }}
                                    </span>
                                </a>
                            </li>
                        @endcan

@can('car-inspection-request-list')
                            <li class="sidebar-item sidebar-submenus">
                                <a href="{{ route('service-packages.requests', ['section' => 'car-inspection']) }}" class='sidebar-link'>
                                    <i class="bi bi-inbox"></i>
                                    <span class="menu-item">{{ __('Requests') }}</span>
                                </a>
                            </li>
                        @endcan
                        @canany(['car-inspection-package-list', 'car-inspection-package-create', 'car-inspection-package-update', 'car-inspection-package-delete'])
                            <li class="sidebar-item sidebar-submenus">
                                <a href="{{ route('service-packages.packages.index', ['section' => 'car-inspection']) }}" class='sidebar-link'>
                                    <i class="bi bi-box-seam"></i>
                                    <span class="menu-item">{{ __('Packages') }}</span>
                                </a>
                            </li>
                        @endcanany
                        @canany(['inspection-ad-list', 'inspection-ad-create', 'inspection-ad-update', 'inspection-ad-delete'])
                            <li class="sidebar-item sidebar-submenus">
                                <a href="{{ route('startup-ads.index', ['section' => 'inspection']) }}" class='sidebar-link'>
                                    <i class="bi bi-image"></i>
                                    <span class="menu-item">{{ __('Ads') }}</span>
                                </a>
                            </li>
                        @endcanany
                    
                        <li class="sidebar-item sidebar-submenus">
                            <a
                                href="{{ route('inspection-settings.payments') }}"
                                class="sidebar-link"
                            >
                                <i class="bi bi-wallet2"></i>
                                <span class="menu-item">
                                    {{ __('Inspection Payments') }}
                                </span>
                            </a>
                        </li>

                        <li class="sidebar-item sidebar-submenus">
                            <a
                                href="{{ route('inspection-settings.prices') }}"
                                class="sidebar-link"
                            >
                                <i class="bi bi-cash-stack"></i>
                                <span class="menu-item">
                                    {{ __('Inspection Prices') }}
                                </span>
                            </a>
                        </li>

@endcanany

                    @canany(['sell-for-me-request-list', 'sell-for-me-request-update', 'sell-for-me-package-list', 'sell-for-me-package-create', 'sell-for-me-package-update', 'sell-for-me-package-delete'])
                        <div class="sidebar-new-title mt-2">
                            @if ($pendingServices['sell_for_me'] ?? false)<span class="service-pending-dot" title="{{ __('Pending request') }}" aria-label="{{ __('Pending request') }}"></span>@endif
                            {{ __('Sell for Me') }}
                        </div>
                        @can('sell-for-me-request-list')
                            <li class="sidebar-item sidebar-submenus">
                                <a href="{{ route('service-packages.requests', ['section' => 'sell-for-me']) }}" class='sidebar-link'>
                                    <i class="bi bi-inbox"></i>
                                    <span class="menu-item">{{ __('Requests') }}</span>
                                </a>
                            </li>
                        @endcan
                        @canany(['sell-for-me-package-list', 'sell-for-me-package-create', 'sell-for-me-package-update', 'sell-for-me-package-delete'])
                            <li class="sidebar-item sidebar-submenus">
                                <a href="{{ route('service-packages.packages.index', ['section' => 'sell-for-me']) }}" class='sidebar-link'>
                                    <i class="bi bi-box-seam"></i>
                                    <span class="menu-item">{{ __('Packages') }}</span>
                                </a>
                            </li>
                        @endcanany
                    @endcanany

                    @can('auction-sheet-verification-request-list')
                        <div class="sidebar-new-title mt-2">
                            @if ($pendingServices['auction_sheet_verification'] ?? false)<span class="service-pending-dot" title="{{ __('Pending request') }}" aria-label="{{ __('Pending request') }}"></span>@endif
                            {{ __('Auction Sheet Verification') }}
                        </div>
                        <li class="sidebar-item sidebar-submenus">
                            <a href="{{ route('auction-sheet-verification.index') }}" class='sidebar-link'>
                                <i class="bi bi-file-earmark-check"></i>
                                <span class="menu-item">{{ __('Requests') }}</span>
                            </a>
                        </li>
                    @endcan

                    @can('car-registration-request-list')
                        <div class="sidebar-new-title mt-2">
                            @if ($pendingServices['car_registration'] ?? false)<span class="service-pending-dot" title="{{ __('Pending request') }}" aria-label="{{ __('Pending request') }}"></span>@endif
                            {{ __('Car Registration') }}
                        </div>
                        <li class="sidebar-item sidebar-submenus">
                            <a href="{{ route('vehicle-service-requests.index', ['section' => 'car-registration']) }}" class='sidebar-link'>
                                <i class="bi bi-card-checklist"></i>
                                <span class="menu-item">{{ __('Requests') }}</span>
                            </a>
                        </li>
                    @endcan

                    @can('car-ownership-request-list')
                        <div class="sidebar-new-title mt-2">
                            @if ($pendingServices['car_ownership'] ?? false)<span class="service-pending-dot" title="{{ __('Pending request') }}" aria-label="{{ __('Pending request') }}"></span>@endif
                            {{ __('Car Ownership Transfer') }}
                        </div>
                        <li class="sidebar-item sidebar-submenus">
                            <a href="{{ route('vehicle-service-requests.index', ['section' => 'car-ownership']) }}" class='sidebar-link'>
                                <i class="bi bi-arrow-left-right"></i>
                                <span class="menu-item">{{ __('Requests') }}</span>
                            </a>
                        </li>
                    @endcan

                    @canany(['car-finance-bank-list', 'car-finance-bank-create', 'car-finance-bank-update', 'car-finance-bank-delete', 'car-finance-request-list', 'car-finance-request-update'])
                        <div class="sidebar-new-title mt-2">
                            @if ($pendingServices['car_finance'] ?? false)<span class="service-pending-dot" title="{{ __('Pending request') }}" aria-label="{{ __('Pending request') }}"></span>@endif
                            {{ __('Car Finance') }}
                        </div>
                        @canany(['car-finance-bank-list', 'car-finance-bank-create', 'car-finance-bank-update', 'car-finance-bank-delete'])
                            
                    <li class="sidebar-item sidebar-submenus">
                            <i class="bi bi-percent"></i>
                        </a>
                    </li>

<li class="sidebar-item sidebar-submenus">
                                <a href="{{ route('car-finance-banks.index') }}" class='sidebar-link'>
                                    <i class="bi bi-bank"></i>
                                    <span class="menu-item">{{ __('Banks') }}</span>
                                </a>
                            </li>
                        @endcanany
                        @can('car-finance-request-list')
                            <li class="sidebar-item sidebar-submenus">
                                <a href="{{ route('car-finance-requests.index') }}" class='sidebar-link'>
                                    <i class="bi bi-inbox"></i>
                                    <span class="menu-item">{{ __('Requests') }}</span>
                                </a>
                            </li>
                        @endcan
                    @endcanany
                @endcanany

                @canany(['fuel-price-list', 'fuel-price-create', 'fuel-price-update', 'fuel-price-delete'])
                    <div class="sidebar-new-title">{{ __('Fuel Prices') }}</div>
                    <li class="sidebar-item sidebar-submenus">
                        <a href="{{ route('fuel-prices.index') }}" class='sidebar-link'>
                            <i class="bi bi-fuel-pump"></i>
                            <span class="menu-item">{{ __('Fuel Prices') }}</span>
                        </a>
                    </li>
                @endcanany

                @canany(['seller-verification-field-list', 'seller-verification-field-create',
                    'seller-verification-field-update', 'seller-verification-field-delete',
                    'seller-verification-request-list', 'seller-verification-request-create',
                    'seller-verification-request-update', 'seller-verification-request-delete', 'seller-review-list',
                    'seller-review-update', 'seller-review-delete'])
                    <div class="sidebar-new-title">{{ __('Seller Management') }}</div>
                    @canany(['seller-verification-field-list', 'seller-verification-field-create',
                        'seller-verification-field-update', 'seller-verification-field-delete'])
                        <li class="sidebar-item">
                            <a href="{{ route('seller-verification.verification-field') }}" class='sidebar-link'>
                                <i class="bi bi-grid-1x2"></i>
                                <span class="menu-item">{{ __('Verification Fields') }}</span>
                            </a>
                        </li>
                    @endcanany
                    @canany(['seller-verification-request-list', 'seller-verification-request-create',
                        'seller-verification-request-update', 'seller-verification-request-delete'])
                        <li class="sidebar-item">
                            <a href="{{ route('seller-verification.index') }}" class='sidebar-link'>
                                <i class="bi bi-person-check"></i>
                                <span class="menu-item">{{ __('Seller Verification') }}</span>
                            </a>
                        </li>
                    @endcanany
                    @canany(['seller-review-list', 'seller-review-update', 'seller-review-delete'])
                        <li class="sidebar-item">
                            <a href="{{ route('seller-review.index') }}" class='sidebar-link'>
                                <i class="bi bi-star-half"></i>
                                <span class="menu-item">{{ __('Seller Review') }}</span>
                            </a>
                        </li>
                    @endcanany
                    @canany(['seller-review-list', 'seller-review-update', 'seller-review-delete'])
                        <li class="sidebar-item">
                            <a href="{{ route('seller-review.create') }}" class='sidebar-link'>
                                <i class="bi bi-list-stars"></i>
                                <span class="menu-item">{{ __('Seller Review Report') }}</span>
                            </a>
                        </li>
                    @endcanany
                @endcanany
                @canany(['slider-list', 'slider-create', 'slider-update', 'slider-delete', 'feature-section-list',
                    'feature-section-create', 'feature-section-update', 'feature-section-delete'])
                    <div class="sidebar-new-title">{{ __('Home Screen Management') }}</div>
                    @canany(['slider-list', 'slider-create', 'slider-update', 'slider-delete'])
                        <li class="sidebar-item">
                            <a href="{{ url('slider') }}" class='sidebar-link'>
                                <i class="bi bi-sliders2"></i>
                                <span class="menu-item">{{ __('Slider') }}</span>
                            </a>
                        </li>
                    @endcanany

                    @canany(['feature-section-list', 'feature-section-create', 'feature-section-update',
                        'feature-section-delete'])
                        <li class="sidebar-item">
                            <a href="{{ route('feature-section.index') }}" class='sidebar-link'>
                                <i class="bi bi-grid-1x2"></i>
                                <span class="menu-item">{{ __('Feature Section') }}</span>
                            </a>
                        </li>
                    @endcanany
                @endcanany

                @canany(['currency-list', 'currency-create', 'currency-update', 'currency-delete', 'country-list',
                    'country-create', 'country-update', 'country-delete', 'state-list', 'state-create', 'state-update',
                    'state-delete', 'city-list', 'city-create', 'city-update', 'city-delete'])
                    <div class="sidebar-new-title">{{ __('Place/Location Management') }}</div>
                    @canany(['currency-list', 'currency-create', 'currency-update', 'currency-delete'])
                        <li class="sidebar-item">
                            <a href="{{ route('currency.index') }}" class='sidebar-link'>
                                <i class="bi bi-cash-stack"></i>
                                <span class="menu-item">{{ __('Currencies') }}</span>
                            </a>
                        </li>
                    @endcanany

                    @canany(['country-list', 'country-create', 'country-update', 'country-delete'])
                        <li class="sidebar-item">
                            <a href="{{ route('countries.index') }}" class='sidebar-link'>
                                <i class="bi bi-globe"></i>
                                <span class="menu-item">{{ __('Countries') }}</span>
                            </a>
                        </li>
                    @endcanany

                    @canany(['state-list', 'state-create', 'state-update', 'state-delete'])
                        <li class="sidebar-item">
                            <a href="{{ route('states.index') }}" class='sidebar-link'>
                                <i class="fa fa-map-marked-alt"></i>
                                <span class="menu-item">{{ __('States') }}</span>
                            </a>
                        </li>
                    @endcanany

                    @canany(['city-list', 'city-create', 'city-update', 'city-delete'])
                        <li class="sidebar-item">
                            <a href="{{ route('cities.index') }}" class='sidebar-link'>
                                <i class="fa fa-map-marker-alt"></i>
                                <span class="menu-item">{{ __('Cities') }}</span>
                            </a>
                        </li>
                    @endcanany

                    <!--@canany(['area-list', 'area-create', 'area-update', 'area-delete'])-->
                    <!--    <li class="sidebar-item">-->
                    <!--        <a href="{{ route('area.index') }}" class='sidebar-link'>-->
                    <!--            <i class="fa fa-map-marker"></i>-->
                    <!--            <span class="menu-item">{{ __('Areas') }}</span>-->
                    <!--        </a>-->
                    <!--    </li>-->
                    <!--@endcanany-->
                @endcanany

                @canany(['report-reason-list', 'report-reason-create', 'report-reason-update', 'report-reason-delete',
                    'user-reports-list'])
                    <div class="sidebar-new-title">{{ __('Reports Management') }}</div>
                    @canany(['report-reason-list', 'report-reason-create', 'report-reason-update', 'report-reason-delete'])
                        <li class="sidebar-item">
                            <a href="{{ route('report-reasons.index') }}" class='sidebar-link'>
                                <i class="bi bi-flag"></i>
                                <span class="menu-item">{{ __('Report Reasons') }}</span>
                            </a>
                        </li>
                    @endcanany

                    @canany(['user-reports-list'])
                        <li class="sidebar-item">
                            <a href="{{ route('report-reasons.user-reports.index') }}" class='sidebar-link'>
                                <i class="bi bi-person"></i>
                                <span class="menu-item">{{ __('User Reports') }}</span>
                            </a>
                        </li>
                    @endcanany
                @endcanany


                <div class="sidebar-new-title">{{ __('Promotional Management') }}</div>
                @canany(['notification-list', 'notification-create', 'notification-update', 'notification-delete'])
                    <li class="sidebar-item">
                        <a href="{{ url('notification') }}" class='sidebar-link'>
                            <i class="bi bi-bell"></i>
                            <span class="menu-item">{{ __('Send Notification') }}</span>
                        </a>
                    </li>
                @endcanany

                @can('customer-list')
                    <div class="sidebar-new-title">{{ __('Customers') }}</div>
                    <li class="sidebar-item">
                        <a href="{{ url('customer') }}" class='sidebar-link'>
                            <i class="bi bi-people"></i>
                            <span class="menu-item">{{ __('Customers') }}</span>
                        </a>
                    </li>
                @endcan

                @canany(['role-list', 'role-create', 'role-update', 'role-delete', 'staff-list', 'staff-create',
                    'staff-update', 'staff-delete'])
                    <div class="sidebar-new-title">{{ __('Staff Management') }}</div>
                    @canany(['role-list', 'role-create', 'role-update', 'role-delete'])
                        <li class="sidebar-item">
                            <a href="{{ route('roles.index') }}" class='sidebar-link'>
                                <i class="bi bi-person-bounding-box"></i>
                                <span class="menu-item">{{ __('Role') }}</span>
                            </a>
                        </li>
                    @endcanany
                    @canany(['staff-list', 'staff-create', 'staff-update', 'staff-delete'])
                        <li class="sidebar-item">
                            <a href="{{ route('staff.index') }}" class='sidebar-link'>
                                <i class="bi bi-person-badge"></i>
                                <span class="menu-item">{{ __('Staff Management') }}</span>
                            </a>
                        </li>
                    @endcanany
                @endcanany
                @canany(['blog-list', 'blog-create', 'blog-update', 'blog-delete', 'news-list', 'news-create',
                    'news-update', 'news-delete'])
                    <div class="sidebar-new-title">{{ __('Content Management') }}</div>
                    @canany(['blog-list', 'blog-create', 'blog-update', 'blog-delete'])
                        <li class="sidebar-item">
                            <a href="{{ route('blog.index') }}" class='sidebar-link'>
                                <i class="bi bi-pencil"></i>
                                <span class="menu-item">{{ __('Blogs') }}</span>
                            </a>
                        </li>
                    @endcanany
                    @canany(['news-list', 'news-create', 'news-update', 'news-delete'])
                        <li class="sidebar-item">
                            <a href="{{ route('news.index') }}" class='sidebar-link'>
                                <i class="bi bi-newspaper"></i>
                                <span class="menu-item">{{ __('News') }}</span>
                            </a>
                        </li>
                    @endcanany
                @endcanany

                @canany(['faq-create', 'faq-list', 'faq-update', 'faq-delete'])
                    <div class="sidebar-new-title">{{ __('FAQ') }}</div>
                    <li class="sidebar-item">
                        <a href="{{ route('faq.index') }}" class='sidebar-link'>
                            <i class="bi bi-question-square-fill"></i>
                            <span class="menu-item">{{ __('FAQs') }}</span>
                        </a>
                    </li>
                @endcanany

                @canany(['user-queries-list'])
                    <div class="sidebar-new-title">{{ __('Web') }}</div>
                    <li class="sidebar-item">
                        <a href="{{ route('contact-us.index') }}" class='sidebar-link'>
                            <i class="bi bi-person-bounding-box"></i>
                            <span class="menu-item">{{ __('User Queries') }}</span>
                        </a>
                    </li>
                @endcanany
                @canany(['settings-update'])
                    <div class="sidebar-new-title">{{ __('System Settings') }}</div>
                    @can('settings-update')
                        <li class="sidebar-item">
                            <a href="{{ route('settings.index') }}" class='sidebar-link'>
                                <i class="bi bi-gear"></i>
                                <span class="menu-item">{{ __('Settings') }}</span>
                            </a>
                        </li>
                    @endcan
                    @if (\Illuminate\Support\Facades\Auth::user()->hasRole('Super Admin'))
                        <li class="sidebar-item">
                            <a href="{{ route('system-update.index') }}" class='sidebar-link'>
                                <i class="bi bi-laptop"></i>
                                <span class="menu-item">{{ __('System Update') }}</span>
                            </a>
                        </li>
                    @endif
                @endcanany
            



</ul>
        </div>
    </div>
</div>


<!-- CA_HUBB_SIDEBAR_SCROLL_FIX_START -->
<script>
(function () {
    const KEY = 'caHubbSidebarScroll';

    function wrapper() {
        return document.querySelector('#sidebar .sidebar-wrapper');
    }

    function save() {
        const el = wrapper();
        if (!el) return;

        localStorage.setItem(KEY, String(el.scrollTop));
    }

    function restore() {
        const el = wrapper();
        if (!el) return;

        const value = parseInt(localStorage.getItem(KEY) || '0', 10);

        if (!isNaN(value) && value > 0) {
            el.scrollTop = value;
        }
    }

    function init() {
        const el = wrapper();
        const sidebar = document.querySelector('#sidebar');

        if (!el || !sidebar) {
            setTimeout(init, 100);
            return;
        }

        restore();

        el.addEventListener('scroll', save, { passive: true });
        el.addEventListener('wheel', function () {
            setTimeout(save, 20);
        }, { passive: true });

        sidebar.addEventListener('mousedown', function (e) {
            if (e.target.closest('a[href]')) {
                save();
            }
        }, true);

        sidebar.addEventListener('click', function (e) {
            if (e.target.closest('a[href]')) {
                save();
            }
        }, true);

        window.addEventListener('beforeunload', save);

        // PerfectScrollbar/Laravel JS may reset scroll after load,
        // so force restore for a short period.
        let count = 0;

        const timer = setInterval(function () {
            restore();
            count++;

            if (count >= 20) {
                clearInterval(timer);
            }
        }, 150);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>
<!-- CA_HUBB_SIDEBAR_SCROLL_FIX_END -->

