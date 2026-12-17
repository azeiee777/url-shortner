@php
    $tools = [
        ['tools.qr-code', 'ink', 'QR code generator', 'Your colours, your logo. PNG, or SVG for print.'],
        ['tools.whatsapp-qr', 'mint', 'WhatsApp link and QR', 'One tap or one scan opens a chat with you.'],
        ['tools.utm-builder', 'marigold', 'UTM builder', 'Tag a link so analytics knows where each visit came from.'],
        ['tools.campaign-links', 'coral', 'Campaign links', 'One link per placement shows you which one works.'],
        ['celebration.index', 'iris', 'Celebration pages', 'Turn a result into a page the family can open.'],
    ];
    $tools = array_values(array_filter($tools, fn ($tool) => !request()->routeIs($tool[0])));
@endphp
<div class="toolbox {{ count($tools) === 4 ? 'four' : '' }}">
    @foreach($tools as [$route, $tone, $label, $copy])
    <a class="tone-{{ $tone }}" href="{{ route($route) }}">
        <div><span class="go"><x-icon name="arrow-right"/></span><h3>{{ $label }}</h3><p>{{ $copy }}</p></div>
        <div class="show show-{{ ['tools.qr-code' => 'qr', 'tools.whatsapp-qr' => 'chat', 'tools.utm-builder' => 'tags', 'tools.campaign-links' => 'placements', 'celebration.index' => 'score'][$route] }}" aria-hidden="true">
            @switch($route)
                @case('tools.qr-code')@foreach(['#101014', '#4329d0', '#b3311a'] as $colour)<span style="--c:{{ $colour }}">@include('partials.sample-qr')</span>@endforeach @break
                @case('tools.whatsapp-qr')<span>Hi, is the blue one in stock in M?</span><span>Yes! Shall I keep one for you?</span>@break
                @case('tools.utm-builder')@foreach(['source' => 'instagram', 'medium' => 'social', 'campaign' => 'diwali'] as $tag => $value)<span><b>utm_{{ $tag }}</b>={{ $value }}</span>@endforeach @break
                @case('tools.campaign-links')@foreach(['/diwali-story' => '86%', '/diwali-poster' => '41%'] as $name => $width)<span style="--w:{{ $width }}">{{ $name }}<i></i></span>@endforeach @break
                @case('celebration.index')<b>94%</b><small>Congratulations, Priya</small>@break
            @endswitch
        </div>
    </a>
    @endforeach
</div>
