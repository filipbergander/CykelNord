"use strict";

// Variabler
const main = document.querySelector("main");
const footer = document.querySelector("footer");
const openBtn = document.getElementById("open-sidebarbutton");
const closeBtn = document.getElementById("close-sidebarbutton");
const navbar = document.getElementById("navbar");
const overlay = document.getElementById("overlay");
const navLinks = document.querySelectorAll("#navbar a");
let closeTimer = null;

// Känner av om skärmstorleken på användarens enhet
const mobileQuery = window.matchMedia("(max-width: 1200px)");

// Gör huvudinnehållet och sidfoten ej tillgängliga när sidomenyn är öppen -> i mobilläge
function setBackgroundInert(isInert) {
    if (main) main.toggleAttribute("inert", isInert);
    if (footer) footer.toggleAttribute("inert", isInert);
}

// Öppnar sidomenyn och visar overlay över huvudinnehållet för skärmstorlekar upp till 1200px
function openSidebar() {
    if (!navbar || !overlay || !openBtn) return;

    clearTimeout(closeTimer); // Hindrar en gammal timer från att visa knappen när menyn just öppnats
    navbar.classList.add("show"); // Visar navbaren
    overlay.classList.add("show"); // Visar overlay
    overlay.style.display = "block";
    openBtn.setAttribute("aria-expanded", "true"); // True när sidomenyn är öppen
    openBtn.classList.add("hidden"); // Döljer knappen

    // Gör main och footer ej klickbara
    if (mobileQuery.matches) {
        setBackgroundInert(true);
        navbar.removeAttribute("inert"); // Gör nav-länkarna klickbara
    }

    closeBtn.focus();
}

// Stänger sidomenyn och döljer overlay, samt gör innehållet klickbart igen
function closeSidebar(returnFocus = true) {
    clearTimeout(closeTimer);
    navbar.classList.remove("show"); // Döljer sidomenyn
    overlay.classList.remove("show"); // Döljer overlay
    overlay.style.display = "none"; // Dölj overlay när sidomenyn är stängd
    openBtn.setAttribute("aria-expanded", "false"); // Ändrar aria-expanded till false när sidomenyn är stängd

    // Gör main och footer klickbara igen
    setBackgroundInert(false);

    // Visar knappen och flyttar tillbaka fokus innan navbar blir inert, så fokus inte tappas till body
    if (returnFocus && mobileQuery.matches) {
        openBtn.classList.remove("hidden");
        openBtn.focus();
        navbar.setAttribute("inert", "");
    } else {
        navbar.toggleAttribute("inert", mobileQuery.matches);
        // Liten delay när knappen ska visas igen utan fokusflytt
        closeTimer = setTimeout(() => {
            openBtn.classList.remove("hidden");
        }, 200);
    }
}

// Eventlyssnare för att öppna/stänga sidomenyn
if (navbar && overlay && openBtn && closeBtn) {

    navbar.toggleAttribute("inert", mobileQuery.matches); // Nav-länkarna ej klickbara till en början när man är i mobilläge
    // Lyssnar på klick
    openBtn.addEventListener("click", openSidebar);
    closeBtn.addEventListener("click", () => closeSidebar(true));
    overlay.addEventListener("click", () => closeSidebar(true));

    // Stänger menyn direkt vid klick av menylänk i mobilläge (så ev. ankarlänkar inte träffar en inert main)
    navLinks.forEach((link) => {
        link.addEventListener("click", () => {
            if (mobileQuery.matches) {
                closeSidebar(false);
            }
        });
    });

    // Stänger menyn om man klickar på escape, när menyn är öppen
    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && navbar.classList.contains("show")) {
            closeSidebar(true);
        }
    });

    // Återställer inert om skärmen dras ut till desktop medan menyn är öppen, bara för säkerhets skull
    mobileQuery.addEventListener("change", (event) => {
        if (!event.matches) {
            closeSidebar(false);
        } else if (!navbar.classList.contains("show")) {
            navbar.setAttribute("inert", "");
        }
    });
}