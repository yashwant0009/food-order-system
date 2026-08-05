<?php

include '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

?>

<div class="container py-5">

    <div class="text-center mb-5">

        <h1 class="fw-bold text-primary">
            Contact Us
        </h1>

        <p class="text-muted">
            We'd love to hear from you!
        </p>

    </div>

    <div class="row">

        <!-- Contact Information -->

        <div class="col-lg-5">

            <div class="card shadow h-100">

                <div class="card-body">

                    <h3 class="mb-4">
                        Restaurant Information
                    </h3>

                    <p>
                        <strong>📍 Address:</strong><br>
                        Main Road, Dharashiv, Maharashtra, India
                    </p>

                    <p>
                        <strong>📞 Phone:</strong><br>
                        +91 9876543210
                    </p>

                    <p>
                        <strong>📧 Email:</strong><br>
                        foodordering@gmail.com
                    </p>

                    <p>
                        <strong>🕒 Opening Hours:</strong><br>
                        Monday - Sunday<br>
                        10:00 AM - 11:00 PM
                    </p>

                </div>

            </div>

        </div>

        <!-- Contact Form -->

        <div class="col-lg-7">

            <div class="card shadow">

                <div class="card-body">

                    <h3 class="mb-4">
                        Send Us a Message
                    </h3>

                    <form>

                        <div class="mb-3">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                placeholder="Enter your name">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                class="form-control"
                                placeholder="Enter your email">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Subject
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                placeholder="Enter subject">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Message
                            </label>

                            <textarea
                                class="form-control"
                                rows="5"
                                placeholder="Write your message"></textarea>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary">

                            Send Message

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>