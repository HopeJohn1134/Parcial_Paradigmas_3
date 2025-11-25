document.addEventListener('DOMContentLoaded', () => {

    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('jh-nav');


    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
    }
});


function jh_agregarAlCarrito(id, nombre, precio) {
    console.log(`Agregado: ${nombre} - $${precio}`);
    alert("Producto agregado (Pronto guardaremos esto en la sesión)");
}


document.addEventListener('DOMContentLoaded', () => {
    // Menú Hamburguesa
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('jh-nav');
    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
    }
});


function jh_agregarAlCarrito(id, nombre, precio) {
    
    const producto = {
        id: id,
        nombre: nombre,
        precio: precio
    };

    fetch('index.php?controller=carrito&action=add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(producto)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const badge = document.getElementById('cart-count');// cambia el numerito del carrito
            if (badge) {
                badge.innerText = data.totalItems;

                badge.style.transform = 'scale(1.5)';
                setTimeout(() => badge.style.transform = 'scale(1)', 200); // muy lindo el efecto visual jajaja, se nota cuando haces con tiempo
            }
        }
    })
    .catch(error => console.error('Error:', error));
}