jQuery(document).ready(function ($) {
    "use strict";

    function execute_url_search() {
        $('#search-btn', '.search-properties-form').on('click', function (e) {
            e.preventDefault();
            var search_form = $(this).closest('.search-properties-form'),
                search_url = search_form.data('href'),
                search_field = [],
                query_string = '?',
                advanced = $('[name="advanced"]').attr('value');
            if(search_url.indexOf('?') !== -1) {
                query_string = '&';
            }
            $('.search-field', search_form).each(function () {
                var $this = $(this),
                    field_name = $this.attr('name'),
                    current_value = $this.val(),
                    default_value = $this.data('default-value');
                if($this.closest('.search-advanced-info').length != 1 || advanced == '1') {
                    if (current_value != default_value) {
                        search_field[field_name] = current_value;
                    }
                }
            });
            $('.ere-sidebar-filter', search_form).each(function () {
                var $this = $(this),
                    field_name_min = $this.find('.min-input-request').attr('name'),
                    field_name_max = $this.find('.max-input-request').attr('name'),
                    current_value_min = $this.find('.min-input-request').val(),
                    current_value_max = $this.find('.max-input-request').val(),
                    default_value_min = $this.data('min-default'),
                    default_value_max = $this.data('max-default');
                if($this.closest('.search-advanced-info').length != 1 || advanced == '1') {
                    if (current_value_min != default_value_min || current_value_max != default_value_max) {
                        search_field[field_name_min] = current_value_min;
                        search_field[field_name_max] = current_value_max;
                    }
                }
            });
            if(typeof(search_field['featured-search']) != 'undefined') {
                var other_feature = '';
                $('[name="other_feature"]', search_form).each(function () {
                    var $this = $(this),
                        value = $this.attr('value');
                    if ($this.is(':checked')) {
                        other_feature += value+";";
                    }
                });
                if(other_feature !== ''){
                    other_feature = other_feature.substring('0', other_feature.length - 1);
                    search_field['other_feature'] = other_feature;
                }
            }
            if(search_field !== []) {
                for (var k in search_field){
                    if (search_field.hasOwnProperty(k)) {
                        query_string += k+"="+search_field[k] + "&";
                    }
                }
            }
            query_string = query_string.substring('0', query_string.length - 1);
            window.location.href = search_url+query_string;
        });
    }
    execute_url_search();

    /* Slider filter use jquery UI*/
    function ere_set_slider_filter(elm){
        var $container = elm,
            min = parseInt($container.attr('data-min-default')),
            max = parseInt($container.attr('data-max-default')),
            min_value = $container.attr('data-min'),
            max_value = $container.attr('data-max'),
            $sidebar_filter = $container.find('.sidebar-filter'),
            x, y;
        $sidebar_filter.slider({
            min: min,
            max: max,
            range: true,
            values: [min_value, max_value],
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
                var current_form = $(this).parents('.search-properties-form');
                ere_search_on_change(current_form);

            }
        });
    }
    $(".ere-sidebar-filter.sidebar-price").on('register.again', function () {
        $(".ere-sidebar-filter.sidebar-price").each(function () {
            var slider_filter = $(this);
            ere_set_slider_filter(slider_filter);
        });
        $(".ere-sidebar-filter.sidebar-area").each(function () {
            var slider_filter = $(this);
            ere_set_slider_filter(slider_filter);
        });
    });
    function ere_register_slider_filter() {
        $(".ere-sidebar-filter").each(function (){
            var slider_filter = $(this);
            ere_set_slider_filter(slider_filter);
        });
    }
    ere_register_slider_filter();

    /* Setting value and display slider when value not is min or max*/
    function ere_set_slider_value() {
        $('.ere-sidebar-filter').each(function(){
            var $this = $(this),
                min_default = $this.attr('data-min-default'),
                max_default = $this.attr('data-max-default'),
                min_value = $this.attr('data-min'),
                max_value = $this.attr('data-max'),
                left = (min_value - min_default)/(max_default - min_default)*100+'%',
                width = (max_value - min_value)/(max_default - min_default)*100+'%',
                left_max = (max_value - min_default)/(max_default - min_default)*100+'%';
            $this.find('.ui-slider-range.ui-corner-all.ui-widget-header').css({
                'left': left,
                'width': width
            });
            $this.find('.ui-slider-handle.ui-corner-all.ui-state-default').css('left',left);
            $this.find('.ui-slider-handle.ui-corner-all.ui-state-default:last-child').css('left',left_max);
        })
    }
    ere_set_slider_value();

    /*Click show hide advanced search and search*/
    $('.search-properties-form .advanced-search-button').each(function () {
        var button_click = $(this);
        button_click.on('click', function (event) {
            var $button = $(this),
                $container = $button.parent().parent().parent(),
                input = button_click.find('input[name="advanced"]'),
                status = input.attr('value');
            $container.find('.search-advanced-info').slideToggle();
            if (status == '0') {
                input.attr('value', '1');
            } else {
                input.attr('value', '0');
            }

            var current_form = $(this).parents('.search-properties-form');
            ere_search_on_change_price(current_form);
            ere_search_on_change(current_form);

        });
    });

    $('.other-featured .enable-featured .button-other-featured').each(function () {
        var button_click = $(this);
        button_click.on('click', function (event) {
            event.preventDefault();
            var $button = $(this),
                $enable_button = $button.parent(),
                $container = $button.parent().parent(),
                input = $('input[name="featured-search"]',$enable_button);
            $container.find('.featured-list').slideToggle();
            $button.toggleClass('show');
            if ($button.hasClass('show') == true) {
                $button.find('.hide-featured-text').removeClass('hide');
                $button.find('.show-featured-text').addClass('hide');
                input.attr('value', '1');
            } else {
                $button.find('.hide-featured-text').addClass('hide');
                $button.find('.show-featured-text').removeClass('hide');
                input.attr('value', '0');
            }
            var current_form = $(this).parents('.search-properties-form');
            ere_search_on_change_price(current_form);
            ere_search_on_change(current_form);

        });
    });

    if (typeof ere_search_vars !== "undefined") {
        /*=========================================================
         * Auto complete get text input and search after change text
         * =========================================================*/
        var keyword_auto_complete = ere_search_vars.keyword_auto_complete;
        var ere_auto_complete = function () {
            var ere_source = $.parseJSON(keyword_auto_complete);
            var ere_auto = $('input[name="keyword"]').autocomplete({
                source: ere_source,
                delay: 300,
                minLength: 1,
                change: function () {
                    var current_form = $(this).parents('.search-properties-form');
                    ere_search_on_change_price(current_form);
                    ere_search_on_change(current_form);

                }
            });
            ere_auto.autocomplete('option', 'change');
        };
        ere_auto_complete();

        var ere_title_auto_complete = function(){
            var count_prop = 0,
                auto_complete_container = $('.ere-result-by-title');
            $('input[name="title"]').keyup(function(){
                var $this = $( this ),
                    ere_result_by_title = $this.parents().find( '.ere-result-by-title' );
                if ( $( this ).val().length >= 2 ) {
                    ere_result_by_title.fadeIn();
                    $.ajax({
                        type: 'POST',
                        url: ajaxurl,
                        data: {
                            'action': 'ere_title_auto_complete_search',
                            'title': $( this ).val()
                        },
                        beforeSend: function( ) {
                            count_prop++;
                            if ( count_prop == 1 ) {
                                ere_result_by_title.html('<div class="processing-title"><i class="fa fa-spinner fa-spin fa-fw"></i></div>');
                            }
                        },
                        success: function(data) {
                            count_prop--;
                            if ( count_prop == 0 ) {
                                ere_result_by_title.show();
                                if( data != '' ) {
                                    ere_result_by_title.empty().html(data).bind();
                                    ere_check_scroll_result_by_title();
                                    ere_result_by_title.find('a.link-close').on('click',function(event){
                                        event.preventDefault();
                                        ere_result_by_title.fadeOut();
                                    });
                                }
                            }
                        },
                        error: function(xhr) {
                            count_prop--;
                            if ( count_prop == 0 ) {
                                ere_result_by_title.html('<div class="processing-title"><i class="fa fa-spinner fa-spin fa-fw"></i></div>');
                            }
                            var err = eval("(" + xhr.responseText + ")");
                            console.log(err.Message);
                        }
                    });
                } else {
                    auto_complete_container.fadeOut();
                }
            });
            auto_complete_container.on( 'click', 'li', function (){
                $('input[name="title"]').val( $( this ).data( 'text' ) );
                auto_complete_container.fadeOut();
            }).bind();
        };
        ere_title_auto_complete();

        var ajaxurl = ere_search_vars.ajax_url;

        //Search on change result ajax property
        var ere_search_on_change = function (current_form) {
            var country, cities, state, title, area, status, type, bedrooms, bathrooms, min_price, max_price,
                advanced, min_area, max_area, keyword, garage, min_year, max_year, features, labels, min_garage_area,
                max_garage_area, min_land_area, max_land_area, featured_enable;
            title = current_form.find('input[name="title"]').val();
            keyword = current_form.find('input[name="keyword"]').val();
            cities = current_form.find('select[name="cities"]').val();
            type = current_form.find('select[name="types"]').val();
            status = current_form.find('select[name="status"]').val();
            bedrooms = current_form.find('select[name="bedrooms"]').val();
            bathrooms = current_form.find('select[name="bathrooms"]').val();
            min_price = current_form.find('.ere-sidebar-filter.sidebar-price').attr('data-min');
            max_price = current_form.find('.ere-sidebar-filter.sidebar-price').attr('data-max');
            min_area = current_form.find('.ere-sidebar-filter.sidebar-area').attr('data-min');
            max_area = current_form.find('.ere-sidebar-filter.sidebar-area').attr('data-max');
            advanced = current_form.find('input[name="advanced"]').val();
            if(advanced == '1'){
                state = current_form.find('select[name="states"]').val();
                country = current_form.find('select[name="country"]').val();
                min_year = current_form.find('.ere-sidebar-filter.sidebar-year-built').attr('data-min');
                max_year = current_form.find('.ere-sidebar-filter.sidebar-year-built').attr('data-max');
                labels = current_form.find('select[name="labels"]').val();
                garage = current_form.find('select[name="garage"]').val();
                min_garage_area = current_form.find('.ere-sidebar-filter.sidebar-garage-area').attr('data-min');
                max_garage_area = current_form.find('.ere-sidebar-filter.sidebar-garage-area').attr('data-max');
                min_land_area = current_form.find('.ere-sidebar-filter.sidebar-land-area').attr('data-min');
                max_land_area = current_form.find('.ere-sidebar-filter.sidebar-land-area').attr('data-max');
                featured_enable = current_form.find('input[name="featured-search"]').val();
                if(featured_enable == '1'){
                    features = '';
                    current_form.find('.featured-list input[type=checkbox]:checked').each(function () {
                        features += $(this).val() + ';';
                    });
                    if(features != '') {
                        features = features.substring(0, features.length-1);
                    }
                }
            }

            var search_type = '';
            if($(".list-property-result-ajax ").length > 0){
                search_type = 'map_and_content';
            }

            ere_properties_search(title, keyword, cities, type, status, bedrooms, bathrooms, min_price, max_price,
                min_area, max_area, country, state, min_year, max_year, labels, garage, min_garage_area,
                max_garage_area, min_land_area, max_land_area, features, search_type);
        };
        var ere_properties_search = function (title, address_keyword, cities, type, status, bedrooms, bathrooms, min_price, max_price, min_area, max_area, country, state, min_year, max_year, labels, garage, min_garage_area, max_garage_area, min_land_area, max_land_area, features, search_type) {
            $.ajax({
                dataType: 'json',
                url: ajaxurl,
                data: {
                    'action': 'ere_property_search_ajax',
                    'title': title,
                    'address_keyword': address_keyword,
                    'cities': cities,
                    'type': type,
                    'status': status,
                    'bedrooms': bedrooms,
                    'bathrooms': bathrooms,
                    'min_price': min_price,
                    'max_price': max_price,
                    'min_area': min_area,
                    'max_area': max_area,
                    'country': country,
                    'state': state,
                    'min_year': min_year,
                    'max_year': max_year,
                    'labels': labels,
                    'garage': garage,
                    'min_garage_area': min_garage_area,
                    'max_garage_area': max_garage_area,
                    'min_land_area': min_land_area,
                    'max_land_area': max_land_area,
                    'features': features,
                    'search_type': search_type,
                },
                success: function (data) {
                    if(search_type == 'map_and_content') {
                        var $container = $('.owl-carousel', '.list-property-result-ajax'),
                            $wrap = $('.list-property-result-ajax');
                        $container.empty();
                        if (data.success === false) {
                            $wrap.find('.title-result h2 .number-result').hide();
                            $wrap.find('.title-result h2 .text-no-result').show();
                            $wrap.find('.title-result h2 .text-result').hide();
                        } else {
                            var $newElems = $('.property-item', data.property_html);
                            $container.css('opacity', 0);
                            $container.trigger('destroy.owl.carousel');
                            $container.html($newElems);
                            $container.css('opacity', 1);
                            $container.imagesLoaded(function () {
                                ERE.set_item_effect($newElems, 'hide');
                                ERE_Carousel.owlCarousel();
                                $newElems = $('.property-item', $container);
                                ERE.set_item_effect($newElems, 'show');
                            });
                            if ($newElems.length != '0') {
                                $wrap.find('.title-result h2 .number-result').html($newElems.length);
                                $wrap.find('.title-result h2 .number-result').show();
                                $wrap.find('.title-result h2 .text-no-result').hide();
                                $wrap.find('.title-result h2 .text-result').show();
                            }
                        }
                        ERE.favorite();
                        ERE.ere_tooltip();
                        ERE_Compare.register_event_compare();
                    }
                },
                error: function (xhr) {
                    var err = eval("(" + xhr.responseText + ")");
                    console.log(err.Message);
                }
            });
        };

        //Search on change price ajax
        var ere_search_on_change_price = function (current_form) {
            var type, status = '';
            type = current_form.find('select[name="types"]').val();
            status = current_form.find('select[name="status"]').val();
            ere_ajax_change_price(type, status);
        };
        var ere_ajax_change_price = function (type, status) {
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: ajaxurl,
                data: {
                    'action': 'ere_search_ajax_on_change_price',
                    'type': type,
                    'status': status
                },
                success: function (data) {
                    if (data.success === true) {
                        var price_array = data.property_price,
                            area_array = data.property_area;

                        /* Check and change price*/
                        if (price_array !== '' && price_array != null && price_array.length > 1) {
                            var min_price = Math.min.apply(null, price_array),
                                max_price = Math.max.apply(null, price_array);
                            $('.sidebar-price.ere-sidebar-filter').attr('data-min-default', min_price);
                            $('.sidebar-price.ere-sidebar-filter').attr('data-max-default', max_price);
                            $('.sidebar-price.ere-sidebar-filter').attr('data-min', min_price);
                            $('.sidebar-price.ere-sidebar-filter').attr('data-max', max_price);
                            $('.sidebar-price span.min-value').html(min_price);
                            $('.sidebar-price span.max-value').html(max_price);
                            $('.sidebar-price.ere-sidebar-filter input[name="min-price"]').attr('value', min_price);
                            $('.sidebar-price.ere-sidebar-filter input[name="max-price"]').attr('value', max_price);
                        }
                        /* Check and change area*/
                        if (area_array !== '' && area_array != null && area_array.length > 1) {
                            var min_area = Math.min.apply(null, area_array),
                                max_area = Math.max.apply(null, area_array);
                            $('.sidebar-area.ere-sidebar-filter').attr('data-min-default', min_area);
                            $('.sidebar-area.ere-sidebar-filter').attr('data-max-default', max_area);
                            $('.sidebar-area.ere-sidebar-filter').attr('data-min', min_area);
                            $('.sidebar-area.ere-sidebar-filter').attr('data-max', max_area);
                            $('.sidebar-area span.min-value').html(min_area);
                            $('.sidebar-area span.max-value').html(max_area);
                            $('.sidebar-area.ere-sidebar-filter input[name="min-area"]').attr('value', min_area);
                            $('.sidebar-area.ere-sidebar-filter input[name="max-area"]').attr('value', max_area);
                        }
                        var sliderPrice = $('.ere-sidebar-filter');
                        sliderPrice.trigger('register.again');
                    }
                },
                error: function (xhr) {
                    var err = eval("(" + xhr.responseText + ")");
                    console.log(err.Message);
                }
            });
        };

        $('.ere-search-properties').each(function(){
            var this_form = $(this);
            $('select[name="status"] ,select[name="types"]',this_form).on('change', function ()   {
                var current_form = $(this).parents('.search-properties-form');
                ere_search_on_change_price(current_form);
            });
        })
    }
});