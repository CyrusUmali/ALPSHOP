<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./alp.css">
    <link rel="stylesheet" href="./resources/css/cart.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        integrity="..." crossorigin="anonymous">
    <script src="./js/category.js"></script>

    <script src="./node_modules/axios/dist/axios.min.js"></script> 
     <script src="./js/prod-search.js"></script>
 <script src="./js/user-chat.js"></script>


</head>

<body class="main-container">

    <nav id="nav"> </nav>

    <div id="menu"></div>



    <div class="content-container">


        <div class="empty-cart-container">


            <div class="section-1">
                <img src="./resources/empty-cart.webp" alt="">
                <h3>YOUR CART IS EMPTY</h3>
                <span>sign in to view your cart and start shopping</span>


            </div>

            <div class="section-2">
                <button class="btn-1" onclick="signInClick(event)">SIGN IN / REGISTER</button>
                <button class="btn-2" onclick="shopNowClick(event)" >SHOP NOW</button>
            </div>

        </div>


        <div class="product-recommendations">

            <header>
                <h1>You may also Like</h1>
                <!-- <span ></span> -->
                <a href="./all-products.php">View All</a>
            </header>

            <div class="product-wrapper">
                <div class="product">
                    <img src="https://res.cloudinary.com/dk41ykxsq/image/upload/v1712059575/1711148884022_urs25r.jpg"
                        alt="">
                    <label>Also available in super XL</label>
                    <div>
                        <p>Peachy Graphic Look at the What</p>
                        <span>P800.00</span>
                    </div>
                </div>

                <div class="product">
                    <img src='https://res.cloudinary.com/dk41ykxsq/image/upload/v1712059575/1711148883953_dvdxrq.jpg'
                        alt="">
                    <label>Also available in super XL</label>
                    <div>
                        <p>Peachy Graphic Look at the What</p>
                        <span>P800.00</span>
                    </div>
                </div>

                <div class="product">
                    <img alt=""
                        src='https://res.cloudinary.com/dk41ykxsq/image/upload/v1712059566/1711148883985_tiuobr.jpg'>
                    <label>Also available in super XL</label>
                    <div>
                        <p>Peachy Graphic Look at the What</p>
                        <span>P800.00</span>
                    </div>
                </div>

                <div class="product">
                    <img src="https://res.cloudinary.com/dk41ykxsq/image/upload/v1712059581/1711148884031_slen2r.jpg"
                        alt="">
                    <label>Also available in super XL</label>
                    <div>
                        <p>Peachy Graphic Look at the What</p>
                        <span>P800.00</span>
                    </div>
                </div>






            </div>



        </div>



    </div>

    <div id="user-chat"> </div>
    <div id="services"></div>
    <div id="site-footer"></div>







    <script>

fetch('./user-chat.php')
            .then(response => {
                return response.text(); // Extract the HTML content as text
            })
            .then(data => {
                // Insert the HTML content into the target element
                document.getElementById('user-chat').innerHTML = data;
            })
            .catch(error => {
                console.error('Error:', error);
            });


        fetch('./site-footer.php')
            .then(response => {
                return response.text(); // Extract the HTML content as text
            })
            .then(data => {
                // Insert the HTML content into the target element
                document.getElementById('site-footer').innerHTML = data;
            })
            .catch(error => {
                console.error('Error:', error);
            });



        fetch('./nav.php')
            .then(response => {
                return response.text(); // Extract the HTML content as text
            })
            .then(data => {
                // Insert the HTML content into the target element
                document.getElementById('nav').innerHTML = data;

                if (localStorage.getItem('userInfo') !== null && localStorage.getItem('authToken') !== null) {


retrievmessageNotif();

} else {

console.log('Keys do not exist in session storage.');


}
            })
            .catch(error => {
                console.error('Error:', error);
            });

            fetch('./service.php')
            .then(response => {
                return response.text(); // Extract the HTML content as text
            })
            .then(data => {
                // Insert the HTML content into the target element
                document.getElementById('services').innerHTML = data;
            })
            .catch(error => {
                console.error('Error:', error);
            });



        fetch('./menu.php')
            .then(response => {
                return response.text(); // Extract the HTML content as text
            })
            .then(data => {
                // Insert the HTML content into the target element
                document.getElementById('menu').innerHTML = data;
            })
            .catch(error => {
                console.error('Error:', error);
            });

    </script>

    <script>

function toggleSubNav(element) {
            var subNav = element.nextElementSibling;
            var angleIcon = element.querySelector('.fas');

            subNav.classList.toggle('show');
            angleIcon.classList.toggle('fa-angle-up');
            angleIcon.classList.toggle('fa-angle-down');
        }



function shopNowClick(event){
    window.location.href='all-products.php ';
}

function signInClick(event){
    window.location.href='login.php';
}

    </script>

    <!-- <script src="./js/cart.js"></script> -->
</body>

</html>