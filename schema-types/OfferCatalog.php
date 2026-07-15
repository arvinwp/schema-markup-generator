<?php
$assetPath = '../';
$pageTitle = 'OfferCatalog Schema Generator | ArvinWP';
$toolTitle = 'OfferCatalog Schema Generator';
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
                    <label for="urlInput">URL:</label>
                    <input type="url" id="urlInput" placeholder="Enter the URL">
                </div>
                <div>
                    <label for="imageInput">Image:</label>
                    <input type="url" id="imageInput" placeholder="Enter the image URL">
                </div>
                <div>
                    <label for="descriptionInput">Description:</label>
                    <textarea id="descriptionInput" placeholder="Enter the description"></textarea>
                </div>
                <h5>- - - - - Number Of Items - - - - -</h5>
                <div>
                    <label for="numberOfItemsInput">Number of Items:</label>
                    <input type="number" id="numberOfItemsInput" min="1" step="1" placeholder="Enter the number of items">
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
        // Function to generate the OfferCatalog schema snippet
        function generateOfferCatalogSnippet() {
            const nameInput = document.getElementById('nameInput');
            const urlInput = document.getElementById('urlInput');
            const imageInput = document.getElementById('imageInput');
            const descriptionInput = document.getElementById('descriptionInput');
            const numberOfItemsInput = document.getElementById('numberOfItemsInput');
            const itemListInputsContainer = document.getElementById('itemListInputs');

            const numberOfItems = parseInt(numberOfItemsInput.value, 10);

            

            // Create an empty object to store the schema properties
            const schemaData = {
                "@context": "https://schema.org",
                "@type": "OfferCatalog"
            };

            // Check if each input field has a value and add it to the schemaData object
            if (nameInput.value) {
                schemaData.name = nameInput.value;
            }
            if (urlInput.value) {
                schemaData.url = urlInput.value;
            }
            if (imageInput.value) {
                schemaData.image = imageInput.value;
            }
            if (descriptionInput.value) {
                schemaData.description = descriptionInput.value;
            }

            // Generate the itemListElement array
            if (numberOfItems > 0) {
            const itemListElement = [];
            for (let i = 1; i <= numberOfItems; i++) {
                const listItem = {
                    "@type": "ListItem",
                    "position": i
                };

                const listItemNameInput = document.getElementById(`listItemNameInput_${i}`);
                const listItemUrlInput = document.getElementById(`listItemUrlInput_${i}`);
                const listItemImageInput = document.getElementById(`listItemImageInput_${i}`);
                const listItemDescriptionInput = document.getElementById(`listItemDescriptionInput_${i}`);

                if (listItemNameInput && listItemNameInput.value) {
                    listItem.name = listItemNameInput.value;
                }
                if (listItemUrlInput && listItemUrlInput.value) {
                    listItem.url = listItemUrlInput.value;
                }
                if (listItemImageInput && listItemImageInput.value) {
                    listItem.image = listItemImageInput.value;
                }
                if (listItemDescriptionInput && listItemDescriptionInput.value) {
                    listItem.description = listItemDescriptionInput.value;
                }

                itemListElement.push(listItem);
            }

            schemaData.numberOfItems = numberOfItems.toString();
            schemaData.itemListElement = itemListElement;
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

        // Function to handle the "numberOfItems" input change event
        function handleNumberOfItemsChange() {
            const numberOfItemsInput = document.getElementById('numberOfItemsInput');
            const numberOfItems = parseInt(numberOfItemsInput.value, 10);
            const itemListInputsContainer = document.getElementById('itemListInputs');

            // Clear the existing itemListInputs
            itemListInputsContainer.innerHTML = '';

            // Generate the input fields for each ListItem
            for (let i = 1; i <= numberOfItems; i++) {
                const listItemInputs = document.createElement('div');
                listItemInputs.classList.add('large-list-inputs');

                const listItemTitle = document.createElement('h3');
                listItemTitle.textContent = `Item ${i}`;

                const listItemNameLabel = createLabel(`listItemNameInput_${i}`, 'Item Name');
                const listItemNameInput = createInputField(`listItemNameInput_${i}`, 'text', 'Enter the name');
                const listItemDescriptionLabel = createLabel(`listItemDescriptionInput_${i}`, 'Description');
                const listItemDescriptionInput = createTextareaField(`listItemDescriptionInput_${i}`, 'Enter the description');
                const listItemUrlLabel = createLabel(`listItemUrlInput_${i}`, 'URL');
                const listItemUrlInput = createInputField(`listItemUrlInput_${i}`, 'url', 'Enter the URL');
                const listItemImageLabel = createLabel(`listItemImageInput_${i}`, 'Image URL');
                const listItemImageInput = createInputField(`listItemImageInput_${i}`, 'url', 'Enter the image URL');

                listItemInputs.appendChild(listItemTitle);
                listItemInputs.appendChild(listItemNameLabel);
                listItemInputs.appendChild(listItemNameInput);
                listItemInputs.appendChild(listItemDescriptionLabel);
                listItemInputs.appendChild(listItemDescriptionInput);
                listItemInputs.appendChild(listItemUrlLabel);
                listItemInputs.appendChild(listItemUrlInput);
                listItemInputs.appendChild(listItemImageLabel);
                listItemInputs.appendChild(listItemImageInput);

                itemListInputsContainer.appendChild(listItemInputs);
            }

            generateOfferCatalogSnippet();
        }

        // Utility function to create an input field
        function createInputField(id, type, placeholder) {
        const inputField = document.createElement('input');
        inputField.id = id;
        inputField.type = type;
        inputField.placeholder = placeholder;
        inputField.addEventListener('input', generateOfferCatalogSnippet);
        return inputField;
        }

        // Utility function to create a textarea field
        function createTextareaField(id, placeholder) {
        const textareaField = document.createElement('textarea');
        textareaField.id = id;
        textareaField.placeholder = placeholder;
        textareaField.addEventListener('input', generateOfferCatalogSnippet);
        return textareaField;
        }

        // Utility function to create a label for an input field
        function createLabel(forAttribute, labelText) {
        const label = document.createElement('label');
        label.setAttribute('for', forAttribute);
        label.textContent = labelText;
        return label;
        }

        // Add event listeners to the input fields for instant dynamic output
        const inputFields = document.querySelectorAll('input, textarea');
        inputFields.forEach((input) => {
            input.addEventListener('input', generateOfferCatalogSnippet);
        });

        // Add event listener to the "numberOfItems" input
        const numberOfItemsInput = document.getElementById('numberOfItemsInput');
        numberOfItemsInput.addEventListener('change', handleNumberOfItemsChange);
    </script>
</body>
</html>
