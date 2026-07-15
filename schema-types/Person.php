<?php
$assetPath = '../';
$pageTitle = 'Person Schema Generator | ArvinWP';
$toolTitle = 'Person Schema Generator';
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
                    <input type="text" id="nameInput" placeholder="Enter the person name">
                </div>
                
                <div class="input-group">
                    <label for="jobTitleInput">Job Title:</label>
                    <input type="text" id="jobTitleInput" placeholder="Enter the job title">
                </div>
                <div class="input-group">
                    <label for="descriptionInput">Description:</label>
                    <textarea id="descriptionInput" placeholder="Enter the person description"></textarea>
                </div>
                <div class="input-group">
                    <label for="emailInput">Email:</label>
                    <input type="email" id="emailInput" placeholder="Enter the person email address">
                </div>
                <div class="input-group">
                    <label for="telephoneInput">Telephone:</label>
                    <input type="tel" id="telephoneInput" placeholder="Enter the person telephone no.">
                </div>
                <div class="input-group">
                    <label for="urlInput">URL:</label>
                    <input type="text" id="urlInput" placeholder="Enter the person URL">
                </div>
                <div class="input-group">
                    <label for="imageInput">Image URL:</label>
                    <input type="text" id="imageInput" placeholder="Enter the person image URL">
                </div>
                <div class="input-group">
                    <label for="sameAsInput">Same As URLs (separated by commas):</label>
                    <input type="text" id="sameAsInput" placeholder="Enter sameAs links separated by commas">
                </div>
                <h5>- - - - - Colleagues List - - - - -</h5>
                <div>
                    <label for="colleagueItemsInput">Colleagues:</label>
                    <input type="number" id="colleagueItemsInput" min="1" step="1" placeholder="Enter the number of items">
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
            const jobTitleInput = document.getElementById('jobTitleInput');
            const descriptionInput = document.getElementById('descriptionInput');
            const emailInput = document.getElementById('emailInput');
            const telephoneInput = document.getElementById('telephoneInput');
            const urlInput = document.getElementById('urlInput');
            const imageInput = document.getElementById('imageInput');
            const sameAsInput = document.getElementById('sameAsInput');
            const colleagueItemsInput = document.getElementById('colleagueItemsInput');

            const numberOfItems = parseInt(colleagueItemsInput.value, 10);

            // Create an empty object to store the schema properties
            const schemaData = {
                "@context": "https://schema.org",
                "@type": "Person"
            };

            // Check if each input field has a value and add it to the schemaData object
            if (nameInput.value) {
                schemaData.name = nameInput.value;
            }
            if (jobTitleInput.value) {
                schemaData.jobTitle = jobTitleInput.value;
            }
            if (descriptionInput.value) {
                schemaData.description = descriptionInput.value;
            }
            if (emailInput.value) {
                schemaData.email = emailInput.value;
            }
            if (telephoneInput.value) {
                schemaData.telephone = telephoneInput.value;
            }
            if (urlInput.value) {
                schemaData.url = urlInput.value;
            }
            if (imageInput.value) {
                schemaData.image = imageInput.value;
            }
            if (sameAsInput.value) {
                const sameAsValues = sameAsInput.value.split(',').map(value => value.trim());
                if (sameAsValues.length > 0) {
                    schemaData.sameAs = sameAsValues;
                }
            }
            if (imageInput.value) {
                schemaData.image = imageInput.value;
            }

            // Generate the colleagueList array
            if (numberOfItems > 0) {
            const colleagueList = [];
            for (let i = 1; i <= numberOfItems; i++) {
                const colleagueListItem = {
                    "@type": "Person"
                };

                const colleagueListItemNameInput = document.getElementById(`colleagueListItemNameInput_${i}`);
                const colleagueListItemJobInput = document.getElementById(`colleagueListItemJobInput_${i}`);
                const colleagueListItemDesInput = document.getElementById(`colleagueListItemDesInput_${i}`);
                const colleagueListItemEmailInput = document.getElementById(`colleagueListItemEmailInput_${i}`);
                const colleagueListItemTeleInput = document.getElementById(`colleagueListItemTeleInput_${i}`);
                const colleagueListItemUrlInput = document.getElementById(`colleagueListItemUrlInput_${i}`);
                const colleagueListItemImageInput = document.getElementById(`colleagueListItemImageInput_${i}`);
                const colleagueListItemSameAsInput = document.getElementById(`colleagueListItemSameAsInput_${i}`);

                if (colleagueListItemNameInput && colleagueListItemNameInput.value) {
                    colleagueListItem.name = colleagueListItemNameInput.value;
                }
                if (colleagueListItemJobInput && colleagueListItemJobInput.value) {
                    colleagueListItem.jobTitle = colleagueListItemJobInput.value;
                }
                if (colleagueListItemDesInput && colleagueListItemDesInput.value) {
                    colleagueListItem.description = colleagueListItemDesInput.value;
                }
                if (colleagueListItemEmailInput && colleagueListItemEmailInput.value) {
                    colleagueListItem.email = colleagueListItemEmailInput.value;
                }
                if (colleagueListItemTeleInput && colleagueListItemTeleInput.value) {
                    colleagueListItem.telephone = colleagueListItemTeleInput.value;
                }
                if (colleagueListItemUrlInput && colleagueListItemUrlInput.value) {
                    colleagueListItem.url = colleagueListItemUrlInput.value;
                }
                if (colleagueListItemImageInput && colleagueListItemImageInput.value) {
                    colleagueListItem.image = colleagueListItemImageInput.value;
                }
                if (colleagueListItemSameAsInput && colleagueListItemSameAsInput.value) {
                    const colleagueListItemSameAsValues = colleagueListItemSameAsInput.value.split(',').map(value => value.trim());
                    if (colleagueListItemSameAsValues.length > 0) {
                        colleagueListItem.sameAs = colleagueListItemSameAsValues;
                    }
                }

                colleagueList.push(colleagueListItem);
            }

            schemaData.colleague = colleagueList;
            }

            // Generate the JSON-LD schema snippet
            const schemaSnippet = JSON.stringify(schemaData, null, 2);

            // Update the schema snippet output
            const schemaSnippetElement = document.getElementById('schemaSnippet');
            schemaSnippetElement.textContent = schemaSnippet;


        }

        // Function to handle the "numberOfItems" input change event
        function handleNumberOfItemsChange() {
        const colleagueItemsInput = document.getElementById('colleagueItemsInput');
        const numberOfItems = parseInt(colleagueItemsInput.value, 10);
        const itemListInputsContainer = document.getElementById('itemListInputs');

        // Clear the existing itemListInputs
        itemListInputsContainer.innerHTML = '';

        // Generate the input fields for each colleagueListItem
        for (let i = 1; i <= numberOfItems; i++) {
            const colleagueListItemInputs = document.createElement('div');
            colleagueListItemInputs.classList.add('large-list-inputs');

            const colleagueListItemTitle = document.createElement('h3');
            colleagueListItemTitle.textContent = `Person ${i}`;

            const colleagueListItemNameLabel = createLabel(`colleagueListItemNameInput_${i}`, 'Colleague Name');
            const colleagueListItemNameInput = createInputField(`colleagueListItemNameInput_${i}`, 'text', 'Enter colleague name');
            const colleagueListItemJobLabel = createLabel(`colleagueListItemJobInput_${i}`, 'Job Title');
            const colleagueListItemJobInput = createInputField(`colleagueListItemJobInput_${i}`, 'text', 'Enter the colleague job title');
            const colleagueListItemDesLabel = createLabel(`colleagueListItemDesInput_${i}`, 'Description');
            const colleagueListItemDesInput = createTextareaField(`colleagueListItemDesInput_${i}`, 'Enter the colleague description');
            const colleagueListItemEmailLabel = createLabel(`colleagueListItemEmailInput_${i}`, 'Email');
            const colleagueListItemEmailInput = createInputField(`colleagueListItemEmailInput_${i}`,'text', 'Enter the email address');
            const colleagueListItemTeleLabel = createLabel(`colleagueListItemTeleInput_${i}`, 'Telephone');
            const colleagueListItemTeleInput = createInputField(`colleagueListItemTeleInput_${i}`,'text', 'Enter the telephone number');
            const colleagueListItemUrlLabel = createLabel(`colleagueListItemUrlInput_${i}`, 'URL');
            const colleagueListItemUrlInput = createInputField(`colleagueListItemUrlInput_${i}`,'text', 'Enter the person URL');
            const colleagueListItemImageLabel = createLabel(`colleagueListItemImageInput_${i}`, 'Image URL');
            const colleagueListItemImageInput = createInputField(`colleagueListItemImageInput_${i}`,'text', 'Enter the person image URL');
            const colleagueListItemSameAsLabel = createLabel(`colleagueListItemSameAsInput_${i}`, 'SameAs Links');
            const colleagueListItemSameAsInput = createInputField(`colleagueListItemSameAsInput_${i}`,'text', 'Enter the sameAs links separated by commas');

            colleagueListItemInputs.appendChild(colleagueListItemTitle);
            colleagueListItemInputs.appendChild(colleagueListItemNameLabel);
            colleagueListItemInputs.appendChild(colleagueListItemNameInput);
            colleagueListItemInputs.appendChild(colleagueListItemJobLabel);
            colleagueListItemInputs.appendChild(colleagueListItemJobInput);
            colleagueListItemInputs.appendChild(colleagueListItemDesLabel);
            colleagueListItemInputs.appendChild(colleagueListItemDesInput);
            colleagueListItemInputs.appendChild(colleagueListItemEmailLabel);
            colleagueListItemInputs.appendChild(colleagueListItemEmailInput);
            colleagueListItemInputs.appendChild(colleagueListItemTeleLabel);
            colleagueListItemInputs.appendChild(colleagueListItemTeleInput);
            colleagueListItemInputs.appendChild(colleagueListItemUrlLabel);
            colleagueListItemInputs.appendChild(colleagueListItemUrlInput);
            colleagueListItemInputs.appendChild(colleagueListItemImageLabel);
            colleagueListItemInputs.appendChild(colleagueListItemImageInput);
            colleagueListItemInputs.appendChild(colleagueListItemSameAsLabel);
            colleagueListItemInputs.appendChild(colleagueListItemSameAsInput);

            itemListInputsContainer.appendChild(colleagueListItemInputs);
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
        const colleagueItemsInput = document.getElementById('colleagueItemsInput');
        colleagueItemsInput.addEventListener('change', handleNumberOfItemsChange);
    </script>
</body>
</html>
