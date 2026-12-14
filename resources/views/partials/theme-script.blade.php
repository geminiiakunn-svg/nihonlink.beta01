<script>
    (() => {
        try {
            const stored = localStorage.getItem('nihonlink-theme');
            const isDark = stored
                ? stored === 'dark'
                : window.matchMedia('(prefers-color-scheme: dark)').matches;

            document.documentElement.classList.toggle('dark', isDark);
            document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
        } catch (error) {
            // Biarkan tema terang sebagai fallback bila localStorage tidak tersedia.
        }
    })();
</script>
