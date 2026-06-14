@once
    <script src="{{ asset('vendor/laravel-components/js/asset-loader.js') }}" defer></script>
    <script src="{{ asset('vendor/laravel-components/js/table-index.js') }}" defer></script>
@endonce

<div {{ $attributes->class([data_get($classMap, 'wrapper')]) }}
    x-data="window.createLaravelComponentsTableIndex
        ? window.createLaravelComponentsTableIndex()
        : {
            factoryName: 'createLaravelComponentsTableIndex',
            assetPath: @js(asset('vendor/laravel-components/js/table-index.js')),
            init() {
                window.bootstrapLaravelComponentsFallback(this, {
                    factoryName: this.factoryName,
                    assetPath: this.assetPath,
                    componentTag: 'x-comp::table-index',
                    factoryArgs: () => undefined,
                });
            },
        }">
    <div class="{{ data_get($classMap, 'tableWrapper') }}">
        <table class="{{ data_get($classMap, 'table') }}">
            <thead>
                <tr class="{{ data_get($classMap, 'headRow') }}">
                    @if ($showIndex)
                        <th class="{{ $verticalAlignClass }} {{ $resolvedCellPaddingXClass }} {{ $resolvedCellPaddingYClass }} {{ $cellWrapClass }} {{ data_get($classMap, 'headCell') }} text-center"
                            @if (filled($resolvedIndexWidth)) style="width: {{ $resolvedIndexWidth }}; min-width: {{ $resolvedIndexWidth }};" @endif>
                            {{ $indexHeader }}
                        </th>
                    @endif

                    @foreach ($normalizedColumns as $column)
                        <th
                            class="{{ $verticalAlignClass }} {{ $column['textAlignClass'] }} {{ $resolvedCellPaddingXClass }} {{ $resolvedCellPaddingYClass }} {{ $cellWrapClass }} {{ data_get($classMap, 'headCell') }}">
                            @if ($column['sortable'])
                                <x-comp::link :url="$sortUrlForColumn($column)" variant="info" tone="soft" :icon="$sortIconForColumn($column)"
                                    iconPosition="trailing">
                                    {{ $column['label'] }}
                                </x-comp::link>
                            @else
                                {{ $column['label'] }}
                            @endif
                        </th>
                    @endforeach

                    @if ($hasRowActions())
                        <th
                            class="{{ $verticalAlignClass }} {{ $resolvedCellPaddingXClass }} {{ $resolvedCellPaddingYClass }} {{ $cellWrapClass }} {{ data_get($classMap, 'headActionCell') }}">
                        </th>
                    @endif
                </tr>
            </thead>

            <tbody class="{{ data_get($classMap, 'body') }}">
                @forelse ($dataList as $row)
                    <tr class="{{ $resolvedRowHoverClass }}">
                        @if ($showIndex)
                            <td class="{{ $verticalAlignClass }} {{ $resolvedCellPaddingXClass }} {{ $resolvedCellPaddingYClass }} {{ $cellWrapClass }} {{ data_get($classMap, 'indexCell') }}"
                                @if (filled($resolvedIndexWidth)) style="width: {{ $resolvedIndexWidth }}; min-width: {{ $resolvedIndexWidth }};" @endif>
                                {{ $rowNumber($loop->iteration) }}
                            </td>
                        @endif

                        @foreach ($normalizedColumns as $column)
                            @php
                                $cellPresentation = $resolveCellPresentation($column, $row);
                            @endphp
                            <td
                                class="{{ $verticalAlignClass }} {{ $column['textAlignClass'] }} {{ $column['fontWeightClass'] }} {{ $column['textColorClass'] }} {{ $column['cellBackgroundColorClass'] }} {{ $resolvedCellPaddingXClass }} {{ $resolvedCellPaddingYClass }} {{ $cellWrapClass }}">
                                @if ($cellPresentation['resolvedValueType'] === 'bool')
                                    @if ($cellPresentation['resolvedBooleanValue'])
                                        <x-icon :name="$column['boolTrueIcon']" class="h-5 w-5" />
                                    @elseif (filled($column['boolFalseIcon']))
                                        <x-icon :name="$column['boolFalseIcon']" class="h-5 w-5" />
                                    @endif
                                @elseif ($cellPresentation['useBadge'])
                                    <x-comp::badge :variant="$cellPresentation['badgePresentation']['variant']" :tone="$cellPresentation['badgePresentation']['tone']">
                                        {{ $cellPresentation['displayValue'] }}
                                    </x-comp::badge>
                                @elseif ($cellPresentation['allowLink'] && filled($cellPresentation['resolvedLinkUrl']))
                                    <x-comp::link :url="$cellPresentation['resolvedLinkUrl']" :new-tab="$column['linkNewTab']" :variant="$column['linkVariant']" :tone="$column['linkTone']">
                                        {{ $cellPresentation['displayValue'] }}
                                    </x-comp::link>
                                @elseif (filled($cellPresentation['resolvedTooltipText']))
                                    <span title="{{ $cellPresentation['resolvedTooltipText'] }}">{{ $cellPresentation['displayValue'] }}</span>
                                @else
                                    {{ $cellPresentation['displayValue'] }}
                                @endif
                            </td>
                        @endforeach

                        @if ($hasRowActions())
                            @php
                                $rowActions = $actionsForRow($row);
                            @endphp
                            <td class="{{ $verticalAlignClass }} {{ $resolvedCellPaddingXClass }} {{ $resolvedCellPaddingYClass }} {{ $cellWrapClass }} {{ data_get($classMap, 'rowActionCell') }}">
                                <div class="{{ data_get($classMap, 'rowActionContainer') }}">
                                    @foreach ($rowActions as $action)
                                        @php
                                            $isIconOnly = filled($action['icon']);
                                        @endphp
                                        @if ($action['type'] === 'link')
                                            <x-comp::link :url="$action['url']" :new-tab="$action['newTab']" :variant="$action['variant']"
                                                :tone="$action['tone']" :icon="$action['icon']" :icon-only="$isIconOnly"
                                                :aria-label="$action['text']">
                                                {{ $action['text'] }}
                                            </x-comp::link>
                                        @elseif ($action['type'] === 'modal')
                                            <x-comp::link url="#" :variant="$action['variant']" :tone="$action['tone']"
                                                :icon="$action['icon']" :icon-only="$isIconOnly" :aria-label="$action['text']"
                                                data-lc-table-index-modal-trigger="true"
                                                data-modal-id="{{ $action['id'] }}"
                                                data-row-id="{{ $action['rowId'] }}">
                                                {{ $action['text'] }}
                                            </x-comp::link>
                                        @elseif ($action['type'] === 'post')
                                            <form method="POST" action="{{ $action['url'] }}" class="inline-flex items-center"
                                                data-lc-table-index-post-form="true"
                                                data-confirm-title="{{ $action['confirmTitle'] }}"
                                                data-confirm-text="{{ $action['confirmText'] }}">
                                                @csrf
                                                <button type="submit" class="hidden"></button>
                                                <x-comp::link url="#" :variant="$action['variant']" :tone="$action['tone']"
                                                    :icon="$action['icon']" :icon-only="$isIconOnly" :aria-label="$action['text']"
                                                    data-lc-table-index-post-trigger="true">
                                                    {{ $action['text'] }}
                                                </x-comp::link>
                                            </form>
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $emptyColspan() }}"
                            class="{{ $verticalAlignClass }} {{ $resolvedCellPaddingXClass }} {{ $resolvedCellPaddingYClass }} {{ $cellWrapClass }} {{ data_get($classMap, 'emptyCell') }}">
                            {{ $emptyText }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="{{ data_get($classMap, 'footer.container') }}">
        @if ($isPaginator())
            <div class="{{ data_get($classMap, 'footer.paginatorWrap') }}">
                <form method="GET">
                    @foreach (request()->query() as $queryKey => $queryValue)
                        @if (in_array($queryKey, ['rows', 'page'], true))
                            @continue
                        @endif

                        @if (is_scalar($queryValue))
                            <input type="hidden" name="{{ $queryKey }}" value="{{ $queryValue }}">
                        @endif
                    @endforeach

                    <div class="{{ data_get($classMap, 'footer.rowsControlWrap') }}">
                        <span class="{{ data_get($classMap, 'footer.rowsControlLabel') }}">Tampilkan:</span>
                        <x-comp::select :id="$rowsControlId" name="rows" label="Rows" :label-hidden="true"
                            aria-label="Rows per page" :options="$rowsPerPageSelectOptions()" :value="$activeRowsPerPage"
                            :class="data_get($classMap, 'footer.rowsControlSelect')"
                            onchange="this.form.submit()" />
                    </div>
                </form>

                <div class="{{ data_get($classMap, 'footer.paginationWrap') }}">
                    @php
                        $resolvedPaginationData = $paginationDataList()->withQueryString();
                    @endphp

                    @if ($resolvedPaginationData->hasPages())
                        {{ $resolvedPaginationData->links($paginationView()) }}
                    @else
                        <p class="{{ data_get($classMap, 'footer.summaryText') }}">
                            Total: {{ $displayTotal() }}
                        </p>
                    @endif
                </div>
            </div>
        @else
            <div class="{{ data_get($classMap, 'footer.summaryWrap') }}">
                <p class="{{ data_get($classMap, 'footer.summaryText') }}">
                    {{ $summaryText() }}
                </p>
            </div>
        @endif
    </div>
</div>
