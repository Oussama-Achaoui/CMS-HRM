<ul class="workspace-nav-list @if ($nested ?? false) workspace-nav-nested @endif" role="list">
    @foreach ($links as $link)
        @php [$label, $name, $icon, $pattern] = $link; @endphp
        <li>
            <a href="{{ route($name, $link[4] ?? []) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>
                <i class="ph ph-{{ $icon }}" aria-hidden="true"></i><span>{{ $label }}</span>
            </a>
        </li>
    @endforeach
</ul>
