{{--
    An already-open book for pages that are not the quotes themselves (log in, sign up).
    Left slot = the inside of the cover, default slot = the right page.
--}}
@props(['title' => ''])

<div class="book-area">
    <div class="book is-open no-anim" @if ($title !== '') aria-label="{{ $title }}" @endif>
        <div class="book-inner">
            <div class="book-spread">
                <div class="page-spacer" aria-hidden="true"></div>
                <section class="page page-right page-enter overflow-auto p-6 md:p-8">
                    {{ $slot }}
                </section>
            </div>

            <div class="book-cover">
                <div class="cover-face cover-front" aria-hidden="true"></div>
                <div class="cover-face cover-back">
                    {{ $left ?? '' }}
                </div>
            </div>
        </div>
    </div>
</div>
