<?php
$assetPath = '../';
$pageTitle = 'WPFooter Schema Generator | ArvinWP';
$toolTitle = 'WPFooter Schema Generator';
$backLink  = '../index.php';
$backText  = 'Back to Schema Types';
include '../header.php';
?>

<main>
        <div class="body-section">
            <div class="left-column">
                <h2>Schema Input</h2>
                <div>
                    <label for="nameInput">Name:</label>
                    <input type="text" id="nameInput" value="Footer Section" placeholder="Enter the name">
                </div>
                <div>
                    <label for="logoInput">Logo URL:</label>
                    <input type="url" id="logoInput" placeholder="Enter the logo URL">
                </div>
                <div>
                    <label for="urlInput">URL:</label>
                    <input type="url" id="urlInput" placeholder="Enter the URL">
                </div>
                <div>
                    <label for="mainEntityOfPageInput">Main Page URL:</label>
                    <input type="url" id="mainEntityOfPageInput" placeholder="Enter the main page URL">
                </div>
                <div>
                    <label for="cssSelectorInput">CSS Selector:</label>
                    <input type="text" id="cssSelectorInput" value=".footer" placeholder="Enter the section css class or ID">
                </div>
                <div>
                    <label for="accessibilityControlInput">Accessibility Control:</label>
                    <input type="text" id="accessibilityControlInput" value="fullKeyboardControl, fullMouseControl, fullScreenMagnification" placeholder="Enter the section accessibility controls">
                </div>
                <div>
                    <label for="accessibilityFeatureInput">Accessibility Feature:</label>
                    <input type="text" id="accessibilityFeatureInput" value="alternativeText, highContrastDisplay, screenReader" placeholder="Enter the section accessibility features">
                </div>
                <div>
                    <label for="inLanguageInput">inLanguage:</label>
                    <input type="text" id="inLanguageInput" value="en" placeholder="Enter the available languages">
                </div>
                <div>
                    <label for="copyrightYearInput">Copyright Year:</label>
                    <input type="text" id="copyrightYearInput" value="2023" placeholder="Enter the copyright year">
                </div>
                <div>
                    <label for="copyrightHolderInput">Copyright Holder:</label>
                    <input type="text" id="copyrightHolderInput" placeholder="Enter the copyright holder">
                </div>
                <div>
                    <label for="copyrightNoticeInput">Copyright Notice:</label>
                    <input type="text" id="copyrightNoticeInput" placeholder="Enter the copyright notice">
                </div>
            </div>
            <div class="right-column">
                <h2>Schema Snippet Output</h2>
                <div id="schemaSnippetCopy"><span class="script-tags">&lt;script type="application/ld+json"&gt;</span><pre id="schemaSnippet"></pre><span class="script-tags">&lt;/script&gt;</span></div>
                <button id="copyButton">Copy to Clipboard</button>
            </div>
        </div>
    </main>

<?php include '../footer.php'; ?>
<script>
        // Function to generate the WPFooter schema snippet
        function generateWPFooterSnippet() {
            const nameInput = document.getElementById('nameInput');
            const logoInput = document.getElementById('logoInput');
            const urlInput = document.getElementById('urlInput');
            const mainEntityOfPageInput = document.getElementById('mainEntityOfPageInput');
            const cssSelectorInput = document.getElementById('cssSelectorInput');
            const accessibilityControlInput = document.getElementById('accessibilityControlInput');
            const accessibilityFeatureInput = document.getElementById('accessibilityFeatureInput');
            const inLanguageInput = document.getElementById('inLanguageInput');
            const copyrightYearInput = document.getElementById('copyrightYearInput');
            const copyrightHolderInput = document.getElementById('copyrightHolderInput');
            const copyrightNoticeInput = document.getElementById('copyrightNoticeInput');

            // Create an empty object to store the schema properties
            const schemaData = {
                "@context": "https://schema.org",
                "@type": "WPFooter"
            };

            // Check if each input field has a value and add it to the schemaData object
            if (nameInput.value) {
                schemaData.name = nameInput.value;
            }
            if (logoInput.value) {
                schemaData.image = logoInput.value;
            }
            if (urlInput.value) {
                schemaData.url = urlInput.value;
            }
            if (mainEntityOfPageInput.value) {
                schemaData.mainEntityOfPage = mainEntityOfPageInput.value;
            }
            if (cssSelectorInput.value) {
                schemaData.cssSelector = cssSelectorInput.value;
            }
            if (accessibilityControlInput.value) {
                schemaData.accessibilityControl = accessibilityControlInput.value;
            }
            if (accessibilityFeatureInput.value) {
                schemaData.accessibilityFeature = accessibilityFeatureInput.value;
            }
            if (inLanguageInput.value) {
                schemaData.inLanguage = inLanguageInput.value;
            }
            if (copyrightYearInput.value) {
                schemaData.copyrightYear = copyrightYearInput.value;
            }
            if (copyrightHolderInput.value) {
                schemaData.copyrightHolder = copyrightHolderInput.value;
            }
            if (copyrightNoticeInput.value) {
                schemaData.copyrightNotice = copyrightNoticeInput.value;
            }

            // Generate the JSON-LD schema snippet
            const schemaSnippet = JSON.stringify(schemaData, null, 2);

            // Update the schema snippet output
            const schemaSnippetElement = document.getElementById('schemaSnippet');
            schemaSnippetElement.textContent = schemaSnippet;


        }

        // Copy the schema snippet to the clipboard
        const copyButton = document.getElementById('copyButton');
        copyButton.addEventListener('click', () => {
            const schemaSnippetElement = document.getElementById('schemaSnippetCopy');
            const range = document.createRange();
            range.selectNode(schemaSnippetElement);
            window.getSelection().removeAllRanges();
            window.getSelection().addRange(range);
            document.execCommand('copy');
            window.getSelection().removeAllRanges();
            copyButton.textContent = 'Copied!';
            setTimeout(() => {
                copyButton.textContent = 'Copy to Clipboard';
            }, 2000);
        });

        // Instant dynamic output - update the schema snippet as the user fills in the input fields
        function updateSchemaSnippet() {
            generateWPFooterSnippet();
        }

        // Add event listeners to the input fields for instant dynamic output
        const inputFields = document.querySelectorAll('input, textarea');
        inputFields.forEach((input) => {
            input.addEventListener('input', updateSchemaSnippet);
        });

    </script>
</body>
</html>
