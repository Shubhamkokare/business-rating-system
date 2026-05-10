$(document).ready(function () {

    loadBusinesses();

    /* =========================
       SHOW STARS
    ==========================*/
    function renderStars(score) {

        let fullStars = Math.floor(score);
        let halfStar = (score - fullStars) >= 0.5;
        let emptyStars = 5 - fullStars - (halfStar ? 1 : 0);

        let stars = '';

        // full stars
        for (let i = 0; i < fullStars; i++) {
            stars += '<i class="fa-solid fa-star text-warning"></i> ';
        }

        // half star
        if (halfStar) {
            stars += '<i class="fa-solid fa-star-half-stroke text-warning"></i> ';
        }

        // empty stars
        for (let i = 0; i < emptyStars; i++) {
            stars += '<i class="fa-regular fa-star text-warning"></i> ';
        }

        return stars;
    }

    /* =========================
       DISPLAY BUSINESS STARS
    ==========================*/
    function initializeRating() {

        $('.rating-view').each(function () {

            let score = parseFloat($(this).data('score')) || 0;

            $(this).html(renderStars(score));

        });

        // open rating modal
        $('.rating-view').off('click').on('click', function () {

            let businessId = $(this).data('id');

            $('#rating_business_id').val(businessId);

            new bootstrap.Modal(
                document.getElementById('ratingModal')
            ).show();

        });

    }

    /* =========================
       GIVE RATING STARS
    ==========================*/
    function initializeGiveRating() {

        let selectedRating = 0;

        let html = '';

        for (let i = 1; i <= 5; i++) {

            html += `
                <i class="fa-regular fa-star rating-star fs-3 text-warning"
                   data-value="${i}"
                   style="cursor:pointer"></i>
            `;
        }

        html += `<input type="hidden" name="score" id="score">`;

        $('#giveRating').html(html);

        // hover
        $(document).on('mouseenter', '.rating-star', function () {

            let value = $(this).data('value');

            $('.rating-star').each(function () {

                if ($(this).data('value') <= value) {

                    $(this)
                        .removeClass('fa-regular')
                        .addClass('fa-solid');

                } else {

                    $(this)
                        .removeClass('fa-solid')
                        .addClass('fa-regular');

                }

            });

        });

        // click
        $(document).on('click', '.rating-star', function () {

            selectedRating = $(this).data('value');

            $('#score').val(selectedRating);

        });

        // mouse leave
        $(document).on('mouseleave', '#giveRating', function () {

            $('.rating-star').each(function () {

                if ($(this).data('value') <= selectedRating) {

                    $(this)
                        .removeClass('fa-regular')
                        .addClass('fa-solid');

                } else {

                    $(this)
                        .removeClass('fa-solid')
                        .addClass('fa-regular');

                }

            });

        });

    }

    /* =========================
       LOAD BUSINESS TABLE
    ==========================*/
    function loadBusinesses() {

        $('#businessTable').load(
            'includes/business_table.php',
            function () {

                initializeRating();

            }
        );

    }

    initializeGiveRating();

    /* =========================
       ADD / UPDATE BUSINESS
    ==========================*/
    $('#businessForm').submit(function (e) {

        e.preventDefault();

        let url = ($('#business_id').val() == '')
            ? 'ajax/add_business.php'
            : 'ajax/update_business.php';

        $.ajax({

            url: url,
            type: 'POST',
            data: $(this).serialize(),

            success: function () {

                let modal = bootstrap.Modal.getInstance(
                    document.getElementById('businessModal')
                );

                modal.hide();

                $('#businessForm')[0].reset();

                $('#business_id').val('');

                loadBusinesses();

            }

        });

    });

    /* =========================
       EDIT BUSINESS
    ==========================*/
    $(document).on('click', '.editBtn', function () {

        let id = $(this).data('id');

        $.ajax({

            url: 'ajax/get_business.php',
            type: 'POST',
            data: { id: id },
            dataType: 'json',

            success: function (data) {

                $('#business_id').val(data.id);
                $('#name').val(data.name);
                $('#address').val(data.address);
                $('#phone').val(data.phone);
                $('#email').val(data.email);

                new bootstrap.Modal(
                    document.getElementById('businessModal')
                ).show();

            }

        });

    });

    /* =========================
       DELETE BUSINESS
    ==========================*/
    $(document).on('click', '.deleteBtn', function () {

        if (confirm('Delete this business?')) {

            $.ajax({

                url: 'ajax/delete_business.php',
                type: 'POST',
                data: {
                    id: $(this).data('id')
                },

                success: function () {

                    loadBusinesses();

                }

            });

        }

    });

    /* =========================
       SAVE RATING
    ==========================*/
    $('#ratingForm').submit(function (e) {

        e.preventDefault();

        $.ajax({

            url: 'ajax/save_rating.php',
            type: 'POST',
            data: $(this).serialize(),

            success: function () {

                let modal = bootstrap.Modal.getInstance(
                    document.getElementById('ratingModal')
                );

                modal.hide();

                $('#ratingForm')[0].reset();

                loadBusinesses();

            }

        });

    });

});