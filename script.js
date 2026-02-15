let cart = [];
let totalPrice = 0;

function addToCart(productName, productPrice, quantity, size) {
    const item = {
        name: productName,
        price: parseFloat(productPrice), // Asegúrate de convertir el precio a número
        quantity: parseInt(quantity), // Asegúrate de convertir la cantidad a entero
        size: size
    };
    cart.push(item);
    updateCart();
}

function updateCart() {
    const cartItems = document.getElementById('cart-items');
    cartItems.innerHTML = '';
    totalPrice = 0; // Reinicia el total

    cart.forEach((item, index) => {
        const li = document.createElement('li');
        li.innerHTML = `${item.name} - $${item.price.toFixed(2)} x ${item.quantity} <button onclick="removeFromCart(${index})">Eliminar</button>`;
        cartItems.appendChild(li);
        totalPrice += item.price * item.quantity; // Sumar correctamente el precio total
    });

    document.getElementById('total-price').innerText = `Total: $${totalPrice.toFixed(2)}`;
}

function removeFromCart(index) {
    cart.splice(index, 1); // Elimina el elemento en el índice especificado
    updateCart(); // Actualiza el carrito
}



function showCarousel(carouselId) {
    var carousel = document.getElementById(carouselId);
    if (carousel.style.display === 'none' || carousel.style.display === '') {
        carousel.style.display = 'block';
    } else {
        carousel.style.display = 'none';
    }
}
function toggleCart() {
    const cartElement = document.getElementById('cart');
    cartElement.style.display = (cartElement.style.display === 'none' || cartElement.style.display === '') ? 'block' : 'none';
}

// Example starter JavaScript for disabling form submissions if there are invalid fields
(function () {
    'use strict'
  
    window.addEventListener('load', function () {
      // Fetch all the forms we want to apply custom Bootstrap validation styles to
      var forms = document.getElementsByClassName('needs-validation')
  
      // Loop over them and prevent submission
      Array.prototype.filter.call(forms, function (form) {
        form.addEventListener('submit', function (event) {
          if (form.checkValidity() === false) {
            event.preventDefault()
            event.stopPropagation()
          }
          form.classList.add('was-validated')
        }, false)
      })
    }, false)
  }())