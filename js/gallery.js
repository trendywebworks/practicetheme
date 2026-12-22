
jQuery(document).ready(function($) {

    $('.gallery-filters button').click(function() {

        // Remove active class from all buttons
        $('.gallery-filters button').removeClass('active');

        // Add active class to clicked button
        $(this).addClass('active');

        // Get selected category
        let filter = $(this).attr('data-filter');

        // Show all images
        if (filter === 'all') {
            $('.gallery-item').fadeIn();
        }

        // Show selected category images
        else {
            $('.gallery-item').hide();

            $('.gallery-item[data-category="' + filter + '"]').fadeIn();
        }

    });

});
