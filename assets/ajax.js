// SPDX-License-Identifier: AGPL-3.0-or-later
var hasOpenModalProduct = false;
var timestamp = 0;

document.addEventListener('DOMContentLoaded', function () {
  const modals = document.querySelectorAll('.modal');

  modals.forEach(modal => {
    modal.addEventListener('show.bs.modal', event => {
      const triggerButton = document.querySelector(`button[data-bs-target="#${modal.id}"]`);
      
      if (triggerButton) {
        const productId = triggerButton.dataset.id;
        const productName = triggerButton.dataset.productName;
        const productType = "click";
        const buttonName = triggerButton.dataset.button;
        modal.dataset.productId = productId;
        modal.dataset.productName = productName;
        modal.dataset.productType = productType;
        modal.dataset.buttonName = buttonName;
        hasOpenModalProduct = true;
        timestamp = Math.floor(Date.now() / 1000);
        
        fetch(window.trackProductUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: new URLSearchParams({ productId: productId, productName: productName, type: productType, buttonName: buttonName})
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur réseau : ' + response.status);
            }
            return response.json();
        })
        .catch(error => {
            console.error('Erreur lors de l’incrémentation :', error);
        });
      }
    });

    modal.addEventListener('hidden.bs.modal', event => {
        const productId = modal.dataset.productId;
        const productName = modal.dataset.productName;
        const productType = "time";
        const buttonName = "";
        hasOpenModalProduct = false;
        
        fetch(window.trackProductUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: new URLSearchParams({ productId: productId, productName: productName, type: productType, buttonName: buttonName, value: Math.floor(Date.now() / 1000) - timestamp})
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur réseau : ' + response.status);
            }
            return response.json();
        })
        .catch(error => {
            console.error('Erreur lors de l’incrémentation :', error);
        });
    });
  });
});

document.querySelectorAll('.tracker_open_class').forEach(button => {
    button.addEventListener('click', function () {
        const productId = this.dataset.id;
        const productName = this.dataset.productName;
        const productType = "open";
        const buttonName = this.dataset.button;
        
        fetch(window.trackProductUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: new URLSearchParams({ productId: productId, productName: productName, type: productType, buttonName: buttonName})
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur réseau : ' + response.status);
            }
            return response.json();
        })
        .catch(error => {
            console.error('Erreur lors de l’incrémentation :', error);
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
  const productCards = document.querySelectorAll('.productCard');

  productCards.forEach(function (card) {
    const productId = card.dataset.id;
    const productName = card.dataset.productName;
    const productType = "seek";
    const buttonName = card.dataset.button;

    fetch(window.trackProductUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: new URLSearchParams({ productId: productId, productName: productName, type: productType, buttonName: buttonName})
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Erreur réseau : ' + response.status);
        }
        return response.json();
    })
    .catch(error => {
        console.error('Erreur lors de l’incrémentation :', error);
    });
  });
});