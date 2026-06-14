window.createLaravelComponentsTableIndex = window.createLaravelComponentsTableIndex || function () {
    return {
        init() {
            this.registerModalTriggers();
            this.registerPostActionTriggers();
            this.registerPostSubmitConfirmation();
        },
        registerModalTriggers() {
            this.$el.querySelectorAll('[data-lc-table-index-modal-trigger="true"]').forEach((element) => {
                if (element.dataset.lcTableIndexModalBound === 'true') {
                    return;
                }

                element.dataset.lcTableIndexModalBound = 'true';
                element.addEventListener('click', (event) => {
                    event.preventDefault();

                    const modalId = element.dataset.modalId || '';

                    if (modalId === '') {
                        return;
                    }

                    window.dispatchEvent(new CustomEvent('modal:open', {
                        detail: {
                            id: modalId,
                            payload: {
                                rowId: element.dataset.rowId || null,
                            },
                        },
                    }));
                });
            });
        },
        registerPostActionTriggers() {
            this.$el.querySelectorAll('[data-lc-table-index-post-trigger="true"]').forEach((element) => {
                if (element.dataset.lcTableIndexPostBound === 'true') {
                    return;
                }

                element.dataset.lcTableIndexPostBound = 'true';
                element.addEventListener('click', (event) => {
                    event.preventDefault();

                    const form = element.closest('form[data-lc-table-index-post-form="true"]');

                    if (!form) {
                        return;
                    }

                    form.requestSubmit();
                });
            });
        },
        registerPostSubmitConfirmation() {
            this.$el.querySelectorAll('form[data-lc-table-index-post-form="true"]').forEach((form) => {
                if (form.dataset.lcTableIndexSubmitBound === 'true') {
                    return;
                }

                form.dataset.lcTableIndexSubmitBound = 'true';
                form.addEventListener('submit', (event) => {
                    if (form.dataset.lcTableIndexConfirmed === 'true') {
                        form.dataset.lcTableIndexConfirmed = 'false';
                        return;
                    }

                    event.preventDefault();

                    const confirmText = form.dataset.confirmText || 'Apakah Anda yakin ingin melanjutkan?';
                    const confirmTitle = form.dataset.confirmTitle || 'Konfirmasi';

                    if (typeof window.Swal === 'undefined') {
                        if (window.confirm(confirmText)) {
                            form.dataset.lcTableIndexConfirmed = 'true';
                            form.requestSubmit();
                        }

                        return;
                    }

                    window.Swal.fire({
                        title: confirmTitle,
                        text: confirmText,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, lanjutkan',
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                        focusCancel: true,
                    }).then((result) => {
                        if (!result.isConfirmed) {
                            return;
                        }

                        form.dataset.lcTableIndexConfirmed = 'true';
                        form.requestSubmit();
                    });
                });
            });
        },
    };
};
