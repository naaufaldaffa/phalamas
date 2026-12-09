@props(['items', 'label', 'partners' => false])

<section {{ $attributes->class(['loop-strip', 'loop-strip--partners' => $partners]) }} aria-label="{{ $label }}">
    <div class="loop-strip__viewport" tabindex="0" role="group" aria-label="{{ $label }}">
        <div class="loop-strip__track">
            @for ($copy = 0; $copy < 2; $copy++)
                <ul class="loop-strip__list" @if ($copy > 0) aria-hidden="true" @endif>
                    @foreach ($items as $name => $icon)
                        <li class="loop-strip__item">
                            @if ($icon)
                                @svg('heroicon-o-' . $icon, 'size-7 shrink-0', ['aria-hidden' => 'true'])
                            @endif
                            {{ $name }}
                            @unless ($partners)
                                <span class="loop-strip__separator" aria-hidden="true">✦</span>
                            @endunless
                        </li>
                    @endforeach
                </ul>
            @endfor
        </div>
    </div>
</section>
