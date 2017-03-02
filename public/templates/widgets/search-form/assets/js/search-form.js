jQuery(document).ready(function ($) {
    "use strict";
    $(window).load(function () {
        $('form.search-properties-form').get(0).reset(); //clear form data on page load
    });

    /**
     * Slider Filter Jquery UI
     */
    $('.ere_widget_search_form').each(function () {
        var set_slider_filter = function (elm) {
            var $container = elm;
            var min = $container.attr('data-min-default');
            var max = $container.attr('data-max-default');
            var $sidebar_filter = $container.find('.sidebar-filter');
            var x, y;
            min = parseInt(min);
            max = parseInt(max);
            $sidebar_filter.slider({
                min: min,
                max: max,
                range: true,
                values: [min, max]
            });

            $sidebar_filter.slider({
                slide: function (event, ui) {
                    x = ui.values[0];
                    y = ui.values[1];
                    $container.attr('data-min', x);
                    $container.attr('data-max', y);
                    $container.find('input.min-input-request').attr('value', x);
                    $container.find('input.max-input-request').attr('value', y);
                    $container.find('span.min-value').html(x);
                    $container.find('span.max-value').html(y);
                },
                stop: function (event, ui) {
                    if ($("#ere_search_map_result").length > 0) {
                        var current_form = $(this).parents('form');
                        var form_widget = $(this).parents('form');
                        ere_search_on_change(current_form, form_widget);
                    }
                }
            });
        };
        $(".ere-sidebar-filter.sidebar-price").on('register.again', function () {
            $(".ere-sidebar-filter.sidebar-price").each(function () {
                var slider_filter = $(this);
                set_slider_filter(slider_filter);
            });
            $(".ere-sidebar-filter.sidebar-area").each(function () {
                var slider_filter = $(this);
                set_slider_filter(slider_filter);
            });
        });
        var register_slider_filter = function () {
            $(".ere-sidebar-filter").each(function () {
                var slider_filter = $(this);
                set_slider_filter(slider_filter);
            });
        };
        register_slider_filter();
    })
}); // end document ready