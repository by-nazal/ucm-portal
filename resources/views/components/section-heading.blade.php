@props(['label' => null, 'title', 'description' => null, 'align' => 'left', 'dark' => false])

<div class="flex flex-col gap-2 {{ $align === 'center' ? 'items-center text-center' : '' }} {{ $attributes->get('class') }}">
    @if($label)
        <span class="font-label text-label-md {{ $dark ? 'text-warm-gold' : 'text-light-primary' }} uppercase tracking-wider">{{ $label }}</span>
    @endif
    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg {{ $dark ? 'text-light-on-primary' : 'text-light-on-surface' }} text-balance">
        {{ $title }}
    </h2>
    @if($description)
        <p class="font-body text-body-md {{ $dark ? 'text-light-on-primary/90' : 'text-light-on-surface-variant' }} max-w-prose text-pretty">
            {{ $description }}
        </p>
    @endif
</div>
