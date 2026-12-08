(function () {
    'use strict';

    var $ = window.jQuery;
    var selector = '.cm-card form select.form-control';
    var invalidFocused = false;
    var errorId = 0;

    if (!$ || !$.fn.select2) {
        console.error('Select2 atau jQuery tidak tersedia; pilihan menggunakan select bawaan.');
        return;
    }

    function clearError(select) {
        if (!select._cmSelectError) return;
        select._cmSelectError.remove();
        select._cmSelectError = null;
        $(select).next('.select2').find('.select2-selection').removeAttr('aria-invalid aria-describedby');
    }

    function sync(select) {
        if (!$(select).hasClass('select2-hidden-accessible')) return;
        $(select).trigger('change.select2');
        if (select.validity.valid || select.matches(':disabled')) clearError(select);
    }

    function setup(select) {
        var $select = $(select);
        if ($select.hasClass('select2-hidden-accessible')) return;
        var label = select.labels && select.labels.length ? select.labels[0].textContent.trim()
            : select.getAttribute('aria-label');
        var modal = $select.closest('.modal');
        $select.select2({
            width: '100%',
            dropdownParent: modal.length ? modal : $(document.body),
            language: {
                noResults: function () { return 'Tidak ada hasil yang cocok.'; },
                searching: function () { return 'Mencari...'; }
            }
        });
        if (label) $select.next('.select2').find('.select2-selection').attr('aria-label', label);
        $select.on('select2:opening', function (event) {
            if (select.matches(':disabled')) event.preventDefault();
        });
        $select.on('select2:open', function () {
            window.setTimeout(function () {
                if (!$select.data('select2').isOpen()) return;
                var search = document.querySelector('.select2-container--open .select2-search__field');
                if (search) search.focus();
            }, 0);
        });
        $select.on('change', function () {
            if (select.validity.valid) clearError(select);
        });
    }

    function setupWithin(root) {
        if (root.nodeType !== 1) return;
        if (root.matches(selector)) setup(root);
        root.querySelectorAll(selector).forEach(setup);
    }

    function start() {
        setupWithin(document.body);
        var observer = new MutationObserver(function (mutations) {
            var pending = new Set();
            mutations.forEach(function (mutation) {
                var select = mutation.target.closest && mutation.target.closest(selector);
                if (select) pending.add(select);
                if (mutation.type === 'attributes' && mutation.target.tagName === 'FIELDSET') {
                    mutation.target.querySelectorAll(selector).forEach(function (item) { pending.add(item); });
                }
                mutation.addedNodes.forEach(setupWithin);
            });
            pending.forEach(sync);
        });
        observer.observe(document.body, {
            subtree: true, childList: true, characterData: true,
            attributes: true, attributeFilter: ['disabled', 'required']
        });

        document.addEventListener('invalid', function (event) {
            var select = event.target;
            if (!select.matches(selector) || !$(select).hasClass('select2-hidden-accessible')) return;
            event.preventDefault();
            if (!select._cmSelectError) {
                var error = document.createElement('span');
                error.id = 'cm-select-error-' + (++errorId);
                error.className = 'cm-select-error';
                error.setAttribute('role', 'alert');
                $(select).next('.select2').after(error);
                select._cmSelectError = error;
            }
            select._cmSelectError.textContent = select.validationMessage;
            $(select).next('.select2').find('.select2-selection')
                .attr({ 'aria-invalid': 'true', 'aria-describedby': select._cmSelectError.id });
            if (!invalidFocused) {
                invalidFocused = true;
                var details = select.closest('details');
                if (details) details.open = true;
                $(select).select2('open');
                window.setTimeout(function () { invalidFocused = false; }, 0);
            }
        }, true);

        document.addEventListener('reset', function (event) {
            window.setTimeout(function () {
                event.target.querySelectorAll(selector).forEach(function (select) {
                    sync(select);
                    clearError(select);
                });
            }, 0);
        });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
    else start();
}());
