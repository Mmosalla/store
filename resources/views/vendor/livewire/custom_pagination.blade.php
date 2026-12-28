@php
    if (! isset($scrollTo)) {
        $scrollTo = 'body';
    }

    $scrollIntoViewJsSnippet = ($scrollTo !== false)
        ? <<<JS
           (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()
        JS
        : '';
@endphp

<div>
    @if ($paginator->hasPages())
        <nav class="pagination-bar">

            {{-- Pagination Information --}}
            <div class="pagination-info">
                نمایش
                <strong>{{ $paginator->firstItem() ?? 0 }}</strong>
                تا
                <strong>{{ $paginator->lastItem() ?? 0 }}</strong>
                از
                <strong>{{ $paginator->total() }}</strong>
                کاربر
            </div>

            <ul class="pagination">

                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <li>
                <span class="page-btn disabled"
                      aria-disabled="true"
                      aria-label="قبلی">
                    <svg class="ico">
                        <use href="#i-angle-right"/>
                    </svg>
                    <span class="label-text">قبلی</span>
                </span>
                    </li>
                @else
                    <li>
                        <button
                            type="button"
                            dusk="previousPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}"
                            class="page-btn"
                            wire:click="previousPage('{{ $paginator->getPageName() }}')"
                            x-on:click="{{ $scrollIntoViewJsSnippet }}"
                            wire:loading.attr="disabled"
                            aria-label="قبلی">

                            <svg class="ico">
                                <use href="#i-angle-right"/>
                            </svg>
                            <span class="label-text">قبلی</span>
                        </button>
                    </li>
                @endif


                {{-- Pagination Elements --}}
                @foreach ($elements as $element)

                    {{-- Three Dots Separator --}}
                    @if (is_string($element))
                        <li>
                            <span class="page-dots">{{ $element }}</span>
                        </li>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)

                            @if ($page == $paginator->currentPage())
                                <li
                                    class="active"
                                    wire:key="paginator-{{ $paginator->getPageName() }}-page-{{ $page }}"
                                    aria-current="page">

                                    <span class="page-btn">{{ $page }}</span>
                                </li>
                            @else
                                <li
                                    wire:key="paginator-{{ $paginator->getPageName() }}-page-{{ $page }}">

                                    <button
                                        type="button"
                                        class="page-btn"
                                        wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                                        x-on:click="{{ $scrollIntoViewJsSnippet }}">

                                        {{ $page }}
                                    </button>
                                </li>
                            @endif

                        @endforeach
                    @endif

                @endforeach


                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <li>
                        <button
                            type="button"
                            dusk="nextPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}"
                            class="page-btn"
                            wire:click="nextPage('{{ $paginator->getPageName() }}')"
                            x-on:click="{{ $scrollIntoViewJsSnippet }}"
                            wire:loading.attr="disabled"
                            aria-label="بعدی">

                            <span class="label-text">بعدی</span>
                            <svg class="ico">
                                <use href="#i-angle-left"/>
                            </svg>
                        </button>
                    </li>
                @else
                    <li>
                <span
                    class="page-btn disabled"
                    aria-disabled="true"
                    aria-label="بعدی">

                    <span class="label-text">بعدی</span>
                    <svg class="ico">
                        <use href="#i-angle-left"/>
                    </svg>
                </span>
                    </li>
                @endif

            </ul>

        </nav>
    @endif
</div>

