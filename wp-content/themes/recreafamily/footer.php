<?php
/**
 * Theme footer template.
 *
 * Created: 2025-11-26 20:56
 *
 * Closes the main content wrapper and outputs the global footer along with
 * the required wp_footer() hook.
 */
?>

</main> <!-- <main class="container px-3 py-4 bg-light"> from header.php -->

<footer class="bg-light border-top mt-5">
    <div class="container py-4 text-center text-muted">
        © <?php echo "2020 - " . date('Y'); ?> Récréa Family · Développé par shiney-studio.eu
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
