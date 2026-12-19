{{--
    The inside of the cover on the log-in and sign-up pages: a short welcome (the slot), the quill,
    and the link to the other page.
--}}
@props(['title', 'linkLead', 'linkHref', 'linkText'])

<div class="flex h-full flex-col">
    <p class="font-quote text-sm tracking-widest text-(--ink-soft) uppercase">Library card</p>
    <h2 class="font-quote text-3xl">{{ $title }}</h2>
    <p class="mt-3 text-sm leading-relaxed text-(--ink-soft)">{{ $slot }}</p>

    <svg viewBox="0 0 64 64" class="mt-auto h-24 w-24 self-center text-tuwaiq-orange/70" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M52 8C36 10 22 24 18 44l-5 13 13-5c20-4 34-18 36-34-4 2-8 2-10-10z"/>
        <path d="M18 44c8-10 18-18 30-26"/>
        <path d="M8 56h12"/>
    </svg>

    <p class="mt-4 text-sm">
        {{ $linkLead }} <a href="{{ $linkHref }}" class="font-semibold text-tuwaiq-purple hover:underline dark:text-tuwaiq-orange">{{ $linkText }} ›</a>
    </p>
</div>
