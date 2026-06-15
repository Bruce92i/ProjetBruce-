const wrapper = document.querySelector(".sliderWrapper");
const navBottom = document.querySelector(".navBottom");

let products = [];
let choosenProduct;

// DOM Elements
const currentProducImg = document.querySelector(".productImg");
const currentProducTitle = document.querySelector(".productTitle");
const currentProducPrice = document.querySelector(".productPrice");
const colorsContainer = document.querySelector(".colors");
const currentProducSizes = document.querySelector(".sizes");
const productButton = document.querySelector(".productButton");
const payment = document.querySelector(".payment");
const close = document.querySelector(".close");

function updateProductDetails() {
    currentProducTitle.textContent = choosenProduct.title;
    currentProducPrice.textContent = "$" + choosenProduct.price;
    currentProducImg.src = choosenProduct.colors[0].img;
    
    document.querySelector('.productDetails .productDesc').textContent = choosenProduct.description;

    colorsContainer.innerHTML = '';
    choosenProduct.colors.forEach((color, index) => {
        const colorDiv = document.createElement('div');
        colorDiv.className = 'color';
        colorDiv.style.backgroundColor = color.code;
        colorDiv.addEventListener('click', () => {
            currentProducImg.src = choosenProduct.colors[index].img;
        });
        colorsContainer.appendChild(colorDiv);
    });

    currentProducSizes.innerHTML = '';
    choosenProduct.sizes.forEach(sizeValue => {
        const sizeDiv = document.createElement('div');
        sizeDiv.className = 'size';
        sizeDiv.textContent = sizeValue.trim();
        sizeDiv.addEventListener('click', () => {
            currentProducSizes.querySelectorAll('.size').forEach(s => {
                s.style.backgroundColor = 'white';
                s.style.color = 'black';
            });
            sizeDiv.style.backgroundColor = 'orange';
            sizeDiv.style.color = 'white';
        });
        currentProducSizes.appendChild(sizeDiv);
    });
}

function initMenu() {
    const menuItems = document.querySelectorAll(".menuItem");
    menuItems.forEach((item, index) => {
        item.addEventListener("click", () => {
            wrapper.style.transform = `translateX(${-100 * index}vw)`;
            choosenProduct = products[index];
            updateProductDetails();
        });
    });
}

function buildDynamicContent() {
    let navHtml = '';
    let sliderHtml = '';

    products.forEach(product => {
        navHtml += `<h3 class="menuItem">${product.title.toUpperCase()}</h3>`;
        sliderHtml += `
            <div class="sliderItem">
                <img src="${product.colors[0].img}" alt="${product.title}" class="sliderImg">
                <div class="sliderBg"></div>
                <h1 class="sliderTitle">${product.title.toUpperCase()}<br> NOUVELLE<br> SAISON</h1>
                <h2 class="sliderPrice">$${product.price}</h2>
                <a href="#product">
                    <button class="buyButton">ACHETER!</button>
                </a>
            </div>`;
    });

    navBottom.innerHTML = navHtml;
    wrapper.innerHTML = sliderHtml;
}

// Fetch products from the backend
fetch("http://localhost/ProjetBruce/backend/api/get_products.php")
    .then(response => {
        if (!response.ok) {
            throw new Error("Network response was not ok");
        }
        return response.json();
    })
    .then(data => {
        products = data.records.map(p => ({
            id: p.id_march,
            title: p.nom,
            price: p.pu,
            description: p.description,
            sizes: p.pointure.split(','),
            colors: p.images.map(img => ({
                code: img.couleur,
                img: img.url
            }))
        }));

        if (products.length > 0) {
            buildDynamicContent();
            choosenProduct = products[0];
            updateProductDetails();
            initMenu();
        }
    })
    .catch(error => {
        console.error('There has been a problem with your fetch operation:', error);
    });

// Payment modal logic
productButton.addEventListener("click", () => {
    payment.style.display = "flex";
});

close.addEventListener("click", () => {
    payment.style.display = "none";
});
