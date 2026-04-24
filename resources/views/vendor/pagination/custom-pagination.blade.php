@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" style="display: flex; justify-content: center; align-items: center;">
        <ul style="display: flex; list-style: none; padding: 0; margin: 0; align-items: center; gap: 8px;">
            {{-- Previous Page Link --}}
            <li>
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')"
                   style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; text-decoration: none; color: {{ $paginator->onFirstPage() ? '#D1D5DB' : '#6B7280' }}; cursor: {{ $paginator->onFirstPage() ? 'not-allowed' : 'pointer' }};">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                    </svg>
                </a>
            </li>

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li style="color: #6B7280; padding: 6px 4px;"><span>{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active" aria-current="page">
                                <span style="display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; background-color: #F59E0B; color: white; border-radius: 50%; font-weight: 600; font-size: 14px;">{{ $page }}</span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}" style="display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; color: #6B7280; text-decoration: none; font-size: 14px; border-radius: 50%; transition: background-color 0.2s;"
                                   onmouseover="this.style.backgroundColor='#F3F4F6'" onmouseout="this.style.backgroundColor='transparent'">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            <li>
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')"
                   style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; text-decoration: none; color: {{ !$paginator->hasMorePages() ? '#D1D5DB' : '#6B7280' }}; cursor: {{ !$paginator->hasMorePages() ? 'not-allowed' : 'pointer' }};">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                    </svg>
                </a>
            </li>
        </ul>
    </nav>
@endif