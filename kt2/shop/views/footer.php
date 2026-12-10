</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(function (alertEl) {
            setTimeout(function () {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alertEl);
                bsAlert.close();
            }, 3000);
        });

        const checkoutForm = document.getElementById('checkoutForm');
        const nameInput = document.getElementById('customer_name');
        const feedbackEl = document.getElementById('customerNameFeedback');

        if (checkoutForm && nameInput) {
            checkoutForm.addEventListener('submit', function (e) {
                const value = nameInput.value.trim();
                if (value === '') {
                    e.preventDefault();
                    nameInput.classList.remove('input-shake');
                    void nameInput.offsetWidth;
                    nameInput.classList.add('input-shake', 'is-invalid');
                    if (feedbackEl) {
                        feedbackEl.style.display = 'block';
                    }
                    nameInput.focus();
                }
            });

            nameInput.addEventListener('input', function () {
                if (nameInput.value.trim() !== '') {
                    nameInput.classList.remove('input-shake', 'is-invalid');
                    if (feedbackEl) {
                        feedbackEl.style.display = 'none';
                    }
                }
            });
        }
    });
</script>
</body>
</html>