document.addEventListener("DOMContentLoaded", function () {

    const menuToggle = document.querySelector(".menu-toggle");
    const navLinks = document.querySelector(".nav-links");

    menuToggle.addEventListener("click", function () {

        navLinks.classList.toggle("active");

    });

});


jQuery(document).ready(function($) {

    // Get current service title
    var serviceName = $('#current-service').val();

    // Select service automatically in WPForms
    if (serviceName) {
        $('#wpforms-547-field_7').val(serviceName).trigger('change');
    }

});
