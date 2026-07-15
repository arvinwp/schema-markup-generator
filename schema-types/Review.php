<?php
$assetPath = '../';
$pageTitle = 'Review Schema Generator | ArvinWP';
$toolTitle = 'Review Schema Generator';
$backLink  = '../index.php';
$backText  = 'Back to Schema Types';
include '../header.php';
?>

<main>
        <div class="body-section">
            <div class="left-column">
                <h2>Schema Input</h2>
                <div>
                    <label for="urlInput">URL:</label>
                    <input type="url" id="urlInput" placeholder="Enter the URL">
                </div>
                <div>
                    <label for="authorNameInput">Author Name:</label>
                    <input type="text" id="authorNameInput" placeholder="Enter the author name">
                </div>
                <div>
                    <label for="itemNameInput">Item Name:</label>
                    <input type="text" id="itemNameInput" placeholder="Enter the item name">
                </div>
                <div>
                    <label for="reviewBodyInput">Review Body:</label>
                    <textarea id="reviewBodyInput" placeholder="Enter the review body"></textarea>
                </div>
                <h5>- - - - - Number of Review Items - - - - -</h5>
                <div>
                    <label for="numberOfItemsInput">Number of Items:</label>
                    <input type="number" id="numberOfItemsInput" min="1" step="1" placeholder="Enter the number of items">
                </div>
                <div id="itemListInputs" style="display: inline-block;"></div>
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
        // Function to generate the Review schema snippet
        function generateReviewSnippet() {
            const urlInput = document.getElementById('urlInput');
            const authorNameInput = document.getElementById('authorNameInput');
            const itemNameInput = document.getElementById('itemNameInput');
            const reviewBodyInput = document.getElementById('reviewBodyInput');
            const numberOfItemsInput = document.getElementById('numberOfItemsInput');
            const itemListInputsContainer = document.getElementById('itemListInputs');

            const numberOfItems = parseInt(numberOfItemsInput.value, 10);

            // Create an empty object to store the schema properties
            const schemaData = {
                "@context": "https://schema.org",
                "@type": "Review"
            };

            // Check if each input field has a value and add it to the schemaData object
            if (urlInput.value) {
                schemaData.url = urlInput.value;
            }
            if (authorNameInput.value) {
                schemaData.author = {
                    "@type": "Person",
                    "name": authorNameInput.value
                };
            }
            if (itemNameInput.value) {
                schemaData.itemReviewed = {
                    "@type": "Organization",
                    "name": itemNameInput.value
                };
            }
            if (reviewBodyInput.value) {
                schemaData.reviewBody = reviewBodyInput.value;
            }

            // Generate the itemListElement array
            if (numberOfItems > 0) {
            const itemListElement = [];
            for (let i = 1; i <= numberOfItems; i++) {
                const listItem = {
                    "@type": "ListItem",
                    "position": i,
                    "item": {
                        "@type": "Review"
                    }
                };

                const listItemAuthorNameInput = document.getElementById(`listItemAuthorNameInput_${i}`);
                const listItemItemNameInput = document.getElementById(`listItemItemNameInput_${i}`);
                const listItemReviewBodyInput = document.getElementById(`listItemReviewBodyInput_${i}`);

                if (listItemAuthorNameInput && listItemAuthorNameInput.value) {
                    listItem.item.author = {
                        "@type": "Person",
                        "name": listItemAuthorNameInput.value
                    };
                }
                if (listItemItemNameInput && listItemItemNameInput.value) {
                    listItem.item.itemReviewed = {
                        "@type": "Organization",
                        "name": listItemItemNameInput.value
                    };
                }
                if (listItemReviewBodyInput && listItemReviewBodyInput.value) {
                    listItem.item.reviewBody = listItemReviewBodyInput.value;
                }

                itemListElement.push(listItem);
            }

            schemaData.about = {
                "@type": "ItemList",
                "numberOfItems": numberOfItems.toString(),
                "itemListElement": itemListElement
            };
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
                listItemInputs.classList.add('list-item-inputs');

                const listItemTitle = document.createElement('h3');
                listItemTitle.textContent = `Item ${i}`;

                const listItemAuthorNameInput = createInputField(`listItemAuthorNameInput_${i}`, 'text', 'Author Name');
                const listItemItemNameInput = createInputField(`listItemItemNameInput_${i}`, 'text', 'Item Name');
                const listItemReviewBodyInput = createTextareaField(`listItemReviewBodyInput_${i}`, 'Review Body');

                listItemInputs.appendChild(listItemTitle);
                listItemInputs.appendChild(listItemAuthorNameInput);
                listItemInputs.appendChild(listItemItemNameInput);
                listItemInputs.appendChild(listItemReviewBodyInput);

                itemListInputsContainer.appendChild(listItemInputs);
            }

            generateReviewSnippet();
        }

        // Utility function to create an input field
        function createInputField(id, type, placeholder) {
            const inputField = document.createElement('input');
            inputField.setAttribute('type', type);
            inputField.setAttribute('id', id);
            inputField.setAttribute('placeholder', placeholder);
            inputField.addEventListener('input', generateReviewSnippet);
            return inputField;
        }

        // Utility function to create a textarea field
        function createTextareaField(id, placeholder) {
            const textareaField = document.createElement('textarea');
            textareaField.setAttribute('id', id);
            textareaField.setAttribute('placeholder', placeholder);
            textareaField.addEventListener('input', generateReviewSnippet);
            return textareaField;
        }

        // Add event listeners to the input fields for instant dynamic output
        const inputFields = document.querySelectorAll('input, textarea');
        inputFields.forEach((input) => {
            input.addEventListener('input', generateReviewSnippet);
        });

        // Add event listener to the "numberOfItems" input
        const numberOfItemsInput = document.getElementById('numberOfItemsInput');
        numberOfItemsInput.addEventListener('change', handleNumberOfItemsChange);
    </script>
</body>
</html>
