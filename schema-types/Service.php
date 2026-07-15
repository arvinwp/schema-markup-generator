<?php
$assetPath = '../';
$pageTitle = 'Service Schema Generator | ArvinWP';
$toolTitle = 'Service Schema Generator';
$backLink  = '../index.php';
$backText  = 'Back to Schema Types';
include '../header.php';
?>

<main>
        <div class="body-section">
            <div class="left-column">
                <h2>Schema Input</h2>
                <div>
                    <label for="serviceNameInput">Name:</label>
                    <input type="text" id="serviceNameInput" placeholder="Enter the service name">
                </div>
                <div>
                    <label for="serviceTypeInput">Service Type:</label>
                    <input type="text" id="serviceTypeInput" placeholder="Enter the service type">
                </div>
                <div>
                    <label for="serviceDesInput">Description:</label>
                    <textarea id="serviceDesInput" placeholder="Enter the service description"></textarea>
                </div>
                <div>
                    <label for="serviceUrlInput">URL:</label>
                    <input type="url" id="serviceUrlInput" placeholder="Enter the service URL">
                </div>
                <div>
                    <label for="serviceImageInput">Image URL:</label>
                    <input type="url" id="serviceImageInput" placeholder="Enter the service image URL">
                </div>
                <h5>- - - - - Service Provider - - - - -</h5>
                <div>
                    <label for="serviceProviderInput">Provider Name:</label>
                    <input type="text" id="serviceProviderInput" placeholder="Enter the service provider name">
                </div>
                <h5>- - - - - Service Area - - - - -</h5>
                <div>
                    <label for="serviceAreaInput">Area Served:</label>
                    <input type="text" id="serviceAreaInput" placeholder="Enter the service area (state)">
                </div>
                <h5>- - - - - Number of Service Items - - - - -</h5>
                <div>
                    <label for="numberOfItemsInput">Number of Items:</label>
                    <input type="number" id="numberOfItemsInput" min="1" step="1" placeholder="Enter the number of service items">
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
        // Function to generate the Review schema snippet
        function generateServiceSnippet() {
            const serviceNameInput = document.getElementById('serviceNameInput');
            const serviceTypeInput = document.getElementById('serviceTypeInput');
            const serviceDesInput = document.getElementById('serviceDesInput');
            const serviceUrlInput = document.getElementById('serviceUrlInput');
            const serviceImageInput = document.getElementById('serviceImageInput');
            const serviceProviderInput = document.getElementById('serviceProviderInput');
            const serviceAreaInput = document.getElementById('serviceAreaInput');
            const numberOfItemsInput = document.getElementById('numberOfItemsInput');
            const itemListInputsContainer = document.getElementById('itemListInputs');

            const numberOfItems = parseInt(numberOfItemsInput.value, 10);

            // Create an empty object to store the schema properties
            const schemaData = {
                "@context": "https://schema.org",
                "@type": "Service"
            };

            // Check if each input field has a value and add it to the schemaData object
            if (serviceNameInput.value) {
                schemaData.name = serviceNameInput.value;
            }
            if (serviceTypeInput.value) {
                schemaData.serviceType = serviceTypeInput.value;
            }
            if (serviceDesInput.value) {
                schemaData.description = serviceDesInput.value;
            }
            if (serviceUrlInput.value) {
                schemaData.url = serviceUrlInput.value;
            }
            if (serviceImageInput.value) {
                schemaData.image = serviceImageInput.value;
            }
            if (serviceProviderInput.value) {
                schemaData.provider = {
                    "@type": "Organization",
                    "name": serviceProviderInput.value
                };
            }
            if (serviceAreaInput.value) {
                schemaData.areaServed = {
                    "@type": "State",
                    "name": serviceAreaInput.value
                };
            }

            // Generate the itemListElement array
            if (numberOfItems > 0) {
            const itemListElement = [];
            for (let i = 1; i <= numberOfItems; i++) {
                const listItem = {
                    "@type": "Offer",
                    "itemOffered": {
                        "@type": "Service"
                    }
                };

                const listItemServiceNameInput = document.getElementById(`listItemServiceNameInput_${i}`);
                const listItemServiceDesInput = document.getElementById(`listItemServiceDesInput_${i}`);
                const listItemServiceUrlInput = document.getElementById(`listItemServiceUrlInput_${i}`);
                const listItemServiceImageInput = document.getElementById(`listItemServiceImageInput_${i}`);
                
                if (listItemServiceNameInput && listItemServiceNameInput.value) {
                    listItem.itemOffered.name = listItemServiceNameInput.value;
                }
                if (listItemServiceDesInput && listItemServiceDesInput.value) {
                    listItem.itemOffered.description = listItemServiceDesInput.value;
                }
                if (listItemServiceUrlInput && listItemServiceUrlInput.value) {
                    listItem.itemOffered.url = listItemServiceUrlInput.value;
                }
                if (listItemServiceImageInput && listItemServiceImageInput.value) {
                    listItem.itemOffered.image = listItemServiceImageInput.value;
                }

                itemListElement.push(listItem);
            }

            schemaData.hasOfferCatalog = {
                "@type": "OfferCatalog",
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
                listItemInputs.classList.add('large-list-inputs');

                const listItemTitle = document.createElement('h3');
                listItemTitle.textContent = `Service Item ${i}`;

                const listItemServiceNameLabel = createLabel(`listItemServiceNameInput_${i}`, 'Service Name');
                const listItemServiceNameInput = createInputField(`listItemServiceNameInput_${i}`, 'text', 'Enter the service name');
                const listItemServiceDesLabel = createLabel(`listItemServiceDesInput_${i}`, 'Description');
                const listItemServiceDesInput = createTextareaField(`listItemServiceDesInput_${i}`, 'Enter the description');
                const listItemServiceUrlLabel = createLabel(`listItemServiceUrlInput_${i}`, 'URL');
                const listItemServiceUrlInput = createInputField(`listItemServiceUrlInput_${i}`, 'text', 'Enter the service URL');
                const listItemServiceImageLabel = createLabel(`listItemServiceImageInput_${i}`, 'Image URL');
                const listItemServiceImageInput = createInputField(`listItemServiceImageInput_${i}`, 'text', 'Enter the service image URL');
                
                listItemInputs.appendChild(listItemTitle);
                listItemInputs.appendChild(listItemServiceNameLabel);
                listItemInputs.appendChild(listItemServiceNameInput);
                listItemInputs.appendChild(listItemServiceDesLabel);
                listItemInputs.appendChild(listItemServiceDesInput);
                listItemInputs.appendChild(listItemServiceUrlLabel);
                listItemInputs.appendChild(listItemServiceUrlInput);
                listItemInputs.appendChild(listItemServiceImageLabel);
                listItemInputs.appendChild(listItemServiceImageInput);

                itemListInputsContainer.appendChild(listItemInputs);
            }

            generateServiceSnippet();
        }

        // Utility function to create an input field
        function createInputField(id, type, placeholder) {
        const inputField = document.createElement('input');
        inputField.id = id;
        inputField.type = type;
        inputField.placeholder = placeholder;
        inputField.addEventListener('input', generateServiceSnippet);
        return inputField;
        }

        // Utility function to create a textarea field
        function createTextareaField(id, placeholder) {
        const textareaField = document.createElement('textarea');
        textareaField.id = id;
        textareaField.placeholder = placeholder;
        textareaField.addEventListener('input', generateServiceSnippet);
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
            input.addEventListener('input', generateServiceSnippet);
        });

        // Add event listener to the "numberOfItems" input
        const numberOfItemsInput = document.getElementById('numberOfItemsInput');
        numberOfItemsInput.addEventListener('change', handleNumberOfItemsChange);
    </script>
</body>
</html>
