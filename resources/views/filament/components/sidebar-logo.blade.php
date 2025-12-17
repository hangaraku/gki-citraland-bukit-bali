<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarLogo = document.querySelector('.fi-sidebar-logo img, .fi-sidebar-logo a img');
        if (sidebarLogo) {
            sidebarLogo.src = '{{ asset('LogoText.png') }}';
            sidebarLogo.alt = 'GKI Citraland';
            sidebarLogo.style.height = '3rem';
            sidebarLogo.style.width = 'auto';
        }
    });
</script>

