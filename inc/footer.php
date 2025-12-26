<footer style="background:#0f172a;color:#e5e7eb;padding:18px 0;text-align:center;">
    © <?= date('Y'); ?> SMK 1 Trunojoyo Madura
</footer>
</body>
</html>


<script>
document.addEventListener('scroll', function () {
    const header = document.querySelector('.topbar');
    if (header) {
        header.classList.toggle('scrolled', window.scrollY > 40);
    }
});
</script>

</body>
</html>
