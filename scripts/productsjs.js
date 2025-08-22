let slideIndex = 0;
let slideInterval;

function showSlides() {
    const slides = document.querySelectorAll('.slide');
    const totalSlides = slides.length;

    slides.forEach((slide, index) => {
        slide.style.display = (index === slideIndex) ? 'block' : 'none';
        // Handle overlay visibility
        if (index === slideIndex) {
            slide.querySelector('.overlay').style.opacity = '1';
        } else {
            slide.querySelector('.overlay').style.opacity = '0';
        }
    });
}

function changeSlide(n) {
    const slides = document.querySelectorAll('.slide');
    slideIndex = (slideIndex + n + slides.length) % slides.length; // Calculate next index
    showSlides();
}

function startSlideShow() {
    slideInterval = setInterval(() => {
        changeSlide(1); // Automatically change slide every 3.5 seconds
    }, 3500);
}

document.addEventListener('DOMContentLoaded', () => {
    showSlides(); // Initialize slides
    startSlideShow(); // Start the automatic slideshow

    // Add event listeners for navigation buttons
    document.querySelector('.prev').addEventListener('click', () => changeSlide(-1));
    document.querySelector('.next').addEventListener('click', () => changeSlide(1));
});
//end of slide the images


//end of products
//showing category
function showall(){
    handleCategorySelection(); // Reset layout
    showAllGrids();
}
//to unload all grids when click products
document.addEventListener('DOMContentLoaded', function() {
    const grids = document.querySelectorAll('.books-grid');
    grids.forEach(grid => {
        grid.style.display = 'none';
    });
});

 function showSelfHelp(){
     handleCategorySelection(); // Reset layout

     showGrid("grid1");

 }

 function showhistory(){
     handleCategorySelection(); // Reset layout

     showGrid("grid4")
 }
// // above is making the grid1 appear when click on self help ,i can change the position of grid1 and the onclick method
function showNovels(){
    handleCategorySelection(); // Reset layout

    showGrid("grid2")
}
function showchild(){
    handleCategorySelection(); // Reset layout

    showGrid("grid3")

}

// function to show one grid at a time of choose one ctegory
function showGrid(gridId) {
    const grids = document.querySelectorAll('.books-grid');

    grids.forEach(grid => {
        if (grid.id === gridId) {
            grid.style.display = 'grid';
        } else {
            grid.style.display = 'none';
        }
    });
}
function showCooking(){
    handleCategorySelection(); // Reset layout

    showGrid("grid5");

}
function showAllGrids() {
    const grids = document.querySelectorAll('.books-grid'); // Select all grids with the class 'books-grid'

    grids.forEach(grid => {
        grid.style.display = 'grid'; // Change the display property to 'grid' or 'block' depending on your layout
    });
}
//////////////////////////////////////

let currentProductId = null; // Initialize the global variable

function openmodal1(productId) {
    // Log the productId to verify the correct ID is passed
    console.log("Product ID:", productId);
    // to go to the info page from more details
    currentProductId = productId;

    // Fetch the product data based on the productId
    fetch(`productsModal.php?productId=${productId}`)
        .then(response => response.json())
        .then(product => {
            // Check if there's an error
            if (product.error) {
                console.error(product.error);
                return;
            }

            // Log the product to verify it's found
            console.log("Product Found:", product);

            // Update the modal content with the product information
            document.getElementById("modelimg").src = product.image_url;
            document.getElementById("infoproductpopup").innerText = product.name;
            document.getElementById("popupunfo").innerHTML = `
                <p>${product.description}</p>
                <p>Price: $${product.price}</p>
            `;


            // Ensure the modal is visible
            document.getElementById("infoModal").style.display = "block";
        })
        .catch(error => console.error('Error fetching product:', error));
}

function closeModal() {
    // Hide the modal
    document.getElementById('infoModal').style.display = 'none';


    // Optionally reset the modal content
    document.getElementById("modelimg").src = '';
    document.getElementById("infoproductpopup").innerText = '';
    document.getElementById("popupunfo").innerHTML = '';
}

// end pop up

// product info

function border(x){
    x.style.border="solid black 3px";
}
function removeAllBorder(){
    document.getElementById("s1").style.border="solid black 0px";
    document.getElementById("s2").style.border="solid black 0px";
    document.getElementById("s3").style.border="solid black 0px";
    document.getElementById("s4").style.border="solid black 0px";
    document.getElementById("s5").style.border="solid black 0px";
}

let counterQty=0;
function changeQty(x){
    if(x=="btn+"){
        counterQty++;
    }
    else if(x=="btn-"){
        counterQty--;
    }
    if(counterQty<0) {counterQty=0;}
    document.getElementById("number").innerHTML=String(counterQty);

}
//click on info go to the productinfo.html
document.addEventListener('DOMContentLoaded', () => {
    // Select all buttons with the class 'todetails'
    document.querySelectorAll('.todetails').forEach(button => {
        button.addEventListener('click', () => {
            // Redirect to ProductInfoPage.php
            window.location.href = 'ProductInfoPage.php';
        });
    });
});
///////////////////////////////////policy in productinfo.html

function shoppingInfo(x){
    if(x=="anchorShop"){
        document.getElementById("shoppingInfo").style.display="block";
        document.getElementById("quantitydetails").style.display="none";
        document.getElementById("anchorShop").classList.add("active-tab");
        document.getElementById("anchorQ").classList.remove("active-tab");
    }
    else if(x=="anchorQ"){
        document.getElementById("quantitydetails").style.display="block";
        document.getElementById("shoppingInfo").style.display="none";
        document.getElementById("anchorQ").classList.add("active-tab");
        document.getElementById("anchorShop").classList.remove("active-tab");
    }
}

// sorting combo box
let originalOrder = [];

document.addEventListener('DOMContentLoaded', () => {
    // Store the original order of the products when the page loads
    originalOrder = Array.from(document.querySelectorAll('.book-item'));
});

function sortProducts() {
    const sortOption = document.getElementById('sortOptions').value;
    let products = Array.from(document.querySelectorAll('.book-item'));

    if (sortOption === 'price low to high') {
        products.sort((a, b) => parseFloat(a.getAttribute('data-price')) - parseFloat(b.getAttribute('data-price')));
        applyHorizontalLayout();
    } else if (sortOption === 'price high to low') {
        products.sort((a, b) => parseFloat(b.getAttribute('data-price')) - parseFloat(a.getAttribute('data-price')));
        applyHorizontalLayout();
    } else if (sortOption === 'recommended') {
        // Restore to the original order
        products = [...originalOrder];
        applyHorizontalLayout();
    }

    const productList = document.querySelector('.all-books-section');
    productList.innerHTML = ''; // Clear current items

    products.forEach(product => {
        productList.appendChild(product);
    });
}

// Apply horizontal layout only for sorting purposes
function applyHorizontalLayout() {
    const productList = document.querySelector('.all-books-section');
    productList.style.display = 'flex';
    productList.style.flexWrap = 'wrap';
    productList.style.justifyContent = 'space-around';

    const products = document.querySelectorAll('.book-item');
    products.forEach(product => {
        product.style.width = '270px'; // Adjust width to fit the layout
        product.style.margin = '10px'; // Add some spacing between products
    });
}

// Remove the horizontal layout effect
function resetLayout() {
    const products = document.querySelectorAll('.book-item');
    products.forEach(product => {
        product.style.width = ''; // Reset to default width
        product.style.margin = ''; // Reset to default margin
    });
}

// Call this when a category is selected
function handleCategorySelection() {
    resetLayout(); // Ensure the layout resets to the original
    // Your existing code for handling category selection goes here
}
