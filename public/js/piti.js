document.addEventListener("DOMContentLoaded", () => {
    const links = document.querySelectorAll(".nav-links a");
    const pathActual = window.location.pathname; 

    links.forEach(link => {
        if (link.getAttribute("href") === pathActual) {
            link.style.fontWeight = "bold"; /*negritas segun el href en el que estemos*/
        } else {
            link.style.fontWeight = "normal";
        }
    });
});
