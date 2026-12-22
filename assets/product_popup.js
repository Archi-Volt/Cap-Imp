// SPDX-License-Identifier: AGPL-3.0-or-later
document.addEventListener('DOMContentLoaded', function() {
    
    const popup = document.getElementById('productPopup');

    // Get ALL buttons with the class .tracker_open_class
    const productButtons = document.querySelectorAll('.tracker_open_class');

    // Add an event listener to each button
    productButtons.forEach(button => {
        button.addEventListener('click', function() {
            //console.log(new Date().toLocaleString()," product_popup.js - bouton clique : "+this); // "this" fait référence au bouton cliqué
            const productUrl = this.getAttribute('data-url') || this.getAttribute('href');
            confirmPopup.dataset.url = productUrl;
            //console.log(new Date().toLocaleString()," product_popup.js - URL cible : "+productUrl);
            // Display the popup
            popup.style.display = 'flex';        
        });
    });

    
    const closePopup = document.querySelector('.popup-modal-close');
    const cancelPopup = document.getElementById('cancelPopup');
    const confirmPopup = document.getElementById('confirmPopup');

    console.log(new Date().toLocaleString()," product_popup.js : ");
    // Select popup elements
    
    // Close the popup if the cross or "Cancel" is clicked
    closePopup.addEventListener('click', function() {
        popup.style.display = 'none';
    });

    cancelPopup.addEventListener('click', function() {
        popup.style.display = 'none';
    });

    // Redirect to the URL if "Yes, continue" is clicked
    confirmPopup.addEventListener('click', function() {
        const url = this.dataset.url;
        if (url) {
            window.open(url, '_blank');
        }
        popup.style.display = 'none';
    });
});

export {};






