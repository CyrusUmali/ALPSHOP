



let cartDetails; // Define cartDetails globally

// Define totalPrice globally
let realTotalPrice = 0;
var itemDetails = JSON.parse(localStorage.getItem('userInfo'));

var UserInfo = JSON.parse(localStorage.getItem('userInfo'));
var userId = UserInfo;
 
axios.get('./php/cart-userId.php')

  .then(response => {
    if (response.data.success) {
      cartDetails = response.data.userCart; // Set cartDetails here
      localStorage.setItem('userCart', JSON.stringify(cartDetails));


      const userCart = localStorage.getItem('userCart');
      if (userCart === null || JSON.parse(userCart).length === 0) {
        console.log("Wow Such Emptiness");
        // Add .hide class to elements
        document.querySelector('.cart-container form').classList.add('hide');
        document.querySelector('.cart-container .cart-footer').classList.add('hide');
      } else {
        console.log(userCart);
        document.querySelector('.empty-cart-container').classList.add('hide');


      }


      renderCart(); // Call the function to render the cart
    } else {
      console.error("Error retrieving item details:", response.data.error);
      console.log("respones data err",response.data.error);
    }
  })
  .catch(error => {
    console.error("Error:", error);
    console.log(error);
  });

 
 

function renderCart() {
  realTotalPrice = calculateTotalPrice();

  // Get reference to the cart body container
  const cartBody = document.getElementsByClassName('cart-body')[0];
  let subtotal = 0; // Define subtotal locally


  // Function to calculate total price
  function calculateTotalPrice() {
    let totalPrice = 0;
    cartDetails.forEach(item => {
      const itemTotalPrice = item.price * item.quantity;
      totalPrice += itemTotalPrice;
    });
    return totalPrice.toFixed(2);
  }

  // Function to update subtotal price
  function updateSubtotalPrice() {
    const subTotalPriceElement = document.getElementById('subTotal-price');
    subTotalPriceElement.textContent = calculateTotalPrice();
  }

  // Add event listener for button clicks inside the cart body
  cartBody.addEventListener('click', (event) => {
    try {
      if (event.target.tagName === 'BUTTON') {
        event.preventDefault();

        const quantityInput = event.target.parentElement.querySelector('input[type="text"]');
        let currentQuantity = parseInt(quantityInput.value);
        const maxQuantity = parseInt(quantityInput.getAttribute('max'));

        if (event.target.textContent === '+' && currentQuantity < maxQuantity) {
          currentQuantity++;
        } else if (event.target.textContent === '-' && currentQuantity > 1) {
          currentQuantity--;
        }

        quantityInput.value = currentQuantity;

        const itemIndex = event.target.closest('.item').getAttribute('data-index');
        const item = cartDetails[itemIndex];
        const itemPriceElement = event.target.closest('.item').querySelector('.product-cost span');
        itemPriceElement.textContent = (item.price * currentQuantity).toFixed(2);

        cartDetails[itemIndex].quantity = currentQuantity;
        updateSubtotalPrice();
        localStorage.setItem('userCart', JSON.stringify(cartDetails));

        realTotalPrice = calculateTotalPrice();
      }
    } catch (error) {
      console.error('Error handling button click:', error);
    }
  });

  // Map through cart items and create HTML structure
  const cartItemsHTML = cartDetails.map((item, index) => `
    <div class="item" data-index="${index}">
      <div class="product-img">
        <img src="${item.img}" alt="${item.name}">
      </div>
      <div class="product-name">
        <div class="wrapper">
          <span>${item.name}</span>
          <span>${item.color} / ${item.size}</span>
          <div class="removeCartItem" onclick='RemoveClick(${item.cart_id}, ${index})'> 
            <i class="fas fa-x"></i>
            <span >Remove</span>
          </div>
        </div>
      </div>
      <div class="product-quantity">
        <div>
          <button>-</button>
          <input type="text" value="${item.quantity}" min="1" max="${item.stock}" readonly>
          <button>+</button>
        </div>
      </div>
      <div class="product-cost">
        <div>
          <i class="fas fa-peseta-sign"></i>
          <span>${(item.price * item.quantity).toFixed(2)}</span>
        </div>
      </div>
    </div>
  `).join('');

  // Set the generated HTML to the cart body container
  cartBody.innerHTML = cartItemsHTML;



  // Update subtotal price
  updateSubtotalPrice();
}

// Event handler for remove click
function RemoveClick(cartId, itemIndex) {


  axios.delete(`./php/cart-item-remove.php?cart_id=${cartId}`)
    .then(response => {
      console.log(response.data); // Success message or any other response from the server
      cartDetails.splice(itemIndex, 1);
      renderCart(); // Render the cart again after item removal
    })
    .catch(error => {
      console.error('There was a problem with the Axios request:', error);
    });
}

function goToCheckOut(event) {
  window.location.href = 'shipping-details.php';

  // Assuming userId, realTotalPrice, and cartDetails are already defined
  const combinedCartData = {
    userId: userId,
    realTotalPrice: realTotalPrice,
    cartDetails: cartDetails
  };

  // Convert the combined data object to a JSON string
  const combinedCartDataString = JSON.stringify(combinedCartData);

  // Store the combined data string in sessionStorage
  sessionStorage.setItem('combinedCartData', combinedCartDataString);



}


function checkOutClick(shipmentId) {
  
  // Retrieve the combined data string from sessionStorage
  const combinedCartDataString = sessionStorage.getItem('combinedCartData');

  // Parse the combined data string back into an object
  const combinedCartData = JSON.parse(combinedCartDataString);

  // Now you can access the individual properties as needed
  const storedUserId = combinedCartData.userId;
  const storedRealTotalPrice = combinedCartData.realTotalPrice;
  const storedCartDetails = combinedCartData.cartDetails;



  axios.post('./php/checkout.php', {  // Adjust the URL to point to the PHP script
    customer_id: storedUserId,
    totalPrice: storedRealTotalPrice,
    items: storedCartDetails,
    shipment_id_fk: shipmentId,
  })
    .then(response => {
      console.log(response.data);
      // If checkout is successful, clear the cart
      if (response.data.success) {
        clearCart();
      }
    })
    .catch(error => {
      console.error('There was a problem with the Axios request:', error);
    });

  console.log(storedCartDetails);
  console.log("PRICE: ", storedRealTotalPrice);
}



// Function to clear the cart
function clearCart() {
  axios.delete('./php/clear-cart.php')
    .then(response => {
      console.log(response.data); // Success message or any other response from the server
      cartDetails = []; // Empty the cart details array
      // renderCart(); // Render the cart again after clearing
    })
    .catch(error => {
      console.error('There was a problem with the Axios request:', error);
    });
}
