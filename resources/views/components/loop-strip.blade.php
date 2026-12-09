@props(['items', 'label', 'partners' => false])

<section {{ $attributes->class(['loop-strip', 'loop-strip--partners' => $partners]) }} aria-label="{{ $label }}">
    <div class="loop-strip__viewport" tabindex="0" role="group" aria-label="{{ $label }}">
        <div class="loop-strip__track">
            @for ($copy = 0; $copy < 2; $copy++)
                <ul class="loop-strip__list" @if ($copy > 0) aria-hidden="true" @endif>
                    @foreach ($items as $name => $mark)
                        @if ($partners)
                            <li class="loop-strip__item partner-wordmark {{ $mark[1] }}">
                                @svg($mark[0], 'size-7 shrink-0 sm:size-9 lg:size-11', ['aria-hidden' => 'true'])
                                {{ $name }}
                            </li>
                        @else
                            <li class="loop-strip__item">
                                {{ $name }}
                                <span class="loop-strip__separator" aria-hidden="true">✦</span>
                            </li>
                        @endif
                    @endforeach
                </ul>
            @endfor
        </div>
    </div>
</section>
