jQuery(function ($) {
    const list = $('#the-list');
    const { ids, nonce } = situSlideOrder;
    const selector = 'tr.situ-home-slide';
    const hint = 'Drag the handles to set the homepage order. The top slide appears first. You can also use the Up and Down arrow keys.';

    function slideIds() {
        return list.children(selector).map(function () {
            return Number(this.id.slice(5));
        }).get();
    }

    const rows = list.children('tr').filter(function () {
        return ids.includes(Number(this.id.slice(5)));
    }).addClass('situ-home-slide');
    const status = $('<p class="situ-slide-status" id="situ-slide-status">');
    list.closest('table').before(status);
    if (rows.length !== ids.length || slideIds().some((id, index) => id !== ids[index])) {
        status.append($('<a>').attr('href', 'edit.php?post_type=situ_slide').text('View homepage order to rearrange slides'));
        return;
    }
    status.text(hint);
    const handles = $('<button type="button" class="button situ-slide-handle" aria-describedby="situ-slide-status">')
        .attr('title', 'Drag to reorder')
        .append('<span class="dashicons dashicons-move" aria-hidden="true"></span>')
        .prependTo(rows.find('.column-title strong'))
        .attr('aria-label', function () {
            return 'Move ' + $(this).parent().text().trim();
        });

    let previous = ids;
    function save(focusHandle) {
        const order = slideIds();
        if (order.every((id, index) => id === previous[index])) {
            return;
        }
        list.sortable('disable');
        handles.prop('disabled', true);
        status.text('Saving homepage order…');
        $.post(ajaxurl, { action: 'situ_slide_order', nonce, previous, order })
            .done(function () {
                previous = order;
                status.text('Homepage order saved. ' + hint);
            })
            .fail(function () {
                // Restore the previous order without moving drafts or slides without images.
                const slots = list.children(selector).before('<tr class="situ-slide-slot"></tr>').detach();
                list.children('.situ-slide-slot').each(function (index) {
                    const row = slots.filter('#post-' + previous[index]);
                    $(this).replaceWith(row);
                });
                status.text('Order could not be saved. Refresh the page and try again.');
            })
            .always(function () {
                handles.prop('disabled', false);
                list.sortable('enable');
                if (focusHandle) {
                    focusHandle.focus();
                }
                wp.a11y.speak(status.text());
            });
    }

    list.sortable({
        items: selector,
        handle: '.situ-slide-handle',
        cancel: 'input,textarea,select,option',
        axis: 'y',
        placeholder: 'situ-slide-placeholder',
        forcePlaceholderSize: true,
        helper: function (event, row) {
            row.children().each(function () {
                $(this).width($(this).width());
            });
            return row;
        },
        stop: function (event, ui) {
            ui.item.children().css('width', '');
        },
        update: function () {
            save();
        }
    });

    handles.on('keydown', function (event) {
        if (event.key !== 'ArrowUp' && event.key !== 'ArrowDown') {
            return;
        }
        event.preventDefault();
        const row = $(this).closest(selector);
        const up = event.key === 'ArrowUp';
        const adjacent = up ? row.prevAll(selector).first() : row.nextAll(selector).first();
        if (adjacent.length) {
            row[up ? 'insertBefore' : 'insertAfter'](adjacent);
            save(this);
        }
    });
});
