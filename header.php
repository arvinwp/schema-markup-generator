<?php
/**
 * Global Header
 * --------------------------------------------------
 * Include this at the top of every page.
 *
 * Before including, optionally set:
 *   $pageTitle  -> browser tab title (defaults to "Schema Markup Generator | ArvinWP")
 *   $toolTitle  -> big H1 shown in the tool header (defaults to "Schema Markup Generator")
 *   $assetPath  -> relative path back to the tool root, e.g. "../" when inside "Schema Types/"
 *   $backLink   -> href for the small link under the dropdown (defaults to schema.org docs)
 *   $backText   -> text for that link
 */

if (!isset($assetPath)) {
    $assetPath = '';
}
if (!isset($pageTitle)) {
    $pageTitle = 'Schema Markup Generator | ArvinWP';
}
if (!isset($toolTitle)) {
    $toolTitle = 'Schema Markup Generator';
}
if (!isset($backLink)) {
    $backLink = 'https://schema.org/docs/schemas.html';
    $backTarget = '_blank';
} else {
    $backTarget = '_self';
}
if (!isset($backText)) {
    $backText = 'Go to Schema.Org';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo $assetPath; ?>style.css">
    <script>
        // Tells script.js exactly where the tool root is — no URL guessing.
        window.SCHEMA_TOOL_BASE = "<?php echo $assetPath; ?>";
    </script>
</head>
<body>

    <!-- ===== Site Header (matches arvinwp.dev branding) ===== -->
    <header class="site-header">
        <a href="https://arvinwp.dev/" class="site-branding">
            <img src="https://arvinwp.dev/wp-content/uploads/2026/06/Favicon.png" alt="ArvinWP" class="site-logo">
            <span class="site-brand-name">ArvinWP</span>
        </a>
        <a href="https://arvinwp.dev/" class="site-home-link">&larr; Back to ArvinWP.dev</a>
    </header>

    <!-- ===== Tool Header ===== -->
    <header class="tool-header">
        <h1><?php echo htmlspecialchars($toolTitle); ?></h1>
        <div class="header-section">
            <h2>Schema Type:</h2>
            <select id="schemaTypeSelect">
                <option value="Select Schema Type" selected disabled>Select Schema Type</option>
                <option value="AboutPage">AboutPage</option>
                <option value="ContactPage">ContactPage</option>
                <option value="FAQPage">FAQPage</option>
                <option value="ImageGallery">ImageGallery</option>
                <option value="ItemList">ItemList</option>
                <option value="LocalBusiness">LocalBusiness</option>
                <option value="MediaGallery">MediaGallery</option>
                <option value="OfferCatalog">OfferCatalog</option>
                <option value="Organization">Organization</option>
                <option value="Person">Person</option>
                <option value="ProfessionalService">ProfessionalService</option>
                <option value="Review">Review</option>
                <option value="Service">Service</option>
                <option value="Website">Website</option>
                <option value="WPFooter">WPFooter</option>
                <option value="WPHeader">WPHeader</option>
            </select>
            <button id="goButton">Go</button>
        </div>
        <a href="<?php echo $backLink; ?>" target="<?php echo $backTarget; ?>"><?php echo htmlspecialchars($backText); ?></a>
    </header>
