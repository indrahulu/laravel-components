<?php

declare(strict_types=1);

return [
    'theme' => [
        'active' => 'default',
    ],
    'utilities' => [
        'index' => [
            'rows_per_page' => [
                'options' => [
                    0 => 5,
                    1 => 10,
                    2 => 25,
                    3 => 50,
                ],
                'default' => 10,
            ],
        ],
    ],
    'themes' => [
        'default' => [
            'tokens' => [
                'radius' => 'rounded-md',
                'ring' => 'focus-visible:ring-2 focus-visible:ring-focus-ring',
                'transition' => 'transition',
            ],
            'components' => [
                'input' => [
                    'class' => [
                        'wrapper' => 'space-y-1.5',
                        'label' => 'block text-sm font-normal text-text-primary',
                        'required_mark' => 'text-danger',
                        'hint' => 'text-xs text-text-muted',
                        'error' => 'text-xs font-medium text-danger',
                        'input' => [
                            'base' => 'block w-full rounded-md border bg-bg-surface text-text-primary placeholder:text-text-muted transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring',
                            'size' => [
                                'sm' => 'h-8 px-3 text-xs',
                                'md' => 'h-9 px-3.5 text-sm',
                                'lg' => 'h-10 px-4 text-sm',
                            ],
                            'state' => [
                                'default' => 'border-border-default',
                                'error' => 'border-danger',
                                'disabled' => 'disabled:cursor-not-allowed disabled:opacity-70',
                            ],
                        ],
                    ],
                ],
                'textarea' => [
                    'class' => [
                        'wrapper' => 'space-y-1.5',
                        'label' => 'block text-sm font-normal text-text-primary',
                        'required_mark' => 'text-danger',
                        'hint' => 'text-xs text-text-muted',
                        'error' => 'text-xs font-medium text-danger',
                        'textarea' => [
                            'base' => 'block w-full rounded-md border bg-bg-surface text-text-primary placeholder:text-text-muted transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring',
                            'size' => [
                                'sm' => 'px-3 py-1.5 text-xs',
                                'md' => 'px-3.5 py-2 text-sm',
                                'lg' => 'px-4 py-2.5 text-sm',
                            ],
                            'state' => [
                                'default' => 'border-border-default',
                                'error' => 'border-danger',
                                'disabled' => 'disabled:cursor-not-allowed disabled:opacity-70',
                            ],
                        ],
                    ],
                ],
                'spinner' => [
                    'class' => [
                        'container' => [
                            'inline' => 'inline-flex items-center gap-2 align-middle',
                            'default' => 'flex w-fit items-center gap-2',
                        ],
                        'spinner' => [
                            'base' => 'inline-block animate-spin rounded-full border-current border-r-transparent',
                            'size' => [
                                'sm' => 'h-4 w-4 border-2',
                                'md' => 'h-5 w-5 border-2',
                                'lg' => 'h-7 w-7 border-[3px]',
                            ],
                            'variant' => [
                                'primary' => 'text-brand',
                                'secondary' => 'text-text-secondary',
                                'success' => 'text-success',
                                'warning' => 'text-warning',
                                'info' => 'text-info',
                                'danger' => 'text-danger',
                                'muted' => 'text-text-muted',
                                'inverse' => 'text-text-inverse',
                            ],
                        ],
                        'label' => [
                            'base' => 'text-sm',
                            'variant' => [
                                'primary' => 'text-text-secondary',
                                'secondary' => 'text-text-secondary',
                                'success' => 'text-success',
                                'warning' => 'text-warning',
                                'info' => 'text-info',
                                'danger' => 'text-danger',
                                'muted' => 'text-text-muted',
                                'inverse' => 'text-text-inverse',
                            ],
                        ],
                        'sr_only' => 'sr-only',
                    ],
                ],
                'select' => [
                    'class' => [
                        'wrapper' => 'space-y-1.5',
                        'label' => 'flex items-center gap-2 text-sm font-normal text-text-primary',
                        'required_mark' => 'text-danger',
                        'hint' => 'text-xs text-text-muted',
                        'error' => 'text-xs font-medium text-danger',
                        'control' => [
                            'container' => 'relative',
                            'base' => 'block w-full appearance-none rounded-md border bg-bg-surface text-text-primary transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring',
                            'size' => [
                                'sm' => 'h-8 px-3 text-xs',
                                'md' => 'h-9 px-3.5 text-sm',
                                'lg' => 'h-10 px-4 text-sm',
                            ],
                            'state' => [
                                'default' => 'border-border-default',
                                'error' => 'border-danger',
                                'disabled' => 'disabled:cursor-not-allowed disabled:opacity-70',
                            ],
                        ],
                        'icon' => [
                            'container' => 'pointer-events-none absolute inset-y-0 right-3 inline-flex items-center text-text-muted',
                            'default' => 'h-4 w-4',
                        ],
                    ],
                ],
                'select_remote' => [
                    'class' => [
                        'wrapper' => 'space-y-1.5',
                        'label' => 'flex items-center gap-2 text-sm font-normal text-text-primary',
                        'required_mark' => 'text-danger',
                        'hint' => 'text-xs text-text-muted',
                        'error' => 'text-xs font-medium text-danger',
                        'control' => [
                            'container' => 'relative',
                            'trigger' => [
                                'base' => 'flex w-full items-center rounded-md border bg-bg-surface pr-16 text-left transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring disabled:cursor-not-allowed disabled:opacity-70',
                                'size' => [
                                    'sm' => 'h-8 px-3 text-xs',
                                    'md' => 'h-9 px-3.5 text-sm',
                                    'lg' => 'h-10 px-4 text-sm',
                                ],
                                'state' => [
                                    'default' => 'border-border-default',
                                    'error' => 'border-danger',
                                ],
                            ],
                            'search' => 'block w-full rounded-md border border-border-default bg-bg-surface px-3.5 py-2.5 text-sm text-text-primary placeholder:text-text-muted transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring',
                            'panel' => 'absolute z-30 mt-1 w-full rounded-md border border-border-default bg-bg-surface p-2 shadow-lg',
                            'options_list' => 'mt-2 overflow-y-auto rounded-md border border-border-default bg-bg-surface-muted p-1',
                        ],
                        'icon' => [
                            'container' => 'pointer-events-none absolute inset-y-0 right-3 flex items-center gap-1 text-text-muted',
                            'clear_button' => 'pointer-events-auto inline-flex h-6 w-6 items-center justify-center rounded-sm text-text-muted transition hover:text-text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring',
                            'clear_icon' => 'h-3.5 w-3.5',
                            'chevron_container' => 'inline-flex items-center',
                            'chevron_icon' => 'h-4 w-4 transition-transform',
                            'check_icon' => 'h-4 w-4 text-brand',
                        ],
                        'option' => [
                            'button' => 'flex w-full items-center justify-between rounded-sm px-2 py-2 text-left text-sm text-text-primary transition',
                            'state' => [
                                'highlighted' => 'bg-brand-soft text-text-primary',
                                'default' => 'bg-bg-surface text-text-primary',
                            ],
                        ],
                        'state_message' => [
                            'container' => 'px-2 py-2 text-xs text-text-muted',
                            'content' => 'flex items-center justify-between gap-2',
                            'retry_button' => 'rounded-sm border border-border-default px-2 py-1 text-xs text-text-primary transition hover:bg-bg-surface',
                        ],
                        'sr_only' => 'sr-only',
                    ],
                ],
                'badge' => [
                    'class' => [
                        'base' => 'inline-flex items-center gap-1.5 rounded-sm border font-medium leading-none',
                        'variant' => [
                            'primary' => [
                                'soft' => 'border-[color-mix(in_oklab,var(--brand)_30%,var(--border-default)_70%)] bg-brand-soft text-text-primary',
                                'strong' => 'border-transparent bg-brand text-text-inverse',
                            ],
                            'secondary' => [
                                'soft' => 'border-border-default bg-[color-mix(in_oklab,var(--bg-surface-muted)_84%,var(--bg-surface)_16%)] text-text-secondary',
                                'strong' => 'border-border-strong bg-bg-surface text-text-primary',
                            ],
                            'success' => [
                                'soft' => 'border-[color-mix(in_oklab,var(--success)_30%,var(--border-default)_70%)] bg-success-soft text-success',
                                'strong' => 'border-transparent bg-success text-text-inverse',
                            ],
                            'warning' => [
                                'soft' => 'border-[color-mix(in_oklab,var(--warning)_30%,var(--border-default)_70%)] bg-warning-soft text-warning',
                                'strong' => 'border-transparent bg-warning text-text-inverse',
                            ],
                            'info' => [
                                'soft' => 'border-[color-mix(in_oklab,var(--info)_30%,var(--border-default)_70%)] bg-info-soft text-info',
                                'strong' => 'border-transparent bg-info text-text-inverse',
                            ],
                            'danger' => [
                                'soft' => 'border-[color-mix(in_oklab,var(--danger)_30%,var(--border-default)_70%)] bg-danger-soft text-danger',
                                'strong' => 'border-transparent bg-danger text-text-inverse',
                            ],
                        ],
                        'size' => [
                            'sm' => 'h-5 px-2 text-[11px]',
                            'md' => 'h-6 px-2.5 text-xs',
                        ],
                        'icon' => [
                            'size' => [
                                'sm' => 'h-3 w-3 shrink-0',
                                'md' => 'h-3.5 w-3.5 shrink-0',
                            ],
                        ],
                        'dot' => [
                            'size' => [
                                'sm' => 'h-1.5 w-1.5 shrink-0 rounded-full bg-current',
                                'md' => 'h-2 w-2 shrink-0 rounded-full bg-current',
                            ],
                        ],
                    ],
                ],
                'card' => [
                    'class' => [
                        'base' => 'group relative overflow-hidden rounded-lg border transition duration-300 ease-out focus-within:shadow-[0_14px_36px_color-mix(in_oklab,var(--bg-overlay)_18%,transparent)] hover:shadow-[0_14px_36px_color-mix(in_oklab,var(--bg-overlay)_18%,transparent)]',
                        'variant' => [
                            'default' => [
                                'soft' => 'border-border-default bg-bg-surface shadow-[0_10px_24px_color-mix(in_oklab,var(--bg-overlay)_12%,transparent)]',
                                'strong' => 'border-border-default bg-bg-surface shadow-[0_10px_24px_color-mix(in_oklab,var(--bg-overlay)_12%,transparent)]',
                            ],
                            'muted' => [
                                'soft' => 'border-border-default bg-bg-surface-muted shadow-[0_8px_22px_color-mix(in_oklab,var(--bg-overlay)_10%,transparent)]',
                                'strong' => 'border-border-default bg-bg-surface-muted shadow-[0_8px_22px_color-mix(in_oklab,var(--bg-overlay)_10%,transparent)]',
                            ],
                            'outlined' => [
                                'soft' => 'border-border-strong bg-bg-page shadow-[0_8px_20px_color-mix(in_oklab,var(--bg-overlay)_8%,transparent)]',
                                'strong' => 'border-border-strong bg-bg-page shadow-[0_8px_20px_color-mix(in_oklab,var(--bg-overlay)_8%,transparent)]',
                            ],
                            'success' => [
                                'soft' => 'border-[color-mix(in_oklab,var(--success)_30%,var(--border-default)_70%)] bg-success-soft shadow-[0_10px_24px_color-mix(in_oklab,var(--success)_8%,transparent)]',
                                'strong' => 'border-[color-mix(in_oklab,var(--success)_56%,var(--border-default)_44%)] bg-[color-mix(in_oklab,var(--success-soft)_62%,var(--success)_38%)] shadow-[0_12px_28px_color-mix(in_oklab,var(--success)_14%,transparent)]',
                            ],
                            'warning' => [
                                'soft' => 'border-[color-mix(in_oklab,var(--warning)_30%,var(--border-default)_70%)] bg-warning-soft shadow-[0_10px_24px_color-mix(in_oklab,var(--warning)_8%,transparent)]',
                                'strong' => 'border-[color-mix(in_oklab,var(--warning)_56%,var(--border-default)_44%)] bg-[color-mix(in_oklab,var(--warning-soft)_62%,var(--warning)_38%)] shadow-[0_12px_28px_color-mix(in_oklab,var(--warning)_14%,transparent)]',
                            ],
                            'info' => [
                                'soft' => 'border-[color-mix(in_oklab,var(--info)_30%,var(--border-default)_70%)] bg-info-soft shadow-[0_10px_24px_color-mix(in_oklab,var(--info)_8%,transparent)]',
                                'strong' => 'border-[color-mix(in_oklab,var(--info)_56%,var(--border-default)_44%)] bg-[color-mix(in_oklab,var(--info-soft)_62%,var(--info)_38%)] shadow-[0_12px_28px_color-mix(in_oklab,var(--info)_14%,transparent)]',
                            ],
                            'danger' => [
                                'soft' => 'border-[color-mix(in_oklab,var(--danger)_30%,var(--border-default)_70%)] bg-danger-soft shadow-[0_10px_24px_color-mix(in_oklab,var(--danger)_8%,transparent)]',
                                'strong' => 'border-[color-mix(in_oklab,var(--danger)_56%,var(--border-default)_44%)] bg-[color-mix(in_oklab,var(--danger-soft)_62%,var(--danger)_38%)] shadow-[0_12px_28px_color-mix(in_oklab,var(--danger)_14%,transparent)]',
                            ],
                        ],
                        'highlight_line' => [
                            'default' => 'bg-[linear-gradient(90deg,var(--border-default),var(--border-strong),var(--border-default))]',
                            'muted' => 'bg-[linear-gradient(90deg,var(--border-default),var(--border-strong),var(--border-default))]',
                            'outlined' => 'bg-[linear-gradient(90deg,var(--border-default),var(--border-strong),var(--border-default))]',
                            'success' => 'bg-[linear-gradient(90deg,var(--success-soft),var(--success),var(--success-soft))]',
                            'warning' => 'bg-[linear-gradient(90deg,var(--warning-soft),var(--warning),var(--warning-soft))]',
                            'info' => 'bg-[linear-gradient(90deg,var(--info-soft),var(--info),var(--info-soft))]',
                            'danger' => 'bg-[linear-gradient(90deg,var(--danger-soft),var(--danger),var(--danger-soft))]',
                        ],
                        'padding' => [
                            'with_header' => 'px-5 pb-5 pt-4',
                            'without_header' => 'p-5',
                        ],
                        'header' => [
                            'container' => 'mb-4 flex items-start justify-between gap-3 border-b border-border-default pb-3',
                            'text_wrap' => 'space-y-0.5',
                            'title' => 'text-base font-semibold text-text-primary',
                            'subtitle' => 'text-sm text-text-muted',
                            'actions' => 'shrink-0',
                        ],
                        'body' => 'text-text-secondary',
                        'footer' => 'mt-4 border-t border-border-default pt-3 text-sm text-text-muted',
                    ],
                ],
                'checkbox' => [
                    'class' => [
                        'wrapper' => 'space-y-1.5',
                        'label' => [
                            'container' => 'flex items-start gap-2.5',
                            'enabled' => 'cursor-pointer',
                            'disabled' => 'cursor-not-allowed',
                            'text_wrap' => 'space-y-1',
                            'text' => 'block text-sm text-text-primary',
                            'required_mark' => 'text-danger',
                        ],
                        'description' => 'block text-xs text-text-secondary',
                        'input' => [
                            'native' => 'peer sr-only',
                            'control' => [
                                'base' => 'mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-md border bg-bg-surface transition peer-focus-visible:outline-none peer-focus-visible:ring-2 peer-focus-visible:ring-focus-ring peer-checked:border-brand peer-checked:bg-brand peer-checked:[&>svg]:opacity-100 peer-disabled:opacity-70',
                                'state' => [
                                    'default' => 'border-border-default',
                                    'error' => 'border-danger',
                                ],
                            ],
                        ],
                        'check_icon' => [
                            'svg' => 'h-3.5 w-3.5 text-white opacity-0 transition-opacity',
                        ],
                        'error' => 'text-xs font-medium text-danger',
                    ],
                ],
                'link' => [
                    'class' => [
                        'base' => 'inline-flex items-center gap-1.5 rounded-sm text-sm font-medium transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring',
                        'interaction' => [
                            'enabled' => 'cursor-pointer',
                            'disabled' => 'pointer-events-none cursor-not-allowed opacity-60',
                        ],
                        'icon_only' => [
                            'enabled' => 'justify-center p-0',
                            'disabled' => 'p-0',
                        ],
                        'variant' => [
                            'primary' => [
                                'soft' => 'text-[color-mix(in_oklab,var(--brand)_76%,var(--text-secondary)_24%)] hover:text-brand',
                                'strong' => 'text-brand hover:text-brand-hover',
                            ],
                            'secondary' => [
                                'soft' => 'text-text-secondary hover:text-text-primary',
                                'strong' => 'text-text-primary hover:text-[color-mix(in_oklab,var(--text-primary)_82%,var(--info)_18%)]',
                            ],
                            'success' => [
                                'soft' => 'text-[color-mix(in_oklab,var(--success)_76%,var(--text-secondary)_24%)] hover:text-success',
                                'strong' => 'text-success hover:text-[color-mix(in_oklab,var(--success)_84%,var(--text-primary)_16%)]',
                            ],
                            'warning' => [
                                'soft' => 'text-[color-mix(in_oklab,var(--warning)_74%,var(--text-secondary)_26%)] hover:text-warning',
                                'strong' => 'text-warning hover:text-[color-mix(in_oklab,var(--warning)_84%,var(--text-primary)_16%)]',
                            ],
                            'info' => [
                                'soft' => 'text-[color-mix(in_oklab,var(--info)_74%,var(--text-secondary)_26%)] hover:text-info',
                                'strong' => 'text-info hover:text-[color-mix(in_oklab,var(--info)_84%,var(--text-primary)_16%)]',
                            ],
                            'danger' => [
                                'soft' => 'text-[color-mix(in_oklab,var(--danger)_74%,var(--text-secondary)_26%)] hover:text-danger',
                                'strong' => 'text-danger hover:text-[color-mix(in_oklab,var(--danger)_84%,var(--text-primary)_16%)]',
                            ],
                        ],
                        'underline' => [
                            'hover' => 'no-underline hover:underline focus-visible:underline',
                            'always' => 'underline',
                            'never' => 'no-underline hover:no-underline focus-visible:no-underline',
                        ],
                        'underline_style' => [
                            'solid' => 'decoration-solid',
                            'dashed' => 'decoration-dashed',
                            'dotted' => 'decoration-dotted',
                        ],
                        'underline_offset' => [
                            'none' => 'underline-offset-0',
                            'sm' => 'underline-offset-2',
                            'md' => 'underline-offset-4',
                            'lg' => 'underline-offset-8',
                        ],
                        'icon' => [
                            'default' => 'h-4 w-4 shrink-0',
                        ],
                    ],
                ],
                'modal' => [
                    'class' => [
                        'root' => 'fixed inset-0 z-50 pointer-events-none',
                        'overlay' => 'pointer-events-auto absolute inset-0 bg-bg-overlay backdrop-blur-[2px]',
                        'viewport' => [
                            'base' => 'relative h-full p-3 sm:p-4',
                            'scroll' => [
                                'modal' => 'overflow-hidden',
                                'body' => 'overflow-y-auto',
                            ],
                        ],
                        'align' => 'flex min-h-full justify-center items-start pt-4 sm:pt-6',
                        'panel' => [
                            'base' => 'pointer-events-auto w-full max-h-[calc(100vh-2rem)] rounded-lg border border-border-default bg-bg-surface-muted shadow-[0_18px_42px_color-mix(in_oklab,var(--bg-overlay)_24%,transparent)]',
                            'size' => [
                                'sm' => 'max-w-md',
                                'md' => 'max-w-2xl',
                                'lg' => 'max-w-4xl',
                            ],
                            'overflow' => [
                                'hidden' => 'overflow-hidden',
                                'visible' => 'overflow-visible',
                            ],
                        ],
                        'header' => [
                            'container' => 'flex items-start justify-between gap-3 border-b border-border-strong px-5 pb-3 pt-4',
                            'text_wrap' => 'space-y-1',
                            'title' => 'text-base font-semibold text-text-primary',
                            'description' => 'text-sm text-text-muted',
                        ],
                        'close_button' => 'inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-sm text-text-muted transition hover:text-text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring',
                        'content' => [
                            'base' => 'px-5 py-4 text-sm text-text-secondary',
                            'scroll' => [
                                'modal' => 'max-h-[calc(100vh-12rem)] overflow-y-auto',
                                'body' => 'max-h-none overflow-visible',
                            ],
                        ],
                        'footer' => 'border-t border-border-strong px-5 py-3 text-sm text-text-muted',
                        'sr_only' => 'sr-only',
                    ],
                ],
                'table_filter' => [
                    'class' => [
                        'toolbar' => 'flex flex-wrap items-center gap-2',
                        'quick_search' => [
                            'form' => 'flex flex-1 items-center gap-2 sm:flex-none',
                            'field_wrap' => 'relative min-w-0',
                            'reset_link' => 'absolute right-2 top-1/2 -translate-y-1/2 text-text-muted transition hover:text-text-primary',
                        ],
                        'dependent_select' => [
                            'wrapper' => 'space-y-1.5',
                            'label' => 'block text-sm font-normal text-text-primary',
                            'control' => 'block w-full appearance-none rounded-md border border-border-default bg-bg-surface px-3.5 py-2.5 pr-10 text-sm text-text-primary transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring disabled:cursor-not-allowed disabled:opacity-70',
                            'hint' => 'text-xs text-text-muted',
                            'loading' => 'text-xs text-text-muted',
                            'error' => 'text-xs font-medium text-danger',
                        ],
                        'actions' => 'flex flex-wrap items-center gap-2 pt-4',
                    ],
                ],
                'table_index' => [
                    'class' => [
                        'wrapper' => 'space-y-3',
                        'table_wrapper' => 'overflow-x-auto',
                        'table' => 'min-w-full divide-y divide-border-default text-sm',
                        'head' => [
                            'row' => 'text-text-muted bg-bg-surface-muted',
                            'cell' => 'font-normal text-text-muted',
                            'action_cell' => 'text-right font-normal text-text-muted',
                        ],
                        'body' => 'divide-y divide-border-default',
                        'row' => [
                            'hover' => 'transition-colors hover:bg-bg-surface-muted/60',
                        ],
                        'index_cell' => 'text-center font-normal text-text-secondary',
                        'empty_cell' => 'text-center text-text-muted',
                        'row_action' => [
                            'cell' => 'text-right',
                            'container' => 'inline-flex items-center justify-end gap-4',
                        ],
                        'footer' => [
                            'container' => 'flex flex-col items-center gap-2 lg:flex-row lg:items-center lg:justify-between',
                            'paginator_wrap' => 'flex w-full flex-col items-center gap-2 lg:flex-row lg:items-center lg:justify-between',
                            'pagination_wrap' => 'flex justify-center lg:justify-end',
                            'summary_wrap' => 'flex w-full justify-end',
                            'summary_text' => 'text-right text-xs text-text-muted',
                            'rows_control_wrap' => 'inline-flex items-center gap-2',
                            'rows_control_label' => 'text-xs text-text-muted',
                            'rows_control_select' => 'w-16 [&_select]:py-1.5 [&_select]:text-xs [&_select]:pr-8',
                        ],
                    ],
                ],
                'button' => [
                    'class' => [
                        'base' => 'inline-flex items-center justify-center gap-2 rounded-sm border text-sm font-medium transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring disabled:cursor-not-allowed disabled:opacity-60',
                        'variant' => [
                            'primary' => [
                                'soft' => 'border-[color-mix(in_oklab,var(--brand)_30%,var(--border-default)_70%)] bg-brand-soft text-text-primary hover:bg-[color-mix(in_oklab,var(--brand-soft)_78%,var(--brand)_22%)]',
                                'strong' => 'border-transparent bg-brand text-text-inverse hover:bg-brand-hover',
                            ],
                            'secondary' => [
                                'soft' => 'border-border-default bg-[color-mix(in_oklab,var(--bg-surface-muted)_84%,var(--bg-surface)_16%)] text-text-secondary hover:text-text-primary',
                                'strong' => 'border-border-strong bg-bg-surface text-text-primary hover:bg-bg-surface-muted',
                            ],
                            'success' => [
                                'soft' => 'border-[color-mix(in_oklab,var(--success)_30%,var(--border-default)_70%)] bg-success-soft text-success hover:bg-[color-mix(in_oklab,var(--success-soft)_82%,var(--success)_18%)]',
                                'strong' => 'border-transparent bg-success text-text-inverse hover:opacity-90',
                            ],
                            'warning' => [
                                'soft' => 'border-[color-mix(in_oklab,var(--warning)_30%,var(--border-default)_70%)] bg-warning-soft text-warning hover:bg-[color-mix(in_oklab,var(--warning-soft)_82%,var(--warning)_18%)]',
                                'strong' => 'border-transparent bg-warning text-text-inverse hover:opacity-90',
                            ],
                            'info' => [
                                'soft' => 'border-[color-mix(in_oklab,var(--info)_30%,var(--border-default)_70%)] bg-info-soft text-info hover:bg-[color-mix(in_oklab,var(--info-soft)_82%,var(--info)_18%)]',
                                'strong' => 'border-transparent bg-info text-text-inverse hover:opacity-90',
                            ],
                            'danger' => [
                                'soft' => 'border-[color-mix(in_oklab,var(--danger)_30%,var(--border-default)_70%)] bg-danger-soft text-danger hover:bg-[color-mix(in_oklab,var(--danger-soft)_82%,var(--danger)_18%)]',
                                'strong' => 'border-transparent bg-danger text-text-inverse hover:opacity-90',
                            ],
                            'ghost' => [
                                'soft' => 'border-transparent bg-transparent text-text-secondary hover:bg-[color-mix(in_oklab,var(--bg-surface-muted)_80%,var(--border-strong)_20%)] hover:text-text-primary',
                                'strong' => 'border-transparent bg-transparent text-text-secondary hover:bg-[color-mix(in_oklab,var(--bg-surface-muted)_80%,var(--border-strong)_20%)] hover:text-text-primary',
                            ],
                        ],
                        'size' => [
                            'base' => [
                                'sm' => 'h-8 px-3 text-xs',
                                'md' => 'h-9 px-3.5 text-sm',
                                'lg' => 'h-10 px-4 text-sm',
                            ],
                            'icon_only' => [
                                'sm' => 'h-8 w-8 p-0',
                                'md' => 'h-9 w-9 p-0',
                                'lg' => 'h-10 w-10 p-0',
                            ],
                        ],
                        'state' => [
                            'disabled' => 'pointer-events-none cursor-not-allowed opacity-60',
                            'enabled' => 'cursor-pointer',
                            'full_width' => 'w-full',
                        ],
                        'icon' => [
                            'default' => 'h-4 w-4 shrink-0',
                            'loading' => 'h-4 w-4 shrink-0 animate-spin',
                        ],
                    ],
                ],
            ],
            'behavior' => [
                'table_index' => [
                    'rows_per_page' => [
                        'options' => [
                            0 => 5,
                            1 => 10,
                            2 => 25,
                            3 => 50,
                        ],
                        'default' => 10,
                    ],
                ],
            ],
        ],
    ],
];
