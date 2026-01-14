jQuery(function($){

    $('.ajax-category-wrapper').each(function () {

        const wrapper = $(this);
        const button  = wrapper.find('.load-more-cats');

        // 🔒 Exit if no button
        if (!button.length) {
            return;
        }

        const perPage = parseInt(wrapper.attr('data-per-page'), 10) || 0;
        const total   = parseInt(wrapper.attr('data-total'), 10) || 0;

        // 🔒 Nothing more to load
        if (!perPage || perPage >= total) {
            button.hide();
            return;
        }

        const taxonomy   = wrapper.attr('data-taxonomy') || '';
        const hideEmpty  = wrapper.attr('data-hide-empty') || 0;
        const metaField  = wrapper.attr('data-meta-field') || '';

        // Elementor controller flags 👇
        const term_image_size  = wrapper.attr('data-image-size');
        const hideImage  = wrapper.attr('data-hide-image') || '';
        const hideDesc   = wrapper.attr('data-hide-desc') || '';
        const hideCount  = wrapper.attr('data-hide-count') || '';
        const seeAllLabel = wrapper.find('span.seeAllBtn').html() || 'See all';
        const hideSeeAll = wrapper.attr('data-hide-see-all') || '';
        const descLimit  = wrapper.attr('data-description-limit') || 0;

        const include = wrapper.attr('data-include')
            ? JSON.parse(wrapper.attr('data-include'))
            : [];

        const exclude = wrapper.attr('data-exclude')
            ? JSON.parse(wrapper.attr('data-exclude'))
            : [];

        let page   = 2;
        let loaded = perPage;

        button.on('click', function (e) {
            e.preventDefault();

            if (button.prop('disabled')) {
                return;
            }

            button.prop('disabled', true).text('Loading...');

            $.ajax({
                url: AjaxCat.ajaxurl,
                type: 'POST',
                data: {
                    action: 'load_more_categories',
                    page: page,
                    taxonomy: taxonomy,
                    include: include,
                    exclude: exclude,
                    hide_empty: hideEmpty,
                    per_page: perPage,

                    // 🔥 pass controller settings
                    meta_field: metaField,
                    image_size: term_image_size,
                    hide_image: hideImage,
                    hide_desc: hideDesc,
                    hide_count: hideCount,
                    see_all_label: seeAllLabel,
                    hide_see_all: hideSeeAll,
                    description_limit: descLimit
                },
                success: function (response) {

                    if ($.trim(response)) {

                        wrapper.find('ul.terms').append(response);

                        loaded += perPage;
                        page++;

                        if (loaded >= total) {
                            button.fadeOut();
                        } else {
                            button.prop('disabled', false).text('Load More');
                        }

                    } else {
                        button.fadeOut();
                    }
                },
                error: function () {
                    button.prop('disabled', false).text('Load More');
                }
            });
        });

    });


    // $(document).on('click', '.load-more-cats', function(){
    //     var button = $(this);
    //     var page = parseInt(button.attr('data-page')) + 1;
    //     var cat_ids = button.attr('data-ids').split(',');
    //     var total_pages = button.attr('data-total-page');

    //     $.ajax({
    //         url: AjaxCat.ajaxurl,
    //         type: 'POST',
    //         data: {
    //             action: 'load_more_categories',
    //             page: page,
    //             cat_ids: cat_ids
    //         },
    //         beforeSend: function(){
    //             button.text('Loading...');
    //         },
    //         success: function(response){
    //             console.log(response);
    //             setTimeout(function(){
    //                 $('.wc-cat-loop .product-category').each(function(){
    //                     $(this).hover(
    //                         function() {
    //                             $(this).find('.category-text .category-description').stop(true, true).slideDown();
    //                         },
    //                         function() {
    //                             $(this).find('.category-text .category-description').stop(true, true).slideUp();
    //                         }
    //                     );
    //                 })
    //             }, 500);

    //             if ($.trim(response)) {
    //                 button.closest('.ajax-load-more-wrap').prev('.wc-custom-cat-loop').find('.ajax-category-list').append(response);
    //                 button.attr('data-page', page).text('Load More');
    //                 if(page == total_pages) {
    //                     button.parent().hide();
    //                 }
    //             } else {
    //                 button.text('No more categories').prop('disabled', true);
    //             }
    //         }
    //     });
    // });
});
