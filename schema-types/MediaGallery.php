<?php
$assetPath = '../';
$pageTitle = 'MediaGallery Schema Generator | ArvinWP';
$toolTitle = 'MediaGallery Schema Generator';
$backLink  = '../index.php';
$backText  = 'Back to Schema Types';
include '../header.php';
?>

<main>
        <div class="body-section">
            <div class="left-column">
                <h2>Schema Input</h2>
                <div class="input-group">
                    <label for="nameInput">Name:</label>
                    <input type="text" id="nameInput" placeholder="Enter the gallery name">
                </div>
                <div class="input-group">
                    <label for="descriptionInput">Description:</label>
                    <textarea id="descriptionInput" placeholder="Enter the gallery description"></textarea>
                </div>
                <div class="input-group">
                    <label for="urlInput">URL:</label>
                    <input type="text" id="urlInput" placeholder="Enter the gallery URL">
                </div>
                <h5>- - - - - Media Gallery List - - - - -</h5>
                <div>
                    <label for="mediaGalleryItemInput">Number of Gallery:</label>
                    <input type="number" id="mediaGalleryItemInput" min="1" step="1" placeholder="Enter the number of gallery media">
                </div>
                <div id="itemListInputs" style="display: block;"></div>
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
        // Function to generate the Person schema snippet
        function generatePersonSnippet() {
            const nameInput = document.getElementById('nameInput');
            const descriptionInput = document.getElementById('descriptionInput');
            const urlInput = document.getElementById('urlInput');
            const mediaGalleryItemInput = document.getElementById('mediaGalleryItemInput');

            const numberOfItems = parseInt(mediaGalleryItemInput.value, 10);

            // Create an empty object to store the schema properties
            const schemaData = {
                "@context": "https://schema.org",
                "@type": "MediaGallery"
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

            // Generate the mediaGalleryList array
            if (numberOfItems > 0) {
            const mediaGalleryList = [];
            for (let i = 1; i <= numberOfItems; i++) {
                const mediaGalleryItem = {
                    
                };

                const mediaGalleryItemNameInput = document.getElementById(`mediaGalleryItemNameInput_${i}`);
                const mediaGalleryItemDesInput = document.getElementById(`mediaGalleryItemDesInput_${i}`);
                const mediaGalleryItemImageInput = document.getElementById(`mediaGalleryItemImageInput_${i}`);

                if (mediaGalleryItemNameInput && mediaGalleryItemNameInput.value) {
                    mediaGalleryItem.name = mediaGalleryItemNameInput.value;
                }
                if (mediaGalleryItemDesInput && mediaGalleryItemDesInput.value) {
                    mediaGalleryItem.description = mediaGalleryItemDesInput.value;
                }
                if (mediaGalleryItemImageInput && mediaGalleryItemImageInput.value) {
                    const mediaGalleryItemImageValues = mediaGalleryItemImageInput.value.split(',').map(value => value.trim());
                    if (mediaGalleryItemImageValues.length > 0) {
                        mediaGalleryItem.image = mediaGalleryItemImageValues;
                    }
                }
                if (mediaGalleryItemImageInput && mediaGalleryItemImageInput.value) {
                    const mediaGalleryItemImageValues = mediaGalleryItemImageInput.value.split(',').map(value => value.trim());
                    mediaGalleryItem.image = mediaGalleryItemImageValues.map(mediaGalleryItemImageValue =>({
                        "@type": "ImageObject",
                        "url": mediaGalleryItemImageValue
                    }));
                }

                mediaGalleryList.push(mediaGalleryItem);
            }

            schemaData.about = mediaGalleryList;
            }

            // Generate the JSON-LD schema snippet
            const schemaSnippet = JSON.stringify(schemaData, null, 2);

            // Update the schema snippet output
            const schemaSnippetElement = document.getElementById('schemaSnippet');
            schemaSnippetElement.textContent = schemaSnippet;


        }

        // Function to handle the "numberOfItems" input change event
        function handleNumberOfItemsChange() {
        const mediaGalleryItemInput = document.getElementById('mediaGalleryItemInput');
        const numberOfItems = parseInt(mediaGalleryItemInput.value, 10);
        const itemListInputsContainer = document.getElementById('itemListInputs');

        // Clear the existing itemListInputs
        itemListInputsContainer.innerHTML = '';

        // Generate the input fields for each mediaGalleryItem
        for (let i = 1; i <= numberOfItems; i++) {
            const mediaGalleryItemInputs = document.createElement('div');
            mediaGalleryItemInputs.classList.add('large-list-inputs');

            const mediaGalleryItemTitle = document.createElement('h3');
            mediaGalleryItemTitle.textContent = `Media Gallery ${i}`;

            const mediaGalleryItemNameLabel = createLabel(`mediaGalleryItemNameInput_${i}`, 'Media Gallery Name');
            const mediaGalleryItemNameInput = createInputField(`mediaGalleryItemNameInput_${i}`, 'text', 'Enter media gallery name');
            const mediaGalleryItemDesLabel = createLabel(`mediaGalleryItemDesInput_${i}`, 'Description');
            const mediaGalleryItemDesInput = createTextareaField(`mediaGalleryItemDesInput_${i}`, 'Enter the media gallery description');
            const mediaGalleryItemimageLabel = createLabel(`mediaGalleryItemImageInput_${i}`, 'Image Links');
            const mediaGalleryItemImageInput = createTextareaField(`mediaGalleryItemImageInput_${i}`, 'Enter the Image links separated by commas');

            mediaGalleryItemInputs.appendChild(mediaGalleryItemTitle);
            mediaGalleryItemInputs.appendChild(mediaGalleryItemNameLabel);
            mediaGalleryItemInputs.appendChild(mediaGalleryItemNameInput);
            mediaGalleryItemInputs.appendChild(mediaGalleryItemDesLabel);
            mediaGalleryItemInputs.appendChild(mediaGalleryItemDesInput);
            mediaGalleryItemInputs.appendChild(mediaGalleryItemimageLabel);
            mediaGalleryItemInputs.appendChild(mediaGalleryItemImageInput);

            itemListInputsContainer.appendChild(mediaGalleryItemInputs);
        }

        generatePersonSnippet();
        }

        // Utility function to create an input field
        function createInputField(id, type, placeholder) {
        const inputField = document.createElement('input');
        inputField.id = id;
        inputField.type = type;
        inputField.placeholder = placeholder;
        inputField.addEventListener('input', generatePersonSnippet);
        return inputField;
        }

        // Utility function to create a textarea field
        function createTextareaField(id, placeholder) {
        const textareaField = document.createElement('textarea');
        textareaField.id = id;
        textareaField.placeholder = placeholder;
        textareaField.addEventListener('input', generatePersonSnippet);
        return textareaField;
        }

        // Utility function to create a label for an input field
        function createLabel(forAttribute, labelText) {
        const label = document.createElement('label');
        label.setAttribute('for', forAttribute);
        label.textContent = labelText;
        return label;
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

        // Add event listeners to the input fields for instant dynamic output
        const inputFields = document.querySelectorAll('input, textarea');
        inputFields.forEach((input) => {
            input.addEventListener('input', generatePersonSnippet);
        });

        // Add event listener to the "numberOfItems" input
        const mediaGalleryItemInput = document.getElementById('mediaGalleryItemInput');
        mediaGalleryItemInput.addEventListener('change', handleNumberOfItemsChange);
    </script>
</body>
</html>
