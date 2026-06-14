<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\View\Components;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator as LengthAwarePaginatorContract;
use Illuminate\Contracts\Pagination\Paginator as PaginatorContract;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Number;
use Illuminate\View\Component;
use Indrahulu\LaravelComponents\Concerns\ResolvesThemeClasses;
use Stringable;
use Throwable;
use UnitEnum;

class TableIndex extends Component
{
    use ResolvesThemeClasses;

    public bool $showIndex = true;

    public string $indexHeader = '';

    public string $emptyText = 'Data belum tersedia.';

    public bool $wrapText = false;

    public bool $rowHover = true;

    public array $normalizedColumns = [];

    public array $normalizedRowActions = [];

    public string $verticalAlignClass = 'align-middle';

    public ?string $resolvedIndexWidth = null;

    public string $resolvedCellPaddingXClass = 'px-3';

    public string $resolvedCellPaddingYClass = 'py-2';

    public ?string $resolvedDefaultSortKey = null;

    public string $resolvedDefaultSortDirection = 'asc';

    public ?string $activeSortKey = null;

    public string $activeSortDirection = 'asc';

    public array $resolvedRowsPerPageOptions = [];

    public int $activeRowsPerPage = 10;

    public string $rowsControlId = '';

    public string $resolvedPaginationMode = 'numbered';

    public int $resolvedPaginationWindow = 2;

    public string $cellWrapClass = '';

    public string $resolvedRowHoverClass = '';

    /**
     * @var array<string, mixed>
     */
    public array $classMap = [];

    public function __construct(
        public mixed $dataList,
        public array $dataColumns,
        public array $rowActions = [],
        public array $layout = [],
        public array $sorting = [],
        public array $pagination = [],
    ) {
        $this->showIndex = (bool) Arr::get($this->layout, 'showIndex', true);
        $this->indexHeader = (string) Arr::get($this->layout, 'indexHeader', '');
        $this->emptyText = (string) Arr::get($this->layout, 'emptyText', 'Data belum tersedia.');
        $this->wrapText = (bool) Arr::get($this->layout, 'wrapText', false);
        $this->rowHover = (bool) Arr::get($this->layout, 'rowHover', true);

        $verticalAlign = (string) Arr::get($this->layout, 'verticalAlign', 'middle');
        $indexWidth = Arr::get($this->layout, 'indexWidth');
        $cellPaddingX = Arr::get($this->layout, 'cellPaddingX', 3);
        $cellPaddingY = Arr::get($this->layout, 'cellPaddingY', 3);

        $this->verticalAlignClass = $this->resolveVerticalAlignClass($verticalAlign);
        $this->resolvedIndexWidth = $this->resolveIndexWidth(is_string($indexWidth) ? $indexWidth : null);
        $this->resolvedCellPaddingXClass = $this->resolveCellPaddingClass($cellPaddingX, 'x');
        $this->resolvedCellPaddingYClass = $this->resolveCellPaddingClass($cellPaddingY, 'y');
        $this->normalizedColumns = $this->normalizeColumns($this->dataColumns);
        $this->normalizedRowActions = $this->normalizeRowActions($this->rowActions);
        $this->classMap = $this->resolveClassMap();
        $this->resolvedDefaultSortDirection = $this->resolveSortDirection(Arr::get($this->sorting, 'defaultDirection', 'asc'));
        $this->resolvedDefaultSortKey = $this->resolveActiveDefaultSortKey($this->resolveSortKey(Arr::get($this->sorting, 'defaultKey')));
        $this->resolveActiveSortState();
        $this->resolvedRowsPerPageOptions = $this->resolveRowsPerPageOptions();
        $this->activeRowsPerPage = $this->resolveActiveRowsPerPage();
        $this->rowsControlId = 'table-index-rows-'.spl_object_id($this);
        $this->resolvedPaginationMode = $this->resolvePaginationMode((string) Arr::get($this->pagination, 'mode', 'numbered'));
        $this->resolvedPaginationWindow = $this->resolvePaginationWindow((int) Arr::get($this->pagination, 'window', 2));
        $this->cellWrapClass = $this->wrapText ? '' : 'whitespace-nowrap';
        $this->resolvedRowHoverClass = $this->rowHover ? (string) data_get($this->classMap, 'row.hover') : '';
    }

    public function render(): View|Closure|string
    {
        return view('laravel-components::components.table-index');
    }

    public function isPaginator(): bool
    {
        return $this->dataList instanceof PaginatorContract;
    }

    public function isLengthAwarePaginator(): bool
    {
        return $this->dataList instanceof LengthAwarePaginatorContract;
    }

    public function paginationView(): string
    {
        return $this->shouldUseSimplePagination()
            ? 'laravel-components::pagination.simple'
            : 'laravel-components::pagination.numbered';
    }

    public function paginationDataList(): PaginatorContract
    {
        if ($this->shouldUseSimplePagination()) {
            return $this->dataList;
        }

        return $this->dataList->onEachSide($this->resolvedPaginationWindow);
    }

    public function emptyColspan(): int
    {
        return count($this->normalizedColumns) + ($this->showIndex ? 1 : 0) + ($this->hasRowActions() ? 1 : 0);
    }

    public function rowNumber(int $loopIteration): int
    {
        if (! $this->isPaginator()) {
            return $loopIteration;
        }

        $currentPage = $this->dataList->currentPage();
        $perPage = $this->dataList->perPage();

        return (($currentPage - 1) * $perPage) + $loopIteration;
    }

    public function summaryText(): string
    {
        if (! $this->isPaginator()) {
            $count = $this->collectionCount();

            return "{$count} dari {$count}";
        }

        $total = $this->displayTotal();

        if ($total === 0) {
            return '0 dari 0';
        }

        return "{$this->displayFrom()}-{$this->displayTo()} dari {$total}";
    }

    public function displayFrom(): int
    {
        if (! $this->isPaginator()) {
            return $this->collectionCount() > 0 ? 1 : 0;
        }

        if (method_exists($this->dataList, 'firstItem')) {
            return (int) ($this->dataList->firstItem() ?? 0);
        }

        return $this->displayCount() > 0 ? 1 : 0;
    }

    public function displayTo(): int
    {
        if (! $this->isPaginator()) {
            return $this->collectionCount();
        }

        if (method_exists($this->dataList, 'lastItem')) {
            return (int) ($this->dataList->lastItem() ?? 0);
        }

        return $this->displayCount();
    }

    public function displayTotal(): int
    {
        if (! $this->isPaginator()) {
            return $this->collectionCount();
        }

        if (method_exists($this->dataList, 'total')) {
            return (int) $this->dataList->total();
        }

        return $this->displayCount();
    }

    public function displayCount(): int
    {
        if (! $this->isPaginator()) {
            return $this->collectionCount();
        }

        if (method_exists($this->dataList, 'count')) {
            return (int) $this->dataList->count();
        }

        return collect($this->dataList)->count();
    }

    public function hasRowActions(): bool
    {
        return count($this->normalizedRowActions) > 0;
    }

    public function actionsForRow(mixed $row): array
    {
        return collect($this->normalizedRowActions)
            ->map(function (array $action) use ($row): ?array {
                if (! $this->isActionAuthorized($action, $row)) {
                    return null;
                }

                if ($action['type'] === 'link') {
                    $url = $this->resolveActionUrl($action['urlResolver'], $row);

                    if (! filled($url)) {
                        return null;
                    }

                    return [
                        'type' => 'link',
                        'text' => $action['text'],
                        'icon' => $action['icon'],
                        'variant' => $action['variant'],
                        'tone' => $action['tone'],
                        'url' => $url,
                        'newTab' => $action['newTab'],
                    ];
                }

                if ($action['type'] === 'modal') {
                    return [
                        'type' => 'modal',
                        'text' => $action['text'],
                        'icon' => $action['icon'],
                        'variant' => $action['variant'],
                        'tone' => $action['tone'],
                        'id' => $action['id'],
                        'rowId' => data_get($row, 'id'),
                    ];
                }

                if ($action['type'] === 'post') {
                    $url = $this->resolveActionUrl($action['urlResolver'], $row);

                    if (! filled($url)) {
                        return null;
                    }

                    return [
                        'type' => 'post',
                        'text' => $action['text'],
                        'icon' => $action['icon'],
                        'variant' => $action['variant'],
                        'tone' => $action['tone'],
                        'url' => $url,
                        'confirmTitle' => $action['confirmTitle'],
                        'confirmText' => $action['confirmText'],
                    ];
                }

                return null;
            })
            ->filter()
            ->values()
            ->all();
    }

    protected function isActionAuthorized(array $action, mixed $row): bool
    {
        $ability = Arr::get($action, 'ability');

        if ($ability === null) {
            return true;
        }

        try {
            $arguments = $this->resolveActionAbilityArguments(
                Arr::get($action, 'abilityArgumentsSource'),
                $row,
            );

            if (is_array($ability)) {
                return Gate::any($ability, $arguments);
            }

            return Gate::allows($ability, $arguments);
        } catch (Throwable) {
            return false;
        }
    }

    protected function normalizeColumns(array $columns): array
    {
        return collect($columns)
            ->filter(fn (mixed $column): bool => is_array($column))
            ->map(function (array $column): array {
                $textAlign = $this->resolveTextAlign(Arr::get($column, 'textAlign'));
                $fontWeight = $this->resolveFontWeight(Arr::get($column, 'fontWeight'));
                $textColorClass = $this->resolveUtilityClass(Arr::get($column, 'textColor'));
                $cellBackgroundColorClass = $this->resolveUtilityClass(Arr::get($column, 'cellBackgroundColor'));
                $linkUrlSource = $this->resolveLinkUrlSource(Arr::get($column, 'linkUrl'));
                $customTextSource = $this->resolveCustomTextSource(Arr::get($column, 'customText'));
                $tooltipTextSource = $this->resolveTooltipTextSource(Arr::get($column, 'tooltipText'));
                $hasCustomText = $customTextSource !== null;
                $hasTooltipText = $tooltipTextSource !== null;
                $isBoolean = (bool) Arr::get($column, 'bool', false);
                $isNumber = ! $isBoolean && (bool) Arr::get($column, 'number', false);
                $isDateTime = ! $isBoolean && ! $isNumber && (bool) Arr::get($column, 'dateTime', false);
                $isEnum = ! $isBoolean && ! $isNumber && ! $isDateTime && (bool) Arr::get($column, 'enum', false);
                $useBadge = (bool) Arr::get($column, 'badge', false);
                $numberZeroText = $this->resolveDisplayText(Arr::get($column, 'numberZeroText'), '-');
                $numberPrecision = $this->resolveNumberPrecision(Arr::get($column, 'numberPrecision'));
                $dateTimeFormat = $this->resolveDateTimeFormat(Arr::get($column, 'dateTimeFormat'));
                $tooltipNullText = $this->resolveDisplayText(Arr::get($column, 'tooltipNullText'), '');
                $valueType = $isBoolean
                    ? 'bool'
                    : ($isNumber ? 'number' : ($isDateTime ? 'datetime' : ($isEnum ? 'enum' : 'text')));
                $allowLink = $valueType !== 'bool' && ! $useBadge;
                $resolvedTextColorClass = $textColorClass ?? ($isBoolean ? 'text-text-muted' : 'text-text-secondary');
                $sortable = (bool) Arr::get($column, 'sortable', false);
                $sortKey = $this->resolveSortKey(Arr::get($column, 'sortKey'));

                if ($sortable && ! filled($sortKey)) {
                    $sortable = false;
                }

                return [
                    'key' => (string) Arr::get($column, 'key', ''),
                    'label' => (string) Arr::get($column, 'label', ''),
                    'nullText' => (string) Arr::get($column, 'nullText', ''),
                    'textAlign' => $textAlign,
                    'fontWeight' => $fontWeight,
                    'textColor' => $textColorClass,
                    'cellBackgroundColor' => $cellBackgroundColorClass,
                    'textAlignClass' => $this->resolveTextAlignClass($textAlign),
                    'fontWeightClass' => $this->resolveFontWeightClass($fontWeight),
                    'textColorClass' => $resolvedTextColorClass,
                    'cellBackgroundColorClass' => $cellBackgroundColorClass,
                    'linkUrlSource' => $linkUrlSource,
                    'customTextSource' => $customTextSource,
                    'hasCustomText' => $hasCustomText,
                    'tooltipTextSource' => $tooltipTextSource,
                    'hasTooltipText' => $hasTooltipText,
                    'tooltipNullText' => $tooltipNullText,
                    'linkNewTab' => (bool) Arr::get($column, 'linkNewTab', false),
                    'linkVariant' => $this->resolveLinkVariant(Arr::get($column, 'linkVariant')),
                    'linkTone' => $this->resolveLinkTone(Arr::get($column, 'linkTone')),
                    'isBoolean' => $isBoolean,
                    'isNumber' => $isNumber,
                    'isDateTime' => $isDateTime,
                    'isEnum' => $isEnum,
                    'valueType' => $valueType,
                    'allowLink' => $allowLink,
                    'numberZeroText' => $numberZeroText,
                    'numberPrecision' => $numberPrecision,
                    'dateTimeFormat' => $dateTimeFormat,
                    'boolTrueIcon' => $this->resolveIcon(Arr::get($column, 'boolTrueIcon')) ?? 'lucide-check',
                    'boolFalseIcon' => $this->resolveIcon(Arr::get($column, 'boolFalseIcon')),
                    'useBadge' => $useBadge,
                    'badgeVariant' => $this->resolveOptionalBadgeVariant(Arr::get($column, 'badgeVariant')),
                    'badgeTone' => $this->resolveOptionalBadgeTone(Arr::get($column, 'badgeTone')),
                    'sortable' => $sortable,
                    'sortKey' => $sortKey,
                ];
            })
            ->filter(fn (array $column): bool => filled($column['key']) && filled($column['label']))
            ->values()
            ->all();
    }

    protected function resolveTextAlign(mixed $value): string
    {
        return in_array($value, ['left', 'center', 'right'], true) ? $value : 'left';
    }

    protected function resolveFontWeight(mixed $value): string
    {
        return in_array($value, ['normal', 'semibold', 'bold'], true) ? $value : 'normal';
    }

    protected function resolveTextAlignClass(string $textAlign): string
    {
        return match ($textAlign) {
            'center' => 'text-center',
            'right' => 'text-right',
            default => 'text-left',
        };
    }

    protected function resolveFontWeightClass(string $fontWeight): string
    {
        return match ($fontWeight) {
            'semibold' => 'font-semibold',
            'bold' => 'font-bold',
            default => 'font-normal',
        };
    }

    protected function resolveVerticalAlignClass(mixed $value): string
    {
        return match ($value) {
            'top' => 'align-top',
            'bottom' => 'align-bottom',
            default => 'align-middle',
        };
    }

    protected function resolveUtilityClass(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $resolved = trim($value);

        if (! filled($resolved)) {
            return null;
        }

        return $resolved;
    }

    public function linkUrlForRow(array $column, mixed $row): ?string
    {
        $source = Arr::get($column, 'linkUrlSource');

        if (is_callable($source)) {
            try {
                return $this->resolveLinkUrlValue($source($row));
            } catch (Throwable) {
                return null;
            }
        }

        return null;
    }

    public function resolveBooleanCellValue(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_int($value) || is_float($value)) {
            return $value != 0;
        }

        if (is_null($value)) {
            return false;
        }

        if (is_string($value)) {
            $normalized = trim($value);

            if ($normalized === '') {
                return false;
            }

            $filtered = filter_var($normalized, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

            if ($filtered !== null) {
                return $filtered;
            }

            if (is_numeric($normalized)) {
                return (float) $normalized != 0.0;
            }

            return false;
        }

        return false;
    }

    public function resolveNumberCellValue(mixed $value): ?float
    {
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        if (! is_string($value)) {
            return null;
        }

        $normalized = trim($value);

        if (! filled($normalized) || ! is_numeric($normalized)) {
            return null;
        }

        return (float) $normalized;
    }

    public function formatNumberCellValue(mixed $value, ?int $precision, string $zeroText): string
    {
        $number = $this->resolveNumberCellValue($value);

        if ($number === null || $number == 0.0) {
            return $zeroText;
        }

        if ($precision === null) {
            return Number::format($number);
        }

        return Number::format($number, precision: $precision);
    }

    public function resolveDateTimeCellValue(mixed $value): ?CarbonInterface
    {
        if ($value instanceof CarbonInterface) {
            return $value;
        }

        if ($value instanceof \DateTimeInterface) {
            return Carbon::instance($value);
        }

        if (! is_string($value)) {
            return null;
        }

        $normalized = trim($value);

        if (! filled($normalized)) {
            return null;
        }

        try {
            return Carbon::parse($normalized);
        } catch (Throwable) {
            return null;
        }
    }

    public function formatDateTimeCellValue(mixed $value, string $format, string $nullText): string
    {
        $dateTime = $this->resolveDateTimeCellValue($value);

        if ($dateTime === null) {
            return $nullText;
        }

        $locale = app()->getLocale();

        if (is_string($locale) && filled($locale)) {
            $dateTime = $dateTime->locale($locale);
        }

        return $dateTime->translatedFormat($format);
    }

    public function customTextForRow(array $column, mixed $row): ?string
    {
        $source = Arr::get($column, 'customTextSource');

        if (! is_callable($source)) {
            return null;
        }

        try {
            $value = $source($row);
        } catch (Throwable) {
            return null;
        }

        if ($value === null) {
            return null;
        }

        if (is_string($value)) {
            $resolved = trim($value);

            return filled($resolved) ? $resolved : null;
        }

        if (is_scalar($value) || $value instanceof Stringable) {
            $resolved = trim((string) $value);

            return filled($resolved) ? $resolved : null;
        }

        return null;
    }

    public function tooltipTextForRow(array $column, mixed $row): ?string
    {
        $source = Arr::get($column, 'tooltipTextSource');

        if (! is_callable($source)) {
            return null;
        }

        try {
            $value = $source($row);
        } catch (Throwable) {
            return null;
        }

        if ($value === null) {
            $fallback = Arr::get($column, 'tooltipNullText', '');

            return filled($fallback) ? $fallback : null;
        }

        if (is_string($value)) {
            $resolved = trim($value);

            return filled($resolved) ? $resolved : null;
        }

        if (is_scalar($value) || $value instanceof Stringable) {
            $resolved = trim((string) $value);

            return filled($resolved) ? $resolved : null;
        }

        return null;
    }

    public function formatEnumCellValue(mixed $value, string $nullText): string
    {
        if (! $this->isDisplayableEnum($value)) {
            return $nullText;
        }

        try {
            $label = $value->label();
        } catch (Throwable) {
            return $nullText;
        }

        if (is_string($label)) {
            $resolved = trim($label);

            return filled($resolved) ? $resolved : $nullText;
        }

        if (is_scalar($label) || $label instanceof Stringable) {
            $resolved = trim((string) $label);

            return filled($resolved) ? $resolved : $nullText;
        }

        return $nullText;
    }

    public function shouldUseBadge(array $column): bool
    {
        return Arr::get($column, 'useBadge', false) && Arr::get($column, 'valueType') !== 'bool';
    }

    public function badgePresentationForCell(array $column, mixed $value): array
    {
        return [
            'variant' => $this->badgeVariantForCell($column, $value),
            'tone' => $this->badgeToneForCell($column, $value),
        ];
    }

    /**
     * @return array{displayValue:mixed,resolvedValueType:string,resolvedBooleanValue:bool,useBadge:bool,badgePresentation:?array{variant:string,tone:string},allowLink:bool,resolvedLinkUrl:?string,resolvedTooltipText:?string}
     */
    public function resolveCellPresentation(array $column, mixed $row): array
    {
        $cellValue = data_get($row, $column['key']);
        $resolvedBooleanValue = $this->resolveBooleanCellValue($cellValue);
        $resolvedValueType = $column['valueType'] ?? 'text';
        $hasCustomText = $column['hasCustomText'] ?? false;
        $resolvedCustomText = $hasCustomText ? $this->customTextForRow($column, $row) : null;
        $displayValue = $this->resolveCellDisplayValue(
            $column,
            $cellValue,
            $resolvedValueType,
            $hasCustomText,
            $resolvedCustomText,
        );

        if ($hasCustomText) {
            $resolvedValueType = 'custom';
        }

        $useBadge = $this->shouldUseBadge($column);
        $badgePresentation = $useBadge ? $this->badgePresentationForCell($column, $cellValue) : null;
        $allowLink = ! $useBadge && ($resolvedValueType === 'custom' ? true : ($column['allowLink'] ?? true));
        $hasTooltipText = $column['hasTooltipText'] ?? false;
        $resolvedTooltipText = $hasTooltipText ? $this->tooltipTextForRow($column, $row) : null;

        return [
            'displayValue' => $displayValue,
            'resolvedValueType' => $resolvedValueType,
            'resolvedBooleanValue' => $resolvedBooleanValue,
            'useBadge' => $useBadge,
            'badgePresentation' => $badgePresentation,
            'allowLink' => $allowLink,
            'resolvedLinkUrl' => $this->linkUrlForRow($column, $row),
            'resolvedTooltipText' => $resolvedTooltipText,
        ];
    }

    protected function badgeVariantForCell(array $column, mixed $value): string
    {
        if (Arr::get($column, 'valueType') === 'enum') {
            $resolvedFromEnum = $this->resolveEnumBadgeVariant($value);

            if ($resolvedFromEnum !== null) {
                return $resolvedFromEnum;
            }
        }

        return $this->resolveBadgeVariant(Arr::get($column, 'badgeVariant'));
    }

    protected function badgeToneForCell(array $column, mixed $value): string
    {
        if (Arr::get($column, 'valueType') === 'enum') {
            $resolvedFromEnum = $this->resolveEnumBadgeTone($value);

            if ($resolvedFromEnum !== null) {
                return $resolvedFromEnum;
            }
        }

        return $this->resolveBadgeTone(Arr::get($column, 'badgeTone'));
    }

    protected function resolveEnumBadgeVariant(mixed $value): ?string
    {
        if (! $this->isDisplayableEnum($value) || ! method_exists($value, 'badgeVariant')) {
            return null;
        }

        try {
            return $this->resolveOptionalBadgeVariant($value->badgeVariant());
        } catch (Throwable) {
            return null;
        }
    }

    protected function resolveEnumBadgeTone(mixed $value): ?string
    {
        if (! $this->isDisplayableEnum($value) || ! method_exists($value, 'badgeTone')) {
            return null;
        }

        try {
            return $this->resolveOptionalBadgeTone($value->badgeTone());
        } catch (Throwable) {
            return null;
        }
    }

    protected function collectionCount(): int
    {
        if ($this->dataList instanceof Collection) {
            return $this->dataList->count();
        }

        return collect($this->dataList)->count();
    }

    protected function isDisplayableEnum(mixed $value): bool
    {
        return $value instanceof UnitEnum && method_exists($value, 'label');
    }

    protected function normalizeRowActions(array $rowActions): array
    {
        return collect($rowActions)
            ->filter(fn (mixed $action): bool => is_array($action))
            ->map(function (array $action): ?array {
                $type = Arr::get($action, 'type');
                $text = (string) Arr::get($action, 'text', '');
                $icon = $this->resolveIcon(Arr::get($action, 'icon'));
                $variant = $this->resolveLinkVariant(Arr::get($action, 'variant'));
                $tone = $this->resolveLinkTone(Arr::get($action, 'tone'));
                $ability = $this->resolveActionAbility(Arr::get($action, 'ability'));
                $abilityArgumentsSource = Arr::get($action, 'abilityArguments');

                if (! in_array($type, ['link', 'modal', 'post'], true) || ! filled($text)) {
                    return null;
                }

                if (in_array($type, ['link', 'post'], true)) {
                    $url = Arr::get($action, 'url');

                    if (! is_callable($url)) {
                        return null;
                    }

                    return [
                        'type' => $type,
                        'text' => $text,
                        'icon' => $icon,
                        'variant' => $variant,
                        'tone' => $tone,
                        'urlResolver' => $url,
                        'newTab' => (bool) Arr::get($action, 'newTab', false),
                        'confirmTitle' => $this->resolveConfirmText(
                            Arr::get($action, 'confirmTitle'),
                            'Konfirmasi',
                        ),
                        'confirmText' => $this->resolveConfirmText(
                            Arr::get($action, 'confirmText'),
                            'Apakah Anda yakin ingin melanjutkan?',
                        ),
                        'ability' => $ability,
                        'abilityArgumentsSource' => $abilityArgumentsSource,
                    ];
                }

                $id = (string) Arr::get($action, 'id', '');

                if (! filled($id)) {
                    return null;
                }

                return [
                    'type' => 'modal',
                    'text' => $text,
                    'icon' => $icon,
                    'variant' => $variant,
                    'tone' => $tone,
                    'id' => $id,
                    'ability' => $ability,
                    'abilityArgumentsSource' => $abilityArgumentsSource,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    protected function resolveActionAbility(mixed $value): string|array|null
    {
        if (is_string($value)) {
            $resolved = trim($value);

            return filled($resolved) ? $resolved : null;
        }

        if (! is_array($value)) {
            return null;
        }

        $resolved = collect($value)
            ->filter(fn (mixed $ability): bool => is_string($ability))
            ->map(fn (string $ability): string => trim($ability))
            ->filter(fn (string $ability): bool => filled($ability))
            ->values()
            ->all();

        return count($resolved) > 0 ? $resolved : null;
    }

    protected function resolveActionAbilityArguments(mixed $source, mixed $row): array
    {
        $resolved = is_callable($source) ? $source($row) : $source;

        if ($resolved === null) {
            return [$row];
        }

        if (is_array($resolved)) {
            return $resolved;
        }

        return [$resolved];
    }

    protected function resolveIcon(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $resolved = trim($value);

        if (! filled($resolved)) {
            return null;
        }

        return $resolved;
    }

    protected function resolveActionUrl(callable $urlResolver, mixed $row): ?string
    {
        try {
            $url = $urlResolver($row);
        } catch (Throwable) {
            return null;
        }

        if (! filled($url)) {
            return null;
        }

        return (string) $url;
    }

    protected function resolveConfirmText(mixed $value, string $default): string
    {
        $resolved = is_string($value) ? trim($value) : '';

        if (! filled($resolved)) {
            return $default;
        }

        return $resolved;
    }

    protected function resolveIndexWidth(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $resolved = trim($value);

        if (! filled($resolved)) {
            return null;
        }

        return $resolved;
    }

    protected function resolveLinkUrlSource(mixed $value): mixed
    {
        return is_callable($value) ? $value : null;
    }

    protected function resolveCustomTextSource(mixed $value): mixed
    {
        return is_callable($value) ? $value : null;
    }

    protected function resolveTooltipTextSource(mixed $value): mixed
    {
        return is_callable($value) ? $value : null;
    }

    protected function resolveLinkUrlValue(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $resolved = trim($value);

        if (! filled($resolved)) {
            return null;
        }

        return $resolved;
    }

    protected function resolveDisplayText(mixed $value, string $default): string
    {
        $resolved = is_string($value) ? trim($value) : '';

        if (! filled($resolved)) {
            return $default;
        }

        return $resolved;
    }

    protected function resolveNumberPrecision(mixed $value): ?int
    {
        if (! is_int($value) && ! (is_string($value) && is_numeric($value))) {
            return null;
        }

        $precision = (int) $value;

        if ($precision < 0) {
            return null;
        }

        return $precision;
    }

    protected function resolveDateTimeFormat(mixed $value): string
    {
        return $this->resolveDisplayText($value, 'd-m-Y H:i');
    }

    protected function resolveLinkVariant(mixed $value): string
    {
        return in_array($value, ['primary', 'secondary', 'success', 'warning', 'info', 'danger'], true)
            ? $value
            : 'primary';
    }

    protected function resolveLinkTone(mixed $value): string
    {
        return in_array($value, ['soft', 'strong'], true) ? $value : 'soft';
    }

    protected function resolveOptionalBadgeVariant(mixed $value): ?string
    {
        return in_array($value, ['primary', 'secondary', 'success', 'warning', 'info', 'danger'], true)
            ? $value
            : null;
    }

    protected function resolveBadgeVariant(mixed $value): string
    {
        return $this->resolveOptionalBadgeVariant($value) ?? 'primary';
    }

    protected function resolveOptionalBadgeTone(mixed $value): ?string
    {
        return in_array($value, ['soft', 'strong'], true) ? $value : null;
    }

    protected function resolveBadgeTone(mixed $value): string
    {
        return $this->resolveOptionalBadgeTone($value) ?? 'soft';
    }

    protected function resolveSortDirection(mixed $value): string
    {
        return $value === 'desc' ? 'desc' : 'asc';
    }

    protected function resolveSortKey(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $resolved = trim($value);

        if (! filled($resolved)) {
            return null;
        }

        return $resolved;
    }

    protected function resolveActiveDefaultSortKey(?string $value): ?string
    {
        $resolved = $this->resolveSortKey($value);

        if (! filled($resolved)) {
            return null;
        }

        return $this->isSortableSortKey($resolved) ? $resolved : null;
    }

    protected function resolveActiveSortState(): void
    {
        $querySortKey = $this->resolveSortKey(request()->query('sort'));
        $queryDirection = $this->resolveSortDirection(request()->query('dir'));

        if (filled($querySortKey) && $this->isSortableSortKey($querySortKey)) {
            $this->activeSortKey = $querySortKey;
            $this->activeSortDirection = $queryDirection;

            return;
        }

        $this->activeSortKey = $this->resolvedDefaultSortKey;
        $this->activeSortDirection = $this->resolvedDefaultSortDirection;
    }

    protected function isSortableSortKey(string $sortKey): bool
    {
        return collect($this->normalizedColumns)
            ->contains(fn (array $column): bool => $column['sortable'] && $column['sortKey'] === $sortKey);
    }

    public function isSortActiveForColumn(array $column): bool
    {
        if (! Arr::get($column, 'sortable', false)) {
            return false;
        }

        return filled($this->activeSortKey) && $this->activeSortKey === Arr::get($column, 'sortKey');
    }

    public function sortIconForColumn(array $column): ?string
    {
        if (! $this->isSortActiveForColumn($column)) {
            return null;
        }

        return $this->activeSortDirection === 'desc'
            ? 'lucide-arrow-down-z-a'
            : 'lucide-arrow-down-a-z';
    }

    public function sortUrlForColumn(array $column): ?string
    {
        if (! Arr::get($column, 'sortable', false)) {
            return null;
        }

        $sortKey = Arr::get($column, 'sortKey');

        if (! filled($sortKey)) {
            return null;
        }

        $nextDirection = $this->isSortActiveForColumn($column) && $this->activeSortDirection === 'asc'
            ? 'desc'
            : 'asc';

        return request()->fullUrlWithQuery([
            'sort' => $sortKey,
            'dir' => $nextDirection,
            'page' => null,
        ]);
    }

    public function rowsPerPageSelectOptions(): array
    {
        return collect($this->resolvedRowsPerPageOptions)
            ->mapWithKeys(fn (int $value): array => [(string) $value => (string) $value])
            ->all();
    }

    protected function resolveRowsPerPageOptions(): array
    {
        $optionsConfig = Arr::get($this->pagination, 'rows.options');

        if (! is_array($optionsConfig)) {
            $optionsConfig = config('laravel-components.themes.'.config('laravel-components.theme.active', 'default').'.behavior.table_index.rows_per_page.options');
        }

        if (! is_array($optionsConfig)) {
            $optionsConfig = config('laravel-components.utilities.index.rows_per_page.options', [5, 10, 25, 50]);
        }

        $options = collect($optionsConfig)
            ->map(fn (mixed $value): int => (int) $value)
            ->filter(fn (int $value): bool => $value > 0)
            ->unique()
            ->values();

        if ($options->isEmpty()) {
            return [5, 10, 25, 50];
        }

        return $options->all();
    }

    protected function resolveRowsPerPageDefault(): int
    {
        $defaultValue = Arr::get($this->pagination, 'rows.default');

        if ($defaultValue === null) {
            $defaultValue = config('laravel-components.themes.'.config('laravel-components.theme.active', 'default').'.behavior.table_index.rows_per_page.default');
        }

        if ($defaultValue === null) {
            $defaultValue = config('laravel-components.utilities.index.rows_per_page.default', 10);
        }

        $default = (int) $defaultValue;

        if (in_array($default, $this->resolvedRowsPerPageOptions, true)) {
            return $default;
        }

        return $this->resolvedRowsPerPageOptions[0];
    }

    protected function resolveActiveRowsPerPage(): int
    {
        $rows = (int) request()->query('rows', 0);

        if (in_array($rows, $this->resolvedRowsPerPageOptions, true)) {
            return $rows;
        }

        return $this->resolveRowsPerPageDefault();
    }

    protected function resolvePaginationMode(string $value): string
    {
        return in_array($value, ['numbered', 'simple', 'auto'], true) ? $value : 'numbered';
    }

    protected function resolvePaginationWindow(int $value): int
    {
        if ($value < 0) {
            return 2;
        }

        return $value;
    }

    protected function shouldUseSimplePagination(): bool
    {
        if ($this->resolvedPaginationMode === 'simple') {
            return true;
        }

        if (! $this->isLengthAwarePaginator()) {
            return true;
        }

        if ($this->resolvedPaginationMode === 'numbered') {
            return false;
        }

        return $this->dataList->lastPage() > 100;
    }

    protected function resolveCellPaddingClass(mixed $value, string $axis): string
    {
        $scale = [
            '0' => '0',
            '0.5' => '0.5',
            '1' => '1',
            '1.5' => '1.5',
            '2' => '2',
            '2.5' => '2.5',
            '3' => '3',
            '3.5' => '3.5',
            '4' => '4',
            '5' => '5',
            '6' => '6',
        ];

        $default = $axis === 'x' ? '3' : '3';
        $normalized = is_string($value) || is_numeric($value) ? (string) $value : '';
        $normalized = trim($normalized);

        if (! array_key_exists($normalized, $scale)) {
            $normalized = $default;
        }

        return "p{$axis}-{$scale[$normalized]}";
    }

    protected function resolveCellDisplayValue(
        array $column,
        mixed $cellValue,
        string $resolvedValueType,
        bool $hasCustomText,
        ?string $resolvedCustomText,
    ): mixed {
        if ($hasCustomText) {
            return $resolvedCustomText ?? $column['nullText'];
        }

        if ($resolvedValueType === 'number') {
            return $this->formatNumberCellValue(
                $cellValue,
                $column['numberPrecision'] ?? null,
                $column['numberZeroText'] ?? '-',
            );
        }

        if ($resolvedValueType === 'datetime') {
            return $this->formatDateTimeCellValue(
                $cellValue,
                $column['dateTimeFormat'] ?? 'd-m-Y H:i',
                $column['nullText'],
            );
        }

        if ($resolvedValueType === 'enum') {
            return $this->formatEnumCellValue($cellValue, $column['nullText']);
        }

        if ($resolvedValueType === 'text') {
            return $cellValue === null ? $column['nullText'] : $cellValue;
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    protected function resolveClassMap(): array
    {
        return [
            'wrapper' => $this->resolveClass('components.table_index.class.wrapper', 'space-y-3'),
            'tableWrapper' => $this->resolveClass('components.table_index.class.table_wrapper', 'overflow-x-auto'),
            'table' => $this->resolveClass('components.table_index.class.table', 'min-w-full divide-y divide-border-default text-sm'),
            'headRow' => $this->resolveClass('components.table_index.class.head.row', 'text-text-muted bg-bg-surface-muted'),
            'headCell' => $this->resolveClass('components.table_index.class.head.cell', 'font-normal text-text-muted'),
            'headActionCell' => $this->resolveClass('components.table_index.class.head.action_cell', 'text-right font-normal text-text-muted'),
            'body' => $this->resolveClass('components.table_index.class.body', 'divide-y divide-border-default'),
            'row' => [
                'hover' => $this->resolveClass('components.table_index.class.row.hover', 'transition-colors hover:bg-bg-surface-muted/60'),
            ],
            'indexCell' => $this->resolveClass('components.table_index.class.index_cell', 'text-center font-normal text-text-secondary'),
            'emptyCell' => $this->resolveClass('components.table_index.class.empty_cell', 'text-center text-text-muted'),
            'rowActionCell' => $this->resolveClass('components.table_index.class.row_action.cell', 'text-right'),
            'rowActionContainer' => $this->resolveClass('components.table_index.class.row_action.container', 'inline-flex items-center justify-end gap-4'),
            'footer' => [
                'container' => $this->resolveClass('components.table_index.class.footer.container', 'flex flex-col items-center gap-2 lg:flex-row lg:items-center lg:justify-between'),
                'paginatorWrap' => $this->resolveClass('components.table_index.class.footer.paginator_wrap', 'flex w-full flex-col items-center gap-2 lg:flex-row lg:items-center lg:justify-between'),
                'paginationWrap' => $this->resolveClass('components.table_index.class.footer.pagination_wrap', 'flex justify-center lg:justify-end'),
                'summaryWrap' => $this->resolveClass('components.table_index.class.footer.summary_wrap', 'flex w-full justify-end'),
                'summaryText' => $this->resolveClass('components.table_index.class.footer.summary_text', 'text-right text-xs text-text-muted'),
                'rowsControlWrap' => $this->resolveClass('components.table_index.class.footer.rows_control_wrap', 'inline-flex items-center gap-2'),
                'rowsControlLabel' => $this->resolveClass('components.table_index.class.footer.rows_control_label', 'text-xs text-text-muted'),
                'rowsControlSelect' => $this->resolveClass('components.table_index.class.footer.rows_control_select', 'w-16 [&_select]:py-1.5 [&_select]:text-xs [&_select]:pr-8'),
            ],
        ];
    }
}
