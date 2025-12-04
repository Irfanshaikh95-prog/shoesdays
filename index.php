<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shoes Day</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Owl Carousel CSS -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #000;
            color: #fff;
        }

        .navbar .nav-link.active {
            color: #ffd700 !important;
            /* Gold color for active link */
            font-weight: 600;
        }

        .container-fluid {
            /* width: unset; */
            max-width: 1200px !important;
        }

        .navbar {
            background: #111;
            position: fixed;
            width: 100%;
            z-index: 99;
            border-bottom: 1px solid #fff;
        }

        .owl-carousel .owl-item img {
            display: block;
            width: 100%;
            height: 100%;
        }

        .carousel-inner {
            margin: 48px 0px;
        }

        .section-title {
            font-weight: 700;
            font-size: 2rem;
            background: linear-gradient(90deg, #b98e33, #b98e33);
            -webkit-background-clip: text;
            color: transparent;
        }

        .product-card {
            background: #fff;
            border-radius: 20px;
            padding: 15px;
            color: #000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .product-image img {
            width: 100%;
            height: 230px;
            object-fit: contain;
        }

        .rating {
            background: #f4f1ea;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 13px;
            width: fit-content;
            margin-top: 10px;
        }

        .variants {
            display: flex;
            gap: 10px;
            margin: 10px 0;
        }

        .variants img {
            width: 45px !important;
            height: 45px !important;
            background: #fff;
            padding: 5px;
            border-radius: 10px;
            border: 1px solid #ddd;
            cursor: pointer;
        }

        .title {
            font-size: 16px;
            font-weight: 600;
        }

        .price-box {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .price {
            font-size: 18px;
            font-weight: bold;
        }

        .old-price {
            text-decoration: line-through;
            color: #777;
        }

        .discount {
            color: green;
            font-weight: 600;
        }

        .add-cart-btn {
            width: 100%;
            background: #222;
            border: none;
            padding: 12px;
            border-radius: 30px;
            font-size: 16px;
            color: #fff;
            margin-top: 10px;
            cursor: pointer;
        }

        footer {
            background: #000;
            padding: 3rem;
            text-align: center;
        }

        .owl-nav {
            position: absolute;
            bottom: -60px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 15px;
        }

        .owl-nav button {
            background: #ffd700 !important;
            border-radius: 50% !important;
            height: 50px !important;
            width: 50px !important;
            color: #000 !important;
            border: none !important;
            font-size: 20px !important;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold fs-4 text-warning" href="#"><img src="img/logo.jpg" alt=""
                    style="width: 66px;"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto gap-lg-3">
                    <li class="nav-item"><a class="nav-link active" href="#slider">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#formal">Formal</a></li>
                    <li class="nav-item"><a class="nav-link" href="#casual">Casual</a></li>
                    <li class="nav-item"><a class="nav-link" href="#loafers">Loafers</a></li>
                    <li class="nav-item"><a class="nav-link" href="#sneakers">Sneakers</a></li>
                </ul>
                <button class="btn btn-outline-warning ms-3" data-bs-toggle="modal" data-bs-target="#cartModal">Cart
                    (<span id="cart-count">0</span>)</button>
            </div>
        </div>
    </nav>

    <!-- SLIDER -->
    <section id="slider" class="py-5 home">
        <div class="">
            <div id="shoeCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="img/desk.webp" class="d-block w-100">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section id="about" class="py-5">
        <div class="container-fluid text-center">
            <h2 class="section-title">About Shoes Day</h2>
            <p style="max-width:100%; margin:auto;">Shoes are a type of footwear worn to protect and comfort the feet,
                and they come in many styles for different purposes like athletic, formal, or safety. Originally
                designed for protection from the elements and terrain, shoes have also evolved into a fashion item that
                can indicate status. They are worn by humans to ease locomotion, prevent injuries, and provide support.
            </p>
        </div>
    </section>

    <!-- FORMAL -->
    <section id="formal" class="py-5">
        <div class="container-fluid">
            <h2 class="section-title text-start">Formal Shoes</h2>
            <div class="owl-carousel" id="carousel-formal"></div>
        </div>
    </section>

    <!-- CASUAL -->
    <section id="casual" class="py-5">
        <div class="container-fluid">
            <h2 class="section-title text-start">Casual Shoes</h2>
            <div class="owl-carousel" id="carousel-casual"></div>
        </div>
    </section>

    <!-- LOAFERS -->
    <section id="loafers" class="py-5">
        <div class="container-fluid">
            <h2 class="section-title text-start">Loafers</h2>
            <div class="owl-carousel" id="carousel-loafers"></div>
        </div>
    </section>

    <!-- SNEAKERS -->
    <section id="sneakers" class="py-5">
        <div class="container-fluid">
            <h2 class="section-title text-start">Sneakers</h2>
            <div class="owl-carousel" id="carousel-sneakers"></div>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="py-5">
        <div class="container-fluid">
            <h2 class="section-title">Contact Us</h2>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <form class="p-4 border rounded shadow-sm">
                        <div class="mb-3"><label class="form-label">Name</label><input type="text" class="form-control"
                                placeholder="Your Name"></div>
                        <div class="mb-3"><label class="form-label">Email</label><input type="email"
                                class="form-control" placeholder="Your Email"></div>
                        <div class="mb-3"><label class="form-label">Message</label><textarea class="form-control"
                                rows="4" placeholder="Your Message"></textarea></div>
                        <button class="btn btn-primary w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- CART MODAL -->
    <div class="modal fade" id="cartModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Your Cart</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="cart-items"></div>
                <div class="modal-footer border-0 justify-content-between">
                    <strong>Total: ₹<span id="cart-total">0</span></strong>
                    <button class="btn btn-primary" id="checkoutBtn">Checkout</button>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <h4 class="fw-bold text-warning">JP Shoes</h4>
        <p>© <span id="year"></span> JP Shoes. All rights reserved.</p>
    </footer>

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script>
        $(window).on('scroll', function () {
            let scrollPos = $(document).scrollTop();
            $('.navbar-nav .nav-link').each(function () {
                let currLink = $(this);
                let refElement = $(currLink.attr("href"));
                if (refElement.position().top <= scrollPos + 100 && refElement.position().top + refElement.height() > scrollPos + 100) {
                    $('.navbar-nav .nav-link').removeClass("active");
                    currLink.addClass("active");
                }
            });
        });

    </script>
    <script>
        document.getElementById("year").textContent = new Date().getFullYear();

        const products = {
            formal: [
                { name: 'Brown Formal', price: 799, img: 'img/formal/01.jpeg' },
                { name: 'Black Formal', price: 899, img: 'img/formal/02.jpeg' },
                { name: 'Dark Brown Formal', price: 950, img: 'img/formal/03.jpeg' },
                { name: 'Tan Formal', price: 990, img: 'img/formal/04.jpeg' },
                { name: 'Dark Brown Formal', price: 950, img: 'img/formal/03.jpeg' }
            ],
            casual: [
                { name: 'White Casual', price: 650, img: 'img/casual/04.jpeg' },
                { name: 'Beige Casual', price: 720, img: 'img/casual/06.jpeg' },
                { name: 'Grey Casual', price: 850, img: 'img/casual/07.jpeg' },
                { name: 'Black Casual', price: 900, img: 'img/casual/09.jpeg' },
                { name: 'Grey Casual', price: 850, img: 'img/casual/07.jpeg' }
            ],
            loafers: [
                { name: 'Black Loafers', price: 680, img: 'img/loafer/01.jpeg' },
                { name: 'Brown Loafers', price: 720, img: 'img/loafer/01.jpeg' },
                { name: 'Tan Loafers', price: 780, img: 'img/loafer/01.jpeg' },
                { name: 'Dark Loafers', price: 800, img: 'img/loafer/01.jpeg' },
                { name: 'Dark Loafers', price: 800, img: 'img/loafer/01.jpeg' }
            ],
            sneakers: [
                { name: 'Trail Sneakers', price: 750, img: 'img/sniker/01.jpeg' },
                { name: 'White Sneakers', price: 800, img: 'img/sniker/02.jpeg' },
                { name: 'Grey Sneakers', price: 850, img: 'img/sniker/03.jpeg' },
                { name: 'Black Sneakers', price: 900, img: 'img/sniker/05.jpeg' },
                { name: 'White Sneakers', price: 800, img: 'img/sniker/02.jpeg' }
            ]
        };

        function renderCategory(category, carouselId) {
            const container = $(`#${carouselId}`);

            products[category].forEach(p => {
                const item = `
                    <div class="item">
                        <div class="product-card">
                            <div class="product-image">
                                <img src="${p.img}">
                            </div>
                            <div class="rating">⭐ 4.7 (120)</div>
                            <div class="variants">
                                <img src="${p.img}">
                                <img src="${p.img}">
                                <img src="${p.img}">
                            </div>
                            <div class="title">${p.name}</div>
                            <div class="price-box">
                                <span class="price">₹${p.price}</span>
                                <span class="old-price">₹${p.price + 400}</span>
                                <span class="discount">40% Off</span>
                            </div>
                            <button class="add-cart-btn">🛒 Add to Cart</button>
                        </div>
                    </div>`;
                container.append(item);
            });

            container.owlCarousel({
                loop: true,
                margin: 20,
                nav: true,
                dots: false,
                responsive: {
                    0: { items: 1 },
                    576: { items: 2 },
                    768: { items: 4 }
                },
                navText: ['<', '>']
            });
        }

        $(document).ready(function () {
            renderCategory("formal", "carousel-formal");
            renderCategory("casual", "carousel-casual");
            renderCategory("loafers", "carousel-loafers");
            renderCategory("sneakers", "carousel-sneakers");

            // Variant click changes main image
            $(document).on('click', '.variants img', function () {
                const newSrc = $(this).attr('src');
                $(this).closest('.product-card').find('.product-image img').attr('src', newSrc);
            });
        });
    </script>

</body>

</html>