(function () {
    'use strict';

    function showCheck(fieldEl, valid) {
        var check = fieldEl.querySelector('.field-status-check');
        if (!check) return;
        if (valid) {
            check.removeAttribute('hidden');
            check.style.display = 'flex'; // Explicit layout override
            fieldEl.classList.add('is-valid');
            fieldEl.classList.remove('is-invalid');
        } else {
            check.setAttribute('hidden', '');
            check.style.display = 'none';
            fieldEl.classList.remove('is-valid');
        }
    }

    function showError(fieldEl, message) {
        var err = fieldEl.querySelector('.field-error');
        if (!err) return;
        if (message) {
            err.textContent = message;
            err.removeAttribute('hidden');
            fieldEl.classList.add('is-invalid');
            fieldEl.classList.remove('is-valid');
        } else {
            err.textContent = '';
            err.setAttribute('hidden', '');
            fieldEl.classList.remove('is-invalid');
        }
    }

    function validateControl(control) {
        var fieldEl = control.closest('.dhx-field') || control.closest('.dob-field');
        if (!fieldEl) return true;

        var tag = control.tagName.toLowerCase();
        var type = (control.getAttribute('type') || '').toLowerCase();
        var required = control.hasAttribute('required');
        var value = control.value.trim();

        if (tag === 'select') {
            var ok = value !== '';
            if (required && !ok) {
                showError(fieldEl, 'Please select an option.');
                showCheck(fieldEl, false);
                return false;
            }
            if (ok) {
                showError(fieldEl, '');
                showCheck(fieldEl, true);
            } else {
                showError(fieldEl, '');
                showCheck(fieldEl, false);
            }
            return ok || !required;
        }

        if (type === 'number') {
            var num = parseFloat(value);
            var numOk = !required || (!isNaN(num) && num > 0);
            if (required && !numOk) {
                showError(fieldEl, 'Please enter a valid price.');
                showCheck(fieldEl, false);
                return false;
            }
            if (numOk && value !== '') {
                showError(fieldEl, '');
                showCheck(fieldEl, true);
            } else {
                showError(fieldEl, '');
                showCheck(fieldEl, false);
            }
            return numOk;
        }

        if (required && value === '') {
            showError(fieldEl, 'This field is required.');
            showCheck(fieldEl, false);
            return false;
        }

        if (control.id === 'dob_month' || control.id === 'dob_day' || control.id === 'dob_year') {
            var n = parseInt(value, 10);
            if (value === '') {
                showError(fieldEl, '');
                showCheck(fieldEl, false);
                return !required;
            }
            if (control.id === 'dob_month' && (n < 1 || n > 12)) {
                showError(fieldEl, 'Enter a valid month.');
                showCheck(fieldEl, false);
                return false;
            }
            if (control.id === 'dob_day' && (n < 1 || n > 31)) {
                showError(fieldEl, 'Enter a valid day.');
                showCheck(fieldEl, false);
                return false;
            }
            if (control.id === 'dob_year') {
                var yMax = new Date().getFullYear() - 13;
                if (n < 1900 || n > yMax) {
                    showError(fieldEl, 'Please enter a valid year');
                    showCheck(fieldEl, false);
                    return false;
                }
            }
            showError(fieldEl, '');
            showCheck(fieldEl, true);
            return true;
        }

        if (value !== '') {
            showError(fieldEl, '');
            showCheck(fieldEl, true);
            return true;
        }

        showError(fieldEl, '');
        showCheck(fieldEl, false);
        return !required;
    }

    function bindField(control) {
        control.addEventListener('input', function () {
            validateControl(control);
        });
        control.addEventListener('change', function () {
            validateControl(control);
        });
        control.addEventListener('blur', function () {
            validateControl(control);
        });
    }

    function validatePhotos(form) {
        var grid = form.querySelector('[data-photos-required]');
        if (!grid) return true;
        var input = grid.querySelector('[data-photo-input]');
        var err = form.querySelector('.photos-error');
        var hasFiles = input && input.files && input.files.length > 0;
        if (!hasFiles) {
            if (err) err.removeAttribute('hidden');
            return false;
        }
        if (err) err.setAttribute('hidden', '');
        return true;
    }

    var yearInput = document.getElementById('dob_year');
    if (yearInput) {
        var yearField = yearInput.closest('.dob-field');
        yearInput.addEventListener('focus', function () {
            if (yearField) yearField.classList.add('dob-year-active');
        });
        yearInput.addEventListener('blur', function () {
            if (yearField && !yearField.classList.contains('is-invalid')) {
                yearField.classList.remove('dob-year-active');
            }
        });
    }

    document.querySelectorAll('.dhx-validated-form').forEach(function (form) {
        form.querySelectorAll('.dhx-control, .dob-field input').forEach(bindField);

        var photoInput = form.querySelector('[data-photo-input]');
        if (photoInput) {
            photoInput.addEventListener('change', function () {
                validatePhotos(form);
            });
        }

        form.addEventListener('submit', function (e) {
            var ok = true;
            form.querySelectorAll('.dhx-control, .dob-field input[required]').forEach(function (control) {
                if (!validateControl(control)) ok = false;
            });
            if (!validatePhotos(form) && form.querySelector('[data-photos-required]')) {
                ok = false;
            }
            if (!ok) {
                e.preventDefault();
                var firstInvalid = form.querySelector('.is-invalid');
                if (firstInvalid) {
                    var focusTarget = firstInvalid.querySelector('.dhx-control, input');
                    if (focusTarget) focusTarget.focus();
                }
            }
        });
    });
})();
