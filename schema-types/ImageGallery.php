<?php
$assetPath = '../';
$pageTitle = 'ImageGallery Schema Generator | ArvinWP';
$toolTitle = 'ImageGallery Schema Generator';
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
                    <input type="text" id="nameInput" placeholder="Enter the name">
                </div>
                <div>
                    <label for="descriptionInput">Description:</label>
                    <textarea id="descriptionInput" placeholder="Enter the description"></textarea>
                </div>
                <div>
                    <label for="urlInput">URL:</label>
                    <input type="url" id="urlInput" placeholder="Enter the URL">
                </div>
                <h5>- - - - - Image Lists - - - - -</h5>
                <div>
                    <label for="imageInput">Image URLs (separated by comma):</label>
                    <textarea id="imageInput" placeholder="Enter image URLs"></textarea>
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
        // Function to generate the ImageGallery schema snippet
        function generateImageGallerySnippet() {
            const nameInput = document.getElementById('nameInput');
            const descriptionInput = document.getElementById('descriptionInput');
            const imageInput = document.getElementById('imageInput');
            const urlInput = document.getElementById('urlInput');

            // Create an empty object to store the schema properties
            const schemaData = {
                "@context": "https://schema.org",
                "@type": "ImageGallery"
            };

            // Check if each input field has a value and add it to the schemaData object
            if (nameInput.value) {
                schemaData.name = nameInput.value;
            }
            if (descriptionInput.value) {
                schemaData.description = descriptionInput.value;
            }
            if (urlInput.value) {
                schemaData.url = urlInput.value;
            }
            if (imageInput.value) {
                const imageUrls = imageInput.value.split(',').map(url => url.trim());
                schemaData.image = imageUrls.map(imageUrl => ({
                    "@type": "ImageObject",
                    "url": imageUrl
                }));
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
            generateImageGallerySnippet();
        }

        // Add event listeners to the input fields for instant dynamic output
        const inputFields = document.querySelectorAll('input, textarea');
        inputFields.forEach((input) => {
            input.addEventListener('input', updateSchemaSnippet);
        });
    </script>
</body>
</html>
