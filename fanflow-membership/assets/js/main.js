/**
 * FanFlow Membership Plugin JavaScript
 */

(function() {
    'use strict';

    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        initSubscribeButtons();
        initCancelButton();
        initReactivateButton();
        initPaymentForm();
    });

    /**
     * Initialize subscribe buttons
     */
    function initSubscribeButtons() {
        const buttons = document.querySelectorAll('.fanflow-subscribe-btn');

        buttons.forEach(button => {
            button.addEventListener('click', function() {
                const tier = this.getAttribute('data-tier');
                handleSubscribe(tier);
            });
        });
    }

    /**
     * Handle subscription
     */
    function handleSubscribe(tier) {
        // Check if user is logged in
        if (!fanflowMembership.isLoggedIn) {
            window.location.href = fanflowMembership.loginUrl;
            return;
        }

        // Redirect to payment page
        window.location.href = fanflowMembership.paymentUrl + '?tier=' + tier;
    }

    /**
     * Initialize cancel subscription button
     */
    function initCancelButton() {
        const button = document.querySelector('.fanflow-cancel-subscription-btn');

        if (button) {
            button.addEventListener('click', function() {
                if (confirm('Are you sure you want to cancel your subscription?')) {
                    cancelSubscription();
                }
            });
        }
    }

    /**
     * Cancel subscription
     */
    function cancelSubscription() {
        fetch(fanflowMembership.ajaxUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=fanflow_cancel_subscription&nonce=' + fanflowMembership.nonce
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Subscription canceled successfully');
                location.reload();
            } else {
                alert('Error: ' + data.data);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred');
        });
    }

    /**
     * Initialize reactivate subscription button
     */
    function initReactivateButton() {
        const button = document.querySelector('.fanflow-reactivate-subscription-btn');

        if (button) {
            button.addEventListener('click', function() {
                if (confirm('Are you sure you want to reactivate your subscription?')) {
                    reactivateSubscription();
                }
            });
        }
    }

    /**
     * Reactivate subscription
     */
    function reactivateSubscription() {
        fetch(fanflowMembership.ajaxUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=fanflow_reactivate_subscription&nonce=' + fanflowMembership.nonce
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Subscription reactivated successfully');
                location.reload();
            } else {
                alert('Error: ' + data.data);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred');
        });
    }

    /**
     * Initialize payment form
     */
    function initPaymentForm() {
        const form = document.querySelector('.fanflow-payment-form');

        if (!form) {
            return;
        }

        // Initialize Stripe
        const stripe = Stripe(fanflowMembership.stripePublishable);
        const elements = stripe.elements();
        const cardElement = elements.create('card');

        const cardContainer = document.querySelector('#card-element');

        if (cardContainer) {
            cardElement.mount('#card-element');

            // Handle card errors
            cardElement.addEventListener('change', function(event) {
                const displayError = document.querySelector('#card-errors');

                if (event.error) {
                    displayError.textContent = event.error.message;
                } else {
                    displayError.textContent = '';
                }
            });

            // Handle form submission
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                const submitButton = form.querySelector('button[type="submit"]');
                submitButton.disabled = true;
                submitButton.textContent = 'Processing...';

                // Create payment method
                stripe.createPaymentMethod({
                    type: 'card',
                    card: cardElement,
                }).then(function(result) {
                    if (result.error) {
                        const displayError = document.querySelector('#card-errors');
                        displayError.textContent = result.error.message;
                        submitButton.disabled = false;
                        submitButton.textContent = 'Subscribe';
                    } else {
                        // Send to server
                        const tier = form.getAttribute('data-tier');

                        fetch(fanflowMembership.ajaxUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: 'action=fanflow_create_subscription&tier=' + tier + '&payment_method_id=' + result.paymentMethod.id + '&nonce=' + fanflowMembership.nonce
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('Subscription created successfully!');
                                window.location.href = fanflowMembership.dashboardUrl;
                            } else {
                                const displayError = document.querySelector('#card-errors');
                                displayError.textContent = data.data;
                                submitButton.disabled = false;
                                submitButton.textContent = 'Subscribe';
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            const displayError = document.querySelector('#card-errors');
                            displayError.textContent = 'An error occurred. Please try again.';
                            submitButton.disabled = false;
                            submitButton.textContent = 'Subscribe';
                        });
                    }
                });
            });
        }
    }

})();
