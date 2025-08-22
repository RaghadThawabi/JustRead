

const Products2 = [];
let iddd=null;
document.addEventListener('DOMContentLoaded', () => {
    // Assuming you have an array of products
    fetch('products.php')
        .then(response => response.json())
        .then(data => {
            window.Products2 = data;

            // Get product information from query parameter
            const urlParams = new URLSearchParams(window.location.search);
            const productId = urlParams.get('productId');

            // Check if the productId is valid
            if (productId > 0) {
                const product = window.Products2[productId - 1];

                // Update page content with product information
                document.getElementById('proid').innerText = product.product_id;
                document.getElementById('productName').innerText = product.name;
                document.getElementById('productPrice').innerText = product.price;
                document.getElementById('productDescription').innerText = product.description;
                document.getElementById('img11').src = product.image_url;
                document.getElementById('img22').src = product['img-2']; // Access with bracket notation
                document.getElementById('img33').src = product['img-3']; // Access with bracket notation
                document.getElementById('quantity').innerText = product.stock_quantity;
                document.getElementById('des').innerText = product.description;
iddd=product.product_id;
            } else {
                console.error("Invalid productId");
            }
        });

});



////////////////////////////////
    function addfrominfopage() {
    // const productId = document.getElementById('btn1').getAttribute('data-product-id');
const id=iddd;
const q= document.getElementById("number").innerText;    // You can now use `productId` for adding to cart or other operations
    console.log('Product ID:', id);
        console.log('quantity:', q);


        // Example: Add to cart using fetch
    fetch('add_to_cart.php', {
    method: 'POST',
    headers: {
    'Content-Type': 'application/json',
},
    body: JSON.stringify({productId: id ,quantity:q

    })
})
    .then(response => response.json())
    .then(data => {
    if (data.success) {
    alert('Product added to cart!');
    // Optionally, redirect or update UI
} else {
    alert('Failed to add product to cart.');
}
})
    .catch(error => console.error('Error adding product to cart:', error));
}
