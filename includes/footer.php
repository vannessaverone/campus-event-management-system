<footer class="main-footer">
    <div class="footer-content">
        <p>
            &copy; <?php echo date("Y"); ?> | 
            <span>VannessaVerone</span> | BI23110283
        </p>
    </div>
</footer>

<script>
    const menuIcon = document.getElementById('menu-icon');
    const navLinks = document.getElementById('nav-links');
    
    if(menuIcon && navLinks) {
        menuIcon.onclick = () => {
            navLinks.classList.toggle('active');
        };
    }
</script>

</body>
</html>