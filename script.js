document.addEventListener("DOMContentLoaded", function () {

    const deleteLinks = document.querySelectorAll(
        'a[href*="delete_product.php"]'
    );

    deleteLinks.forEach(function (link) {

        link.addEventListener("click", function (event) {

            const confirmed = confirm(
                "Are you sure you want to delete this product?"
            );

            if (!confirmed) {
                event.preventDefault();
            }

        });

    });

});