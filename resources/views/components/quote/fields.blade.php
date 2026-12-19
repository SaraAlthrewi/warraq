{{--
    The two fields of a quote: the text and its chapter (FR-05, FR-08, NFR-05).
    useOld says whether old() input (after a validation error) belongs to this form.
--}}
@props(['content' => '', 'selectedMood' => null, 'idPrefix', 'useOld' => true])

@php
    $contentValue = $useOld ? old('content', $content) : $content;
    $moodValue = $useOld ? old('mood', $selectedMood) : $selectedMood;
@endphp

<div>
    <label for="{{ $idPrefix }}-content" class="label">Your quote</label>
    <textarea id="{{ $idPrefix }}-content" name="content" rows="4" required minlength="3" maxlength="155" dir="auto"
        data-counter="{{ $idPrefix }}-count" placeholder="Write your quote…"
        class="input resize-none font-quote text-lg">{{ $contentValue }}</textarea>
    <div class="flex items-center justify-between">
        <p class="hint">3–155 characters.</p>
        <p class="hint" id="{{ $idPrefix }}-count" aria-live="polite"></p>
    </div>
    @if ($useOld)
        @error('content')
            <p class="error">{{ $message }}</p>
        @enderror
    @endif
</div>

<fieldset>
    <legend class="label">Chapter</legend>
    <div class="flex flex-wrap gap-2">
        @foreach (\App\Enums\Mood::cases() as $option)
            <label>
                <input type="radio" name="mood" value="{{ $option->value }}" class="peer sr-only" required @checked($moodValue === $option->value)>
                <span class="chip">{{ $option->icon() }} {{ $option->label() }}</span>
            </label>
        @endforeach
    </div>
    <p class="hint">Pick the mood that fits best; every quote lives in one chapter.</p>
    @if ($useOld)
        @error('mood')
            <p class="error">{{ $message }}</p>
        @enderror
    @endif
</fieldset>
