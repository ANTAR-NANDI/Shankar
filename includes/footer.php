<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Footer</title>

        <!-- Bootstrap Css -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

        <!-- font awesome link -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
            integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />

        <style>
        .checked {
            color: orange;
        }

        .no-underline a {
            text-decoration: none !important;
            color: white;
        }

        .center li{
            text-align: center;
            margin:auto;
        }
        </style>
    </head>

    <body>
        <!-- Footer -->
        <?php
// Dynamically detect correct image path
$img_path = (file_exists("images/footer_image.jpg")) ? "images" : "../images";
?>

<footer class="bd-footer mt-5 bg-dark bg-gradient text-light no-underline">
    <div class="bg-info py-md-3 px-md-3">
        <ul class="d-flex list-unstyled fw-bold fs-4 m-0 center">
            <li class="">
                <i class="fa-solid fa-gift text-dark"></i>
                <a href="">Gift Vouchers</a>
            </li>
            <li class="px-3">
                <i class="fa-solid fa-truck-arrow-right text-dark"></i>
                <a href="">Free Shipping</a>
            </li>
            <li class="">
                <img src="<?php echo $img_path; ?>/whatsapp.png" alt="" width="26" height="22">
                <a href="https://web.whatsapp.com/" target="_blank">01515683058 <span class="small">(Only Chat)</span></a>
            </li>
        </ul>
    </div>

    <div class="container py-md-3 px-md-3">
        <div class="row m-0 p-0 d-flex">
            <div class="col-lg-3">
                <a class="d-inline-flex align-items-center text-body-emphasis text-decoration-none" href="">
                    <img src="<?php echo $img_path; ?>/footer_image.jpg" alt="" class="d-block me-2" height="50" width="50">
                    <span class="fs-3 fw-bold text-warning">Smart Office</span>
                </a>
                <p class="mb-2 small">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Id quasi placeat enim natus mollitia eum, aliquid quis officiis suscipit obcaecati?
                </p>
                <div class="mt-3">
                    <h5 class="">Follow Us</h5>
                    <ul class="list-unstyled d-flex">
                        <li>
                            <a class="navbar-brand" href="https://www.facebook.com/" target="_blank">
                                <img src="<?php echo $img_path; ?>/facebook.png" alt="" width="26" height="22">
                            </a>
                        </li>
                        <li>
                            <a class="navbar-brand" href="https://www.instagram.com/" target="_blank">
                                <img src="<?php echo $img_path; ?>/instagram.png" alt="" width="26" height="22">
                            </a>
                        </li>
                        <li>
                            <a class="navbar-brand" href="https://x.com/?lang=en" target="_blank">
                                <img src="<?php echo $img_path; ?>/twitter.png" alt="" width="26" height="22">
                            </a>
                        </li>
                        <li>
                            <a class="navbar-brand" href="https://web.whatsapp.com/" target="_blank">
                                <img src="<?php echo $img_path; ?>/whatsapp.png" alt="" width="26" height="22">
                            </a>
                        </li>
                        <li>
                            <a class="navbar-brand" href="https://www.youtube.com" target="_blank">
                                <img src="<?php echo $img_path; ?>/youtube.png" alt="" width="26" height="22">
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-6 col-lg-2 offset-lg-1">
                <h5>Information</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#">About Us</a></li>
                    <li class="mb-2"><a href="display_all.php">All Products</a></li>
                    <li class="mb-2"><a href="#">Privacy Policy</a></li>
                    <li class="mb-2"><a href="#">Terms & Conditions</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h5>Customer Care</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#">Help Center</a></li>
                    <li class="mb-2"><a href="#">How to Buy</a></li>
                    <li class="mb-2"><a href="#">Returns & Refunds</a></li>
                    <li class="mb-2"><a href="#">Contact Us</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h5>Community</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#">Issues</a></li>
                    <li class="mb-2"><a href="#">Discussions</a></li>
                    <li class="mb-2"><a href="#">Corporate Sponsors</a></li>
                    <li class="mb-2"><a href="#">Open Collective</a></li>
                </ul>
            </div>

            <!-- Rating Form -->
            <div class="col-6 col-lg-2">
                <form action="save_rating.php" method="post" id="ratingForm">
                    <h5>Reviews</h5>
                    <input type="hidden" name="rating" id="ratingInput" value="0">
                    <span class="fa fa-star" data-value="1"></span>
                    <span class="fa fa-star" data-value="2"></span>
                    <span class="fa fa-star" data-value="3"></span>
                    <span class="fa fa-star" data-value="4"></span>
                    <span class="fa fa-star" data-value="5"></span>
                    <button type="submit" class="btn btn-warning mt-2">Submit</button>
                </form>
            </div>
        </div>
    </div>
</footer>

    </body>

</html>


<!-- JS for Star Rating -->
<script>
const stars = document.querySelectorAll('#ratingForm .fa-star');
const ratingInput = document.getElementById('ratingInput');

stars.forEach((star) => {
    star.addEventListener('click', () => {
        const rating = parseInt(star.getAttribute('data-value'));
        ratingInput.value = rating; // Hidden input update

        // Remove previous checked
        stars.forEach(s => s.classList.remove('checked'));

        // Add checked to clicked star and all before it
        for (let i = 0; i < rating; i++) {
            stars[i].classList.add('checked');
        }
    });
});
</script>