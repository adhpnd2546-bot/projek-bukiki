/**
 * faq-accordion.js
 * Handles FAQ accordion open/close behavior on the Tanya Jawab page.
 */

document.addEventListener('DOMContentLoaded', function () {
    const accordionButtons = document.querySelectorAll('.accordion-item button');

    accordionButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const item = this.parentElement;
            item.classList.toggle('active');
        });
    });
});
