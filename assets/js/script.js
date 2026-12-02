'use strict';
/**
 * Navbar toggle in mobile
 */
const/**{NodeElement} */$navbar = document.querySelector('[data-navbar]');
const/**{NodeElement} */$navToggler = document.querySelector('[data-nav-toggler]');
$navToggler.addEventListener("click",() => $navbar.classList.toggle("active"));
/**
 * Header scroll
 */
const/**{NodeElement} */$header = document.querySelector("[data-header]");
window.addEventListener("scroll",e => {
    $header.classList[window.scrollY >50 ? "add" : "remove"]("active");
});


/**
 * ADD to Favorite button toggle
 */

document.addEventListener("DOMContentLoaded", function () {

  document.body.addEventListener("click", function (e) {

    const btn = e.target.closest("[data-toggle-btn]");
    if (!btn) return;

    e.preventDefault(); // ← هادي كتمنع reload

    btn.classList.toggle("active");
  });

});