@props(['eyebrow' => null, 'title', 'text' => null, 'align' => 'center', 'light' => false, 'tag' => 'h2'])
<div {{ $attributes->merge(['class' => 'section-heading text-' . ($align === 'center' ? 'center' : 'start') . ($light ? ' is-light' : '')]) }} data-reveal>
    @if($eyebrow){{ t($eyebrow, [], 'p', 'eyebrow') }}@endif
    {{ t($title, [], $tag, 'section-title') }}
    <span class="ornament" aria-hidden="true"><span></span><i></i><span></span></span>
    @if($text){{ t($text, [], 'p', 'section-lead') }}@endif
</div>
