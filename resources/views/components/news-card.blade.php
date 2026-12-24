@props(['post'])

<article class="flex flex-col h-full bg-light-surface border border-light-outline-variant rounded-md overflow-hidden">
    <a href="{{ route('posts.show', $post->slug) }}" class="flex flex-col h-full hover:bg-light-surface-container-low transition-colors duration-state-change">
        @if ($post->image_url)
            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full aspect-[4/3] object-cover">
        @endif
        <div class="p-6 flex flex-col gap-2">
            <span class="font-label text-label-sm text-light-primary">{{ $post->category }} · {{ $post->date }}</span>
            <h3 class="font-headline text-title-lg text-light-on-surface">{{ $post->title }}</h3>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $post->excerpt }}</p>
        </div>
    </a>
</article>
