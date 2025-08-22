// Slide panel for images
// Access the Images
let slideImages = document.querySelectorAll('.slide-container .slides img');
// Access the next and prev buttons
let next = document.querySelector('.next');
let prev = document.querySelector('.prev');
// Access the indicators
let dots = document.querySelectorAll('.dot');

let counter = 0;

// Code for next button
next.addEventListener('click', slideNext);
function slideNext(){
    slideImages[counter].style.animation = 'next1 0.5s ease-in forwards';
    if(counter >= slideImages.length-1){
        counter = 0;
    }
    else{
        counter++;
    }
    slideImages[counter].style.animation = 'next2 0.5s ease-in forwards';
    indicators();
}

// Code for prev button
prev.addEventListener('click', slidePrev);
function slidePrev(){
    slideImages[counter].style.animation = 'prev1 0.5s ease-in forwards';
    if(counter === 0){
        counter = slideImages.length-1;
    }
    else{
        counter--;
    }
    slideImages[counter].style.animation = 'prev2 0.5s ease-in forwards';
    indicators();
}

// Auto slideing
function autoSliding(){
    deletInterval = setInterval(timer, 3000);
    function timer(){
        slideNext();
        indicators();
    }
}
autoSliding();

// Stop auto sliding when mouse is over
const container = document.querySelector('.slide-container');
container.addEventListener('mouseover', function(){
    clearInterval(deletInterval);
});

// Resume sliding when mouse is out
container.addEventListener('mouseout', autoSliding);

// Add and remove active class from the indicators
function indicators(){
    /*console.log('Counter:', counter);
    console.log('Dots:', dots.length);
*/
    if (counter >= dots.length ) {
        /*console.error('Counter is out of bounds.');*/
        counter = 0 ;
    }else if( counter < 0) counter = dots.length-1;

    for(let i = 0; i < dots.length; i++){
        dots[i].className = dots[i].className.replace(' active', '');
    }
    dots[counter].className += ' active';
}


// Add click event to the indicator
function switchImage(currentImage){
    currentImage.classList.add('active');
    let imageId = currentImage.getAttribute('attr');
    if(imageId > counter){
        slideImages[counter].style.animation = 'next1 0.5s ease-in forwards';
        counter = imageId;
        slideImages[counter].style.animation = 'next2 0.5s ease-in forwards';
    }
    else if(imageId === counter){
        return;
    }
    else{
        slideImages[counter].style.animation = 'prev1 0.5s ease-in forwards';
        counter = imageId;
        slideImages[counter].style.animation = 'prev2 0.5s ease-in forwards';
    }
    indicators();
}

document.addEventListener('mousemove', function(e) {
    const cursorCircle = document.querySelector('.cursor-circle');
    cursorCircle.style.left = e.clientX + 'px';
    cursorCircle.style.top = e.clientY + 'px';
});

document.querySelectorAll('a, button').forEach(item => {
    item.addEventListener('mouseover', () => {
        document.querySelector('.cursor-circle').style.width = '40px';
        document.querySelector('.cursor-circle').style.height = '40px';
    });

    item.addEventListener('mouseout', () => {
        document.querySelector('.cursor-circle').style.width = '20px';
        document.querySelector('.cursor-circle').style.height = '20px';
    });
});

//End Slide panel for images

