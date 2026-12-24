@php
    $currentLocale = app()->getLocale();
    $languages = [
        'en' => ['short' => 'EN', 'label' => 'English'],
        'id' => ['short' => 'ID', 'label' => 'Bahasa Indonesia'],
        'ja' => ['short' => 'JA', 'label' => '日本語'],
    ];
    $buttonClass = $dark ?? false ? 'btn-outline-light' : 'btn-outline-secondary';
@endphp
<div class="dropdown">
    <button
        class="btn btn-sm {{ $buttonClass }} dropdown-toggle d-inline-flex align-items-center gap-1"
        type="button"
        data-bs-toggle="dropdown"
        aria-expanded="false"
        title="{{ __('Language') }}"
    >
        <i class="bi bi-translate"></i>
        <span>{{ $languages[$currentLocale]['short'] ?? 'EN' }}</span>
    </button>
    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
        @foreach ($languages as $code => $info)
            <li>
                <form method="POST" action="{{ route('locale.switch', $code) }}">
                    @csrf
                    <button type="submit" class="dropdown-item d-flex align-items-center justify-content-between gap-3 {{ $currentLocale === $code ? 'active' : '' }}">
                        <span>{{ $info['label'] }}</span>
                        <span class="small opacity-75">{{ $info['short'] }}</span>
                    </button>
                </form>
            </li>
        @endforeach
    </ul>
</div>
