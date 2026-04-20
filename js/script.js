document.addEventListener('DOMContentLoaded', () => {
    const qtyInputs = document.querySelectorAll('.qty-input');
    const subtotals = document.querySelectorAll('.subtotal');
    const grandTotal = document.getElementById('grand-total');
    const checkoutBtn = document.getElementById('btn-checkout');

    function formatRupiah(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function calculate() {
        let total = 0;
        qtyInputs.forEach((input, index) => {
            const price = parseFloat(input.dataset.price);
            const qty = parseInt(input.value) || 0;
            const max = parseInt(input.max) || 0;

            if (qty > max) {
                input.value = max;
                alert(`Stok hanya tersedia ${max}`);
            }

            const sub = price * (parseInt(input.value) || 0);
            total += sub;
            subtotals[index].textContent = formatRupiah(sub);
        });

        grandTotal.textContent = formatRupiah(total);
        checkoutBtn.disabled = total <= 0;
    }

    qtyInputs.forEach(input => {
        input.addEventListener('input', calculate);
    });
});