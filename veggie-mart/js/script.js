document.addEventListener('DOMContentLoaded', function () {

    // ---- Quantity steppers on product cards (home page) ----
    document.querySelectorAll('.product-card').forEach(function (card) {
        var input = card.querySelector('.qty-input');
        var minus = card.querySelector('.qty-minus');
        var plus  = card.querySelector('.qty-plus');
        if (!input) return;

        var max = parseInt(input.getAttribute('max') || '999', 10);

        if (minus) {
            minus.addEventListener('click', function () {
                var val = parseInt(input.value, 10) || 1;
                if (val > 1) input.value = val - 1;
            });
        }
        if (plus) {
            plus.addEventListener('click', function () {
                var val = parseInt(input.value, 10) || 1;
                if (val < max) input.value = val + 1;
            });
        }
    });

    // ---- Payment method toggle on checkout page ----
    var codOption  = document.getElementById('opt-cod');
    var cardOption = document.getElementById('opt-card');
    var cardFields = document.getElementById('card-fields');

    function selectPayment(active, inactive) {
        active.classList.add('active');
        inactive.classList.remove('active');
    }

    if (codOption && cardOption && cardFields) {
        codOption.addEventListener('click', function () {
            codOption.querySelector('input').checked = true;
            selectPayment(codOption, cardOption);
            cardFields.classList.remove('show');
        });
        cardOption.addEventListener('click', function () {
            cardOption.querySelector('input').checked = true;
            selectPayment(cardOption, codOption);
            cardFields.classList.add('show');
        });
    }

    // ---- Simple card-number spacing (####  ####  ####  ####) ----
    var cardNumberInput = document.getElementById('card_number');
    if (cardNumberInput) {
        cardNumberInput.addEventListener('input', function () {
            var digits = cardNumberInput.value.replace(/\D/g, '').slice(0, 16);
            cardNumberInput.value = digits.replace(/(.{4})/g, '$1 ').trim();
        });
    }

    // ---- Auto-format expiry as MM/YY ----
    var expiryInput = document.getElementById('card_expiry');
    if (expiryInput) {
        expiryInput.addEventListener('input', function () {
            var digits = expiryInput.value.replace(/\D/g, '').slice(0, 4);
            if (digits.length >= 3) {
                expiryInput.value = digits.slice(0, 2) + '/' + digits.slice(2);
            } else {
                expiryInput.value = digits;
            }
        });
    }

    // ---- Auto-dismiss flash messages ----
    var flash = document.querySelector('.flash');
    if (flash) {
        setTimeout(function () {
            flash.style.transition = 'opacity .4s ease';
            flash.style.opacity = '0';
            setTimeout(function () { flash.remove(); }, 400);
        }, 3500);
    }
});
