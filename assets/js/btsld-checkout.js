/**
 * Opens the Freemius checkout popup from the "buy Pro" buttons.
 *
 * checkout.js is loaded on the first click, so nothing is requested from
 * Freemius before that. If it cannot load, the button's link is followed.
 */
( function () {
    'use strict';

    var config  = window.btsldCheckout;
    var loading = false;

    function loadCheckout( onReady, onError ) {
        if ( window.FS && window.FS.Checkout ) {
            onReady();
            return;
        }

        var script = document.createElement( 'script' );
        script.src = config.scriptUrl;
        script.onload = function () {
            if ( window.FS && window.FS.Checkout ) {
                onReady();
            } else {
                script.onerror();
            }
        };
        script.onerror = function () {
            script.remove();
            onError();
        };
        document.head.appendChild( script );
    }

    function showPurchaseNotice() {
        var notice = document.querySelector( '.btsld-buy-success' );
        if ( notice ) {
            notice.hidden = false;
            notice.scrollIntoView( { block: 'center' } );
        }
    }

    // Pricing card period => Freemius billing cycle.
    var cycles = { monthly: 'monthly', yearly: 'annual', onetime: 'lifetime' };

    function openCheckout( plan ) {
        var options = {
            plan_id: plan.id,
            licenses: plan.licenses || null, // 0 = unlimited.
            billing_cycle: plan.cycle,
            purchaseCompleted: showPurchaseNotice,
            success: showPurchaseNotice
        };

        // Lifetime has no trial. The trial takes a payment method up front.
        if ( 'lifetime' !== plan.cycle ) {
            options.trial = 'paid';
        }

        window.FS.Checkout.configure( {
            plugin_id: config.productId,
            public_key: config.publicKey
        } ).open( options );
    }

    // A pricing card button carries its own plan; a locked screen has a picker.
    function getPlan( button ) {
        var section = button.closest( '.btsld-pricing' );
        var source  = button;
        var id      = button.getAttribute( 'data-plan-id' );

        if ( ! id ) {
            var select = button.parentNode.querySelector( '.btsld-buy-plan' );
            source = select.options[ select.selectedIndex ];
            id     = source.value;
        }

        return {
            id: id,
            licenses: parseInt( source.getAttribute( 'data-licenses' ), 10 ),
            cycle: cycles[ section ? section.getAttribute( 'data-period' ) : 'yearly' ]
        };
    }

    document.addEventListener( 'click', function ( event ) {
        var toggle = event.target.closest( '.btsld-billing-btn' );
        if ( ! toggle ) {
            return;
        }

        var section = toggle.closest( '.btsld-pricing' );
        section.setAttribute( 'data-period', toggle.getAttribute( 'data-period' ) );
        section.querySelectorAll( '.btsld-billing-btn' ).forEach( function ( other ) {
            other.setAttribute( 'aria-pressed', other === toggle ? 'true' : 'false' );
        } );
    } );

    document.addEventListener( 'click', function ( event ) {
        var button = event.target.closest( '.btsld-buy-btn' );

        // Leave modified clicks (open in new tab) to the browser.
        if ( ! button || ! config || event.metaKey || event.ctrlKey || event.shiftKey ) {
            return;
        }

        event.preventDefault();
        if ( loading ) {
            return;
        }

        var plan = getPlan( button );

        loading = true;
        button.setAttribute( 'aria-busy', 'true' );

        function done() {
            loading = false;
            button.removeAttribute( 'aria-busy' );
        }

        loadCheckout(
            function () {
                done();
                openCheckout( plan );
            },
            function () {
                done();
                var tab = window.open( button.href, '_blank' );
                if ( tab ) {
                    tab.opener = null;
                } else {
                    window.location.href = button.href;
                }
            }
        );
    } );
}() );
