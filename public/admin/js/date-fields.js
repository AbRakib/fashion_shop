(function () {
    function initializeDateFields(root) {
        if (typeof window.flatpickr !== 'function') return;
        var fields = [];
        if (root.matches && root.matches('input[type="date"]')) fields.push(root);
        if (root.querySelectorAll) fields.push.apply(fields, root.querySelectorAll('input[type="date"]'));

        fields.forEach(function (field) {
            if (field._flatpickr) return;
            var required = field.required;
            var picker = window.flatpickr(field, {
                altInput: true,
                altFormat: 'd/m/y',
                dateFormat: 'Y-m-d',
                allowInput: true,
                disableMobile: true,
                minDate: field.getAttribute('min') || null,
                maxDate: field.getAttribute('max') || null,
                onReady: function (dates, value, instance) {
                    instance.altInput.placeholder = 'dd/mm/yy';
                    instance.altInput.required = required;
                    field.required = false;
                    if (field.id) {
                        document.querySelectorAll('label[for="' + CSS.escape(field.id) + '"]').forEach(function (label) {
                            label.addEventListener('click', function (event) {
                                event.preventDefault();
                                instance.altInput.focus();
                                instance.open();
                            });
                        });
                    }
                }
            });
            if (picker.altInput) picker.altInput.setAttribute('autocomplete', 'off');
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initializeDateFields(document);
        new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                mutation.addedNodes.forEach(function (node) {
                    if (node.nodeType === 1) initializeDateFields(node);
                });
            });
        }).observe(document.body, { childList: true, subtree: true });
    });
})();
