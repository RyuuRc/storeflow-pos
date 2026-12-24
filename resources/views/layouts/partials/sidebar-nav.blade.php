<ul class="nav nav-pills flex-column gap-1">
    <li class="nav-item">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span>{{ __('Dashboard') }}</span>
        </a>
    </li>

    <li class="nav-item mt-2">
        <div class="text-uppercase text-white-50 px-2 mb-1" style="font-size: 0.68rem; letter-spacing: 0.06em;">{{ __('Operations') }}</div>
    </li>
    <li class="nav-item">
        <a href="{{ route('pos.index') }}" class="nav-link {{ request()->routeIs('pos.*') ? 'active' : '' }}">
            <i class="bi bi-cart-check"></i>
            <span>{{ __('Point of Sale') }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('sales.index') }}" class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            <span>{{ __('Sales History') }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="bi bi-graph-up-arrow"></i>
            <span>{{ __('Reports') }}</span>
        </a>
    </li>

    <li class="nav-item mt-2">
        <div class="text-uppercase text-white-50 px-2 mb-1" style="font-size: 0.68rem; letter-spacing: 0.06em;">{{ __('Catalog') }}</div>
    </li>
    <li class="nav-item">
        <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i>
            <span>{{ __('Categories') }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i>
            <span>{{ __('Products & Stock') }}</span>
        </a>
    </li>

    <li class="nav-item mt-2">
        <div class="text-uppercase text-white-50 px-2 mb-1" style="font-size: 0.68rem; letter-spacing: 0.06em;">{{ __('Account') }}</div>
    </li>
    <li class="nav-item">
        <a href="{{ route('settings.edit') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            <span>{{ __('Store Settings') }}</span>
        </a>
    </li>
</ul>
