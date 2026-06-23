(function () {
    'use strict';

    var input = document.getElementById('tagInput');
    var list = document.getElementById('tagsChipList');
    var hidden = document.getElementById('tagsHidden');
    if (!input || !list || !hidden) return;

    var tags = [];

    function syncHidden() {
        hidden.value = tags.join(',');
    }

    function render() {
        list.innerHTML = '';
        tags.forEach(function (tag, index) {
            var chip = document.createElement('span');
            chip.className = 'tag-chip';
            chip.textContent = tag;

            var remove = document.createElement('button');
            remove.type = 'button';
            remove.setAttribute('aria-label', 'Remove tag ' + tag);
            remove.textContent = '\u00d7';
            remove.addEventListener('click', function () {
                tags.splice(index, 1);
                syncHidden();
                render();
            });

            chip.appendChild(remove);
            list.appendChild(chip);
        });
    }

    function addTag(raw) {
        var tag = raw.trim().replace(/,$/, '');
        if (!tag || tags.indexOf(tag) !== -1) return;
        if (tags.length >= 12) return;
        tags.push(tag);
        syncHidden();
        render();
    }

    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ',') {
            e.preventDefault();
            addTag(input.value);
            input.value = '';
        } else if (e.key === 'Backspace' && input.value === '' && tags.length) {
            tags.pop();
            syncHidden();
            render();
        }
    });

    input.addEventListener('blur', function () {
        if (input.value.trim()) {
            addTag(input.value);
            input.value = '';
        }
    });
})();
