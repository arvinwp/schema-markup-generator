<?php
$assetPath = '../';
$pageTitle = 'Organization Schema Generator | ArvinWP';
$toolTitle = 'Organization Schema Generator';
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
                    <input type="text" id="nameInput" placeholder="Enter the business name">
                </div>
                <div>
                    <label for="legalNameInput">Legal Name:</label>
                    <input type="text" id="legalNameInput" placeholder="Enter the legal business name">
                </div>
                <div>
                    <label for="urlInput">URL:</label>
                    <input type="url" id="urlInput" placeholder="Enter the homepage URL">
                </div>
                <div>
                    <label for="logoInput">Logo:</label>
                    <input type="url" id="logoInput" placeholder="Enter the business logo URL">
                </div>
                <div>
                    <label for="imageInput">Image:</label>
                    <input type="url" id="imageInput" placeholder="Enter the image URL">
                </div>
                <div>
                    <label for="descriptionInput">Description:</label>
                    <textarea id="descriptionInput" placeholder="Enter the business description"></textarea>
                </div>
                <div>
                    <label for="telephoneInput">Telephone:</label>
                    <input type="tel" id="telephoneInput" placeholder="Enter the business telephone number">
                </div>
                <div>
                    <label for="emailInput">Email:</label>
                    <input type="email" id="emailInput" placeholder="Enter the business email address">
                </div>
                <div>
                    <label for="sameAsInput">Same As:</label>
                    <input type="text" id="sameAsInput" placeholder="Enter sameAs links separated by commas">
                </div>
                <h5>- - - - - Address Details - - - - -</h5>
                <div>
                    <label for="addressCountryInput">Address Country:</label>
                    <input type="text" id="addressCountryInput" placeholder="Enter the address country">
                </div>
                <div>
                    <label for="streetAddressInput">Street Address:</label>
                    <input type="text" id="streetAddressInput" placeholder="Enter the street address">
                </div>
                <div>
                    <label for="addressLocalityInput">Address Locality:</label>
                    <input type="text" id="addressLocalityInput" placeholder="Enter the address locality">
                </div>
                <div>
                    <label for="addressRegionInput">Address Region:</label>
                    <input type="text" id="addressRegionInput" placeholder="Enter the address region">
                </div>
                <div>
                    <label for="postalCodeInput">Postal Code:</label>
                    <input type="text" id="postalCodeInput" placeholder="Enter the postal code">
                </div>
                <h5>- - - - - Contact Point - - - - -</h5>
                <div>
                    <label for="contactTypeInput">Contact Type:</label>
                    <input type="text" id="contactTypeInput" placeholder="Enter the contact type">
                </div>
                <div>
                    <label for="contactTelephoneInput">Telephone:</label>
                    <input type="tel" id="contactTelephoneInput" placeholder="Enter the business telephone number">
                </div>
                <div>
                    <label for="contactEmailInput">Email:</label>
                    <input type="email" id="contactEmailInput" placeholder="Enter the business email address">
                </div>
                <div>
                    <label for="areaServedInput">Area Served:</label>
                    <input type="text" id="areaServedInput" placeholder="Enter the area served">
                </div>
                <div>
                    <label for="availableLanguageInput">Available Language:</label>
                    <input type="text" id="availableLanguageInput" placeholder="Enter the available languages">
                </div>
                <!-- Add other input fields for Organization schema properties here -->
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
        // Function to generate the Organization schema snippet
        function generateOrganizationSnippet() {
            const nameInput = document.getElementById('nameInput');
            const legalNameInput = document.getElementById('legalNameInput');
            const urlInput = document.getElementById('urlInput');
            const logoInput = document.getElementById('logoInput');
            const imageInput = document.getElementById('imageInput');
            const descriptionInput = document.getElementById('descriptionInput');
            const telephoneInput = document.getElementById('telephoneInput');
            const emailInput = document.getElementById('emailInput');
            const sameAsInput = document.getElementById('sameAsInput');
            const addressCountryInput = document.getElementById('addressCountryInput');
            const streetAddressInput = document.getElementById('streetAddressInput');
            const addressLocalityInput = document.getElementById('addressLocalityInput');
            const addressRegionInput = document.getElementById('addressRegionInput');
            const postalCodeInput = document.getElementById('postalCodeInput');
            const contactTypeInput = document.getElementById('contactTypeInput');
            const contactTelephoneInput = document.getElementById('contactTelephoneInput');
            const contactEmailInput = document.getElementById('contactEmailInput');
            const areaServedInput = document.getElementById('areaServedInput');
            const availableLanguageInput = document.getElementById('availableLanguageInput');
            
            // Create an empty object to store the schema properties
            const schemaData = {
                "@context": "https://schema.org",
                "@type": "Organization"
            };

            // Check if each input field has a value and add it to the schemaData object
            if (nameInput.value) {
                schemaData.name = nameInput.value;
            }
            if (legalNameInput.value) {
                schemaData.legalName = legalNameInput.value;
            }
            if (urlInput.value) {
                schemaData.url = urlInput.value;
            }
            if (logoInput.value) {
                schemaData.logo = logoInput.value;
            }
            if (imageInput.value) {
                schemaData.image = imageInput.value;
            }
            if (descriptionInput.value) {
                schemaData.description = descriptionInput.value;
            }
            if (telephoneInput.value) {
                schemaData.telephone = telephoneInput.value;
            }
            if (emailInput.value) {
                schemaData.email = emailInput.value;
            }
            if (sameAsInput.value) {
                const sameAsLinks = sameAsInput.value.split(',').map(link => link.trim());
                schemaData.sameAs = sameAsLinks.length > 1 ? sameAsLinks : sameAsLinks[0];
            }
            if (addressCountryInput.value) {
                schemaData.address = {
                    "@type": "PostalAddress",
                    "addressCountry": addressCountryInput.value
                };
            }
            if (streetAddressInput.value) {
                schemaData.address.streetAddress = streetAddressInput.value;
            }
            if (addressLocalityInput.value) {
                schemaData.address.addressLocality = addressLocalityInput.value;
            }
            if (addressRegionInput.value) {
                schemaData.address.addressRegion = addressRegionInput.value;
            }
            if (postalCodeInput.value) {
                schemaData.address.postalCode = postalCodeInput.value;
            }
            if (contactTypeInput.value) {
                schemaData.contactPoint = {
                    "@type": "ContactPoint",
                    "contactType": contactTypeInput.value
                };
            }
            if (contactTelephoneInput.value) {
                schemaData.contactPoint.telephone = contactTelephoneInput.value;
            }
            if (contactEmailInput.value) {
                schemaData.contactPoint.email = contactEmailInput.value;
            }
            if (areaServedInput.value) {
                schemaData.contactPoint.areaServed = areaServedInput.value;
            }
            if (availableLanguageInput.value) {
                schemaData.contactPoint.availableLanguage = availableLanguageInput.value;
            }
            // Add other Organization schema properties based on the input fields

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
            generateOrganizationSnippet();
        }

        // Add event listeners to the input fields for instant dynamic output
        const inputFields = document.querySelectorAll('input, textarea');
        inputFields.forEach((input) => {
            input.addEventListener('input', updateSchemaSnippet);
        });
    </script>
</body>
</html>
