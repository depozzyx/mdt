// Step lists (home page «Етапи роботи», about page): on desktop a step opens on hover, after a
// short delay so passing over the list doesn't flick through every step; touch keeps the click.
// Lives outside the webpack bundle on purpose: production still runs its original 2021
// dist/main.js, and a from-source build is not a safe replacement for it (see CLAUDE.md).
jQuery(function ($) {
    if (!window.matchMedia || !window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        return;
    }
    var stepHoverTimer;
    $(document).on('mouseenter', '.progress__list .toggle__item', function () {
        var item = $(this);
        clearTimeout(stepHoverTimer);
        stepHoverTimer = setTimeout(function () {
            if (!item.hasClass('active')) {
                item.find('.toggle__item-header').trigger('click');
            }
        }, 150);
    }).on('mouseleave', '.progress__list .toggle__item', function () {
        clearTimeout(stepHoverTimer);
    });
});
