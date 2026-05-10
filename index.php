<!DOCTYPE html>
<html>
<head>

    <title>Business Rating System</title>

    <meta charset="UTF-8">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    

          <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">
        <h2>Business Listing</h2>

        <button class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#businessModal">
            Add Business
        </button>
    </div>

    <div id="businessTable">
        <?php include 'includes/business_table.php'; ?>
    </div>

</div>

<!-- BUSINESS MODAL -->

<div class="modal fade" id="businessModal">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Business Form</h5>

                <button class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <form id="businessForm">

                    <input type="hidden" id="business_id" name="id">

                    <div class="mb-3">
                        <label>Name</label>

                        <input type="text"
                               class="form-control"
                               name="name"
                               id="name"
                               required>
                    </div>

                    <div class="mb-3">
                        <label>Address</label>

                        <textarea class="form-control"
                                  name="address"
                                  id="address"></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Phone</label>

                        <input type="text"
                               class="form-control"
                               name="phone"
                               id="phone">
                    </div>

                    <div class="mb-3">
                        <label>Email</label>

                        <input type="email"
                               class="form-control"
                               name="email"
                               id="email">
                    </div>

                    <button type="submit"
                            class="btn btn-success">
                        Save
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- RATING MODAL -->

<div class="modal fade" id="ratingModal">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">Submit Rating</h5>

                <button class="btn-close"
                        data-bs-dismiss="modal"></button>

            </div>

            <div class="modal-body">

                <form id="ratingForm">

                    <input type="hidden"
                           id="rating_business_id"
                           name="business_id">

                    <div class="mb-3">

                        <label>Name</label>

                        <input type="text"
                               class="form-control"
                               name="name"
                               required>

                    </div>

                    <div class="mb-3">

                        <label>Email</label>

                        <input type="email"
                               class="form-control"
                               name="email"
                               required>

                    </div>

                    <div class="mb-3">

                        <label>Phone</label>

                        <input type="text"
                               class="form-control"
                               name="phone"
                               required>

                    </div>

                    <div class="mb-3">

                        <label>Rating</label>

                        <div id="giveRating"></div>

                    </div>

                    <button type="submit"
                            class="btn btn-primary">
                        Submit Rating
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>