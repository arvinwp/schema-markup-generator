<?php
/**
 * Global Footer
 * --------------------------------------------------
 * Include this at the bottom of every page, before the closing
 * page-specific <script> tags (or after — script placement doesn't matter).
 *
 * Optionally set before including:
 *   $assetPath -> relative path back to the tool root, e.g. "../" when inside "Schema Types/"
 */
if (!isset($assetPath)) {
    $assetPath = '';
}
?>
    <footer class="site-footer">
        <p>Copyright &copy; <?php echo date('Y'); ?> - <a href="https://arvinwp.dev/">ArvinWP</a></p>
    </footer>

    <script src="<?php echo $assetPath; ?>script.js"></script>
