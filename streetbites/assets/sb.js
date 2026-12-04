/*
 * StreetBites – the pop-up forms.
 * A button with data-form="item" copies <template id="form-item"> into the pop-up and fills it
 * with data-record. The form is sent to save.php with fetch(); PHP answers with JSON:
 *   { ok: true,  message: "...", goTo: "order.php?id=5" }   -> reload or go to the new page
 *   { ok: false, message: "...", errors: { price: "..." } }  -> show the messages in the pop-up
 * PHP checks everything again (app/Tables/), so nothing here is trusted by the server.
 */
(function () {
    'use strict';

    var modal = document.getElementById('sticker-modal');
    var body = modal && modal.querySelector('.modal-body');
    var heading = modal && modal.querySelector('.modal-title');
    var alertBox = modal && modal.querySelector('.modal-alert');

    function peso(amount) {
        return '₱' + Number(amount).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    // ---------------------------------------------------------------- open a form
    function openForm(name, title, record) {
        var template = document.getElementById('form-' + name);
        if (!template || !modal) { return null; }
        body.replaceChildren(template.content.cloneNode(true));
        heading.textContent = title;
        alertBox.hidden = true;
        alertBox.textContent = '';
        var form = body.querySelector('form');
        form.record = record || {};
        Object.keys(form.record).forEach(function (key) {
            var field = form.elements.namedItem(key);
            if (field && form.record[key] !== null && field.value !== undefined) { field.value = form.record[key]; }
        });
        newAddressSwitch(form);
        liveSubtotal(form);
        modal.showModal();
        var first = form.querySelector('input:not([type=hidden]):not([disabled]), select');
        if (first) { first.focus(); }
        return form;
    }

    document.addEventListener('click', function (event) {
        var opener = event.target.closest('[data-form]');
        if (opener) {
            var record = {};
            try { record = JSON.parse(opener.getAttribute('data-record') || '{}'); } catch (error) { record = {}; }
            openForm(opener.getAttribute('data-form'), opener.getAttribute('data-title') || 'Edit', record);
            return;
        }
        var deleter = event.target.closest('[data-delete]');
        if (deleter) {
            var form = openForm('confirm', 'Are you sure?', {});
            if (form) {
                form.elements.namedItem('action').value = deleter.getAttribute('data-delete') + '.delete';
                form.elements.namedItem('id').value = deleter.getAttribute('data-id');
                form.querySelector('.confirm-question').textContent = deleter.getAttribute('data-question');
            }
            return;
        }
        if (event.target.closest('[data-close]') && modal) {
            modal.close();
        }
    });

    // ---------------------------------------------------------------- send a form
    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!modal || !modal.contains(form)) { return; }
        event.preventDefault();
        var button = form.querySelector('[type=submit]');
        var label = button.textContent;
        button.disabled = true;
        button.textContent = 'Saving…';
        form.querySelectorAll('.field-error').forEach(function (em) { em.textContent = ''; });
        form.querySelectorAll('.is-wrong').forEach(function (div) { div.classList.remove('is-wrong'); });
        alertBox.hidden = true;

        fetch('save.php', {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'fetch' },
            credentials: 'same-origin'
        })
            .then(function (response) { return response.json(); })
            .then(function (answer) {
                if (answer.ok) {
                    if (answer.goTo) { window.location.href = answer.goTo; } else { window.location.reload(); }
                    return;
                }
                var notShown = [];
                Object.keys(answer.errors || {}).forEach(function (field) {
                    var em = form.querySelector('[data-error-for="' + field + '"]');
                    if (em) {
                        em.textContent = answer.errors[field];
                        em.closest('.field').classList.add('is-wrong');
                    } else {
                        notShown.push(answer.errors[field]);
                    }
                });
                alertBox.textContent = [answer.message].concat(notShown).join(' ');
                alertBox.hidden = false;
                var wrong = form.querySelector('.is-wrong input, .is-wrong select');
                if (wrong) { wrong.focus(); }
            })
            .catch(function () {
                alertBox.textContent = 'Could not reach the server. Check the connection and try again.';
                alertBox.hidden = false;
            })
            .finally(function () {
                button.disabled = false;
                button.textContent = label;
            });
    });

    // ---------------------------------------------------------------- customer: "+ New address…"
    function newAddressSwitch(form) {
        var select = form.elements.namedItem('address_id');
        var box = form.querySelector('[data-new-address]');
        if (!select || !box) { return; }
        var update = function () {
            var on = select.value === 'new';
            box.hidden = !on;
            box.querySelectorAll('input, select').forEach(function (el) { el.disabled = !on; });
        };
        select.addEventListener('change', update);
        update();
    }

    // ---------------------------------------------------------------- order item: live subtotal
    function liveSubtotal(form) {
        var output = form.querySelector('[data-subtotal]');
        if (!output) { return; }
        var item = form.elements.namedItem('item_id');
        var qty = form.elements.namedItem('quantity');
        var original = form.record;
        var update = function () {
            var option = item.options[item.selectedIndex];
            var price = option ? Number(option.getAttribute('data-price') || 0) : 0;
            // Same item as before: keep the price this order was charged.
            if (original.id && String(original.item_id) === item.value && original.unit) { price = Number(original.unit); }
            output.textContent = peso(price * (parseInt(qty.value, 10) || 0));
        };
        item.addEventListener('change', update);
        qty.addEventListener('input', update);
        update();
    }

    // ---------------------------------------------------------------- search boxes
    document.querySelectorAll('[data-filter]').forEach(function (box) {
        var target = box.getAttribute('data-filter');
        var area = document.querySelector(target);
        var empty = document.querySelector('[data-empty="' + target + '"]');
        if (!area) { return; }
        box.addEventListener('input', function () {
            var words = box.value.toLowerCase().split(/\s+/).filter(Boolean);
            var shown = 0;
            area.querySelectorAll('[data-text]').forEach(function (thing) {
                var text = thing.getAttribute('data-text');
                var match = words.every(function (w) { return text.indexOf(w) !== -1; });
                thing.hidden = !match;
                if (match) { shown += 1; }
            });
            if (empty) { empty.hidden = shown > 0; }
        });
    });

    // ---------------------------------------------------------------- show password
    document.querySelectorAll('[data-show-password]').forEach(function (box) {
        box.addEventListener('change', function () {
            document.querySelectorAll(box.getAttribute('data-show-password')).forEach(function (input) {
                input.type = box.checked ? 'text' : 'password';
            });
        });
    });
}());
