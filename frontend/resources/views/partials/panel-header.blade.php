@php
    $headerRole = ($role ?? 'owner') === 'kasir' ? 'kasir' : 'owner';
    $headerUser = auth($headerRole)->user() ?? auth()->user();
    $resolvedName = trim((string) ($userName ?? $headerUser?->name ?? ucfirst($headerRole)));
    if ($resolvedName === '') {
        $resolvedName = ucfirst($headerRole);
    }
    $resolvedInitial = strtoupper(mb_substr($resolvedName, 0, 1));
    $resolvedRoleLabel = $roleLabel ?? ($headerRole === 'kasir' ? 'Kasir' : 'Owner');
    $resolvedHeaderClass = trim((string) ($headerClass ?? ''));
@endphp

<header class="header {{ $resolvedHeaderClass }}">

    <div>
        <h1>{{ $title ?? '' }}</h1>
        @if(!empty($subtitle))
            <p>{{ $subtitle }}</p>
        @endif
    </div>

    <div class="header-right">

        <div class="date">
            <span data-kk-live-datetime data-kk-prefix="📅 ">📅 {{ now()->locale('id')->translatedFormat('l, d F Y • H:i:s') }} WIB</span>
        </div>

        @include('partials.notification-bell', ['role' => $headerRole])

        <div class="profile">
            <div class="profile-circle">{{ $resolvedInitial }}</div>
            <div class="profile-info">
                <strong>{{ $resolvedName }}</strong>
                <br>
                <span>{{ $resolvedRoleLabel }}</span>
            </div>
        </div>

    </div>

</header>
