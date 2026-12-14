<script>
    document.getElementById('authYear').textContent = new Date().getFullYear();

    document.querySelectorAll('.auth-toggle').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(button.getAttribute('data-target'));
            const icon = button.querySelector('i');
            const showing = input.type === 'text';
            input.type = showing ? 'password' : 'text';
            icon.className = showing ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash';
            button.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
        });
    });
</script>
