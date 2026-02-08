<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

    <link rel="icon" href="img/hotel/favicon.ico" type="image/x-icon">


   <?php require('inc/links.php'); ?>
    <title>Vinas Deluxe</title>
    <style>

.btn {
    background-color: #8B5E3C !important; /* Brown color */
    color: white !important; /* Ensure text is readable */
    border-color: #8B5E3C !important; /* Match border with background */
}

.btn:hover {
    background-color: #754C29 !important; /* Darker brown for hover effect */
    border-color: #754C29 !important;
}
    </style>
</head>

<body class="bg-light">

    <?php require('inc/header.php');?>
       
     <!-- Carousel -->
    <div class="container-fluid px-lg-4 mt-4">
    <div class="swiper swiper-container">
    <div class="swiper-wrapper">

      <div class="swiper-slide">
        <img src="img/carousel/home.jpg" class="w-100 d-block" style="height:550px; object-fit:cover;" />
      </div>
      <div class="swiper-slide">
        <img src="img/carousel/lobby.jpg" class="w-100 d-block"  style="height:550px; object-fit:cover;" />
      </div>
      <div class="swiper-slide">
        <img src="img/carousel/spa.jpg" class="w-100 d-block"  style="height:550px; object-fit:cover;" />
      </div>
      <div class="swiper-slide">
        <img src="img/carousel/gym.jpg" class="w-100 d-block"  style="height:550px; object-fit:cover;" />
      </div>
      <div class="swiper-slide">
        <img src="img/carousel/pool.jpg" class="w-100 d-block"  style="height:550px; object-fit:cover;" />
      </div>
      <div class="swiper-slide">
        <img src="img/carousel/kitchen.jpg" class = "w-100 d-block" style="height:550px; object-fit:cover;" />
     
    </div>
    
    <div class="swiper-pagination"></div>
  </div>
    </div>

 

      <!-- Our Rooms -->
       <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">OUR ROOMS</h2>
       <div class="container">
        <div class="row">

        <!-- ROOM 1 (COUPLE)-->
        <div class="col-lg-4 col-md-6 my-3">
          <div class="card border-0 shadow" style="max-width: 350px; margin: auto;">
            <img src="img/rooms/room 1.jpg" class="card-img-top">
            <div class="card-body">
              <h5>Vanilla Cove</h5>
              
              <div class="features mb-4">
                <h6 class="mb-1">Amenities</h6>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  1 Double-size Bed
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Bathroom
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Air Condition (Hot & Cold)
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Room Safety
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Wi-Fi
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Dining
                </span>
              </div>

              <div class="facilities mb-4">
                <h6 class="mb-1">Facilities</h6>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Pool
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Elevator
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Parking
                </span>
              </div>

              <div class="guests mb-4">
                <h6 class="mb-1">Guests</h6>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  2 Adults
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  
                </span>
               
              </div>

              <div class="rating mb-4">
                <h6 class="mb-1">Rating</h6>
                <span>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-half text-warning"></i>
                </span>
              </div>

            
            </div>
          </div>
        </div>

        <!-- ROOM 2 (Single)-->
        <div class="col-lg-4 col-md-6 my-3">
          <div class="card border-0 shadow" style="max-width: 350px; margin: auto;">
            <img src="img/rooms/room 2.jpg" class="card-img-top">
            <div class="card-body">
              <h5>Family Haven</h5>
              
              <div class="features mb-4">
                <h6 class="mb-1">Amenities</h6>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  2 Double-size Bed
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Bathroom
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Air Condition (Hot & Cold)
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Room Safety
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Wi-Fi
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Dining
                </span>
              </div>

              <div class="facilities mb-4">
                <h6 class="mb-1">Facilities</h6>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Pool
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Elevator
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Parking
                </span>
              </div>

              <div class="guests mb-4">
                <h6 class="mb-1">Guests</h6>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  2 Adults
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  4 Children
                </span>
               
              </div>

              <div class="rating mb-4">
                <h6 class="mb-1">Rating</h6>
                <span>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                </span>
              </div>

             
            </div>
          </div>
        </div>

        <!-- ROOM 3 (FRIENDS)-->
        <div class="col-lg-4 col-md-6 my-3">
          <div class="card border-0 shadow" style="max-width: 350px; margin: auto;">
            <img src="img/rooms/room 4.jpg" class="card-img-top">
            <div class="card-body">
              <h5>Midnight Haven</h5>
            
              <div class="features mb-4">
                <h6 class="mb-1">Amenities</h6>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                 2 Bunk-Bed
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Bathroom
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Air Condition (Hot & Cold)
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Room Safety
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Wi-Fi
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Dining
                </span>
              </div>

              <div class="facilities mb-4">
                <h6 class="mb-1">Facilities</h6>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Pool
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Elevator
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  Parking
                </span>
              </div>

              <div class="guests mb-4">
                <h6 class="mb-1">Guests</h6>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  6 Adults
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  4 Children
                </span>
               
              </div>

              <div class="rating mb-4">
                <h6 class="mb-1">Rating</h6>
                <span>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-half text-warning"></i>
                </span>
              </div>

            
            </div>
          </div>
        </div>

        

        <div class="col-lg-12 text-center mt-5">
        <?php if (isset($_SESSION['user_email'])): ?>
            <!-- If the user is logged in, direct to rooms.php -->
            <a href="rooms.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More Rooms >>></a>
        <?php else: ?>
            <!-- If the user is not logged in, trigger the login modal -->
            <a href="#" onclick="showLoginModal()" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More Rooms >>></a>
        <?php endif; ?>
    </div>

        </div>
       </div>

       <!-- Our FAcilities -->
       <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">OUR FACILITIES</h2>

       <div class="container">
        <div class="row justify-content-evenly px-lg-0 px-md-0 px-5">
          <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
            <img src="img/features/pool.svg" width="80px">
            <h5 class="mt-3">Outdoor Pool</h5>
          </div>
          <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
            <img src="img/features/spa.svg" width="80px">
            <h5 class="mt-3">Wellness Spa</h5>
          </div>
          <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
            <img src="img/features/gym.svg" width="80px">
            <h5 class="mt-3">Gym</h5>
          </div>
          <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
            <img src="img/features/restaurant.svg" width="80px">
            <h5 class="mt-3">Bar & Restaurant</h5>
          </div>
          <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
            <img src="img/features/parking.svg" width="80px">
            <h5 class="mt-3">Parking</h5>
          </div>
          <div class="col-lg-12 text-center mt-5">
             <a href="facilities.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More Facilities >>></a>
          </div>
        </div>
       </div>

       <!-- Testimonials -->
       <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">Ratings</h2>

       <!-- Swiper Slider -->
    <div class="container mt-5">
        <div class="swiper swiper-testimonials">
            <div class="swiper-wrapper mb-5">
              <!--rate 1-->
                <div class="swiper-slide bg-white p-4">
                    <div class="profile d-flex align-items-center mb-3">
                      <img src="img/ratings/user1.svg" width="30px">
                      <h6 class="m-0 ms-2">Sophia R.</h6>
                    </div>
                    <p>
                    Vinas Royale Hotel exceeded all my expectations! The staff was incredibly welcoming, the rooms were spotless, and the amenities were top-notch. I especially loved the spa and rooftop dining experience. I can’t wait to come back!
                    </p>
                    <div class="rating">
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                    </div>
                </div>
                <!--rate 2-->
                <div class="swiper-slide bg-white p-4">
                    <div class="profile d-flex align-items-center mb-3">
                      <img src="img/ratings/user1.svg" width="30px">
                      <h6 class="m-0 ms-2">James D</h6>
                    </div>
                    <p>
                    As a frequent traveler, I appreciate comfort and convenience. Vinas Royale Hotel offers both! The Wi-Fi was super fast, the conference rooms were well-equipped, and after work, I enjoyed the relaxing poolside ambiance. Highly recommended!
                    </p>
                    <div class="rating">
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-half text-warning"></i>
                    </div>
                </div>
                <!--rate 3-->
                <div class="swiper-slide bg-white p-4">
                    <div class="profile d-flex align-items-center mb-3">
                      <img src="img/ratings/user1.svg" width="30px">
                      <h6 class="m-0 ms-2">Maria G</h6>
                    </div>
                    <p>
                    From the moment we arrived, we felt like royalty! The staff anticipated our every need, the food was delicious, and the rooms had a breathtaking view. Definitely one of the best hotels I’ve stayed in!
                    </p>
                    <div class="rating">
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-fill text-warning"></i>
                      <i class="bi bi-star-half text-warning"></i>
                    </div>
                </div>

            </div>
            <div class="swiper-pagination"></div>
        </div>
        <div class="col-lg-12 text-center mt-5">
             <a href="contact.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">Know More >>></a>
          </div>
    </div>

    <!-- Reach Us-->
    <h2 class="mt-5 pt-4 mb-4 text center fw-bold h-font">REACH US</h2>

    <div class="container">
      <div class="row">
        <div class="col-lg-8 col-md-8 p-4 mb-lg-0 mb-3 bg-white rounded">
          <iframe class="w-100 rounded" height="320px" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3851.459702233642!2d120.58743607488377!3d15.133077985418813!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3396f24ec2f5a1f9%3A0x5e0af8a6aaab2282!2sHoly%20Angel%20University!5e0!3m2!1sen!2sph!4v1740897226811!5m2!1sen!2sph"></iframe>
        </div>
       

        

        

      </div>
    </div>

    <?php require('inc/footer.php');?>

<br><br><br>
<br><br><br>
    <!-- Bootstrap Scripts -->
    
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>

function showLoginModal() {
    var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
    loginModal.show();
  }
  
    var swiper = new Swiper(".swiper-container", {
      spaceBetween: 30,
      effect: "fade",
      loop: true,
      autoplay:{
        delay: 2500,
        disabledOnInteraction: false,

      }
    });

    var swiper = new Swiper(".swiper-testimonials", {
      effect: "coverflow",
      grabCursor: true,
      centeredSlides: true,
      slidesPerView: "auto",
      loop: true,
      coverflowEffect: {
        rotate: 50,
        stretch: 0,
        depth: 100,
        modifier: 1,
        slideShadows: false,
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      breakpoints: {
        320: {
            slidesPerView: 1,
        },
        640: {
            slidesPerView: 1,
        },
        768: {
            slidesPerView: 2,
        },
        1024: {
            slidesPerView: 3,
        }
      }
    });
  </script>

</body>
</html>