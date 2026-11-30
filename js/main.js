// Bravo - Minimal UI Interactions (no data logic)
// - Quantity controls on product details page
// - Admin sidebar collapse
// - Admin menu active state

$(function () {
    // Quantity controls (single instance, UI only)
    $('.qty-plus').on('click', function () {
        var $input = $('.qty-input');
        var current = parseInt($input.val(), 10);

        if (isNaN(current)) {
            current = 1;
        }

        var maximum = parseInt($input.attr('max'), 10);
        if (!isNaN(maximum) && current >= maximum) {
            current = maximum;
        } else {
            current += 1;
        }
        $input.val(current);
    });

    $('.qty-minus').on('click', function () {
        var $input = $('.qty-input');
        var current = parseInt($input.val(), 10);

        if (isNaN(current) || current <= 1) {
            current = 1;
        } else {
            current = current - 1;
        }

        $input.val(current);
    });

    // Admin sidebar toggle
    $('.admin-sidebar-toggle').on('click', function () {
        $('.admin-layout').toggleClass('sidebar-collapsed');
    });

    // Admin menu - highlight active page & dynamic title
    if (window.location.pathname.indexOf('admin') !== -1) {
        var adminPath = window.location.pathname.split('/').pop() || 'dashboard.php';
        var titles = { 'dashboard.php': 'Dashboard', 'products.php': 'Products', 'categories.php': 'Categories', 'orders.php': 'Orders', 'users.php': 'Users', 'login.php': 'Admin Login' };
        if (titles[adminPath]) document.title = titles[adminPath] + ' - Bravo Admin';
        $('.admin-menu a').each(function () {
            var href = $(this).attr('href');
            if (href && href.indexOf(adminPath) !== -1) {
                $(this).addClass('active');
            }
        });
    }
});


