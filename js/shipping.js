
function placeOrderClick(event) {
    event.preventDefault();

    const contactElem = document.getElementById('contactInput');
    const FnameInput = document.getElementById('FnameInput');
    const LnameInput = document.getElementById('LnameInput');
    const addressInp = document.getElementById('addressInp');
    const cityInput = document.getElementById('cityInput');
    const postalCodeInp = document.getElementById('postalCodeInp');
    const province = document.getElementById('province');
    const shippingNoteInp = document.getElementById('shippingNoteInp');

    const inputs = [contactElem, FnameInput, LnameInput, addressInp, cityInput, postalCodeInp, province];
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            isValid = false;
            input.style.backgroundColor = 'peachpuff';
        } else {
            input.style.backgroundColor = 'whitesmoke';
        }
    });

    if (isValid) {
        console.log("All variables have values");

        axios.post('./php/shipment.php', {
            first_name: FnameInput.value,
            last_name: LnameInput.value,
            address: addressInp.value,
            city: cityInput.value,
            province: province.value,
            zip_code: postalCodeInp.value,
            contact: contactElem.value,
            shipping_note: shippingNoteInp.value,
        })
            .then(response => {
                if (response.data.success) {
                    const shipmentId = response.data.shipment_id;
                    console.log("Shipment data added successfully. Shipment ID:", shipmentId);
                    checkOutClick(shipmentId);

                    const popUpCont = document.querySelector('.pop-up-overlay');
                    popUpCont.classList.remove('hide');
                    const popUpElem = document.querySelector('.pop-up-sucess');
                    popUpElem.classList.remove('hide');
                } else {
                    // Display error message
                    console.error("Error adding shipment data:", response.data.error);
                }
            })
            .catch(error => {
                // Display error message
                console.error("Error:", error);
            });
    } else {
        console.log('All fields required');
    }
}





// Retrieve the combined data string from sessionStorage
const combinedCartDataString = sessionStorage.getItem('combinedCartData');

// Parse the combined data string back into an object
const combinedCartData = JSON.parse(combinedCartDataString);

// Now you can access the individual properties as needed
const storedUserId = combinedCartData.userId;
const storedRealTotalPrice = combinedCartData.realTotalPrice;
const storedCartDetails = combinedCartData.cartDetails;


const shippingSubtotal = document.getElementById('shipping-subtotal');
const shippingTotal = document.getElementById('shipping-total');
const shippingFee = 50.00;

// shippingSubtotal.textContent = '<i class="fas fa-peseta-sign"></i>' + storedRealTotalPrice;
document.getElementById("shipping-subtotal").innerHTML
    = '<i class="fas fa-peseta-sign"></i>' + storedRealTotalPrice;



document.getElementById("shipping-fee").innerHTML
    = '<i class="fas fa-peseta-sign"></i>' + shippingFee.toFixed(2);



// Convert storedRealTotalPrice and shippingFee to numbers using parseFloat
const totalPrice = parseFloat(storedRealTotalPrice) + parseFloat(shippingFee);

// Set the innerHTML of the element with id "shipping-total"
document.getElementById("shipping-total").innerHTML
    = '<i class="fas fa-peseta-sign"></i>' + totalPrice.toFixed(2);


function testClick(event) {


    window.location.href = 'cart.php';

}






// Get reference to the cart body container
const cartBody = document.querySelector('.cart-content-container .items-container');






// Map through cart items and create HTML structure
const cartItemsHTML = storedCartDetails.map((item, index) => `
   
<div class="item">


<div class="portion-1">



    <img src="${item.img}" alt="${item.name}">



    <div class="product-details">

        <span class="name">${item.name} </span>
        <div class="wrapper">


            <span>${item.color} / ${item.size}</span>

        </div>
    </div>

</div>

<div class="portion-2">


    <div>
        <i class="fas fa-peseta-sign"></i>
        <span>${(item.price * item.quantity).toFixed(2)}</span>
    </div>

</div>

</div>
    `






).join('');

// Set the generated HTML to the cart body container
cartBody.innerHTML = cartItemsHTML;


console.log('wawawawiwi');