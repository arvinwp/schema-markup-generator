<?php
$assetPath = '../';
$pageTitle = 'ProfessionalService Schema Generator | ArvinWP';
$toolTitle = 'ProfessionalService Schema Generator';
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
                    <label for="idInput">ID:</label>
                    <input type="id" id="idInput" placeholder="Enter the ID URL">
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
                <div>
                    <label for="foundingDateInput">Year Est.:</label>
                    <input id="foundingDateInput" placeholder="Enter the business founded year"></input>
                </div>
                <div>
                    <label for="keywordsInput">Keywords:</label>
                    <textarea id="keywordsInput" placeholder="Enter the business primary keywords"></textarea>
                </div>
                <div>
                    <label for="priceRangeInput">Price Range:</label>
                    <input type="text" id="priceRangeInput" value="$$$$" placeholder="Enter the price range">
                </div>
                <div>
                    <label for="openingHoursInput">Opening Hours:</label>
                    <input type="text" id="openingHoursInput" value="Mo-Fr 9:00-17:00, Sa 10:00-16:00" placeholder="Enter the opening hours">
                </div>
                <div>
                    <label for="paymentAcceptedInputInput">Payment Accepted:</label>
                    <input type="text" id="paymentAcceptedInputInput" value="Visa, Master Card, Discover, Amex, ApplePay" placeholder="Enter the accepted payments (visa, mastercard, etc...)">
                </div>
                <div>
                    <label for="currenciesAcceptedInputInput">Currencies Accepted:</label>
                    <input type="text" id="currenciesAcceptedInputInput" value ="USD" placeholder="Enter the currencies accepted (USD, AUD, etc...)">
                </div>
                <div>
                    <label for="hasMapInput">Has Map:</label>
                    <input type="url" id="hasMapInput" placeholder="Enter the google map URL">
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
                <h5>- - - - - Geo Coordinates - - - - -</h5>
                <div>
                    <label for="latitudeInput">Latitude:</label>
                    <input type="text" id="latitudeInput" placeholder="Enter the geo-latitude">
                </div>
                <div>
                    <label for="longitudeInput">Longitude:</label>
                    <input type="text" id="longitudeInput" placeholder="Enter the geo-longitude">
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
                <h5>- - - - - Aggregate Rating - - - - -</h5>
                <div>
                    <label for="ratingValueInput">Rating Value:</label>
                    <input type="text" id="ratingValueInput" placeholder="Enter the rating value">
                </div>
                <div>
                    <label for="bestRatingInput">Best Rating:</label>
                    <input type="text" id="bestRatingInput" placeholder="Enter the best rating">
                </div>
                <div>
                    <label for="reviewCountInput">Review Count:</label>
                    <input type="text" id="reviewCountInput" placeholder="Enter the review count">
                </div>
                <div>
                    <label for="itemNameInput">Name:</label>
                    <input type="text" id="itemNameInput" placeholder="Enter the business name">
                </div>
                <div>
                    <label for="itemLogoInput">Logo:</label>
                    <input type="url" id="itemLogoInput" placeholder="Enter the business logo URL">
                </div>
                <!-- Add other input fields for LocalBusiness schema properties here -->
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
        // Function to generate the LocalBusiness schema snippet
        function generateLocalBusinessSnippet() {
            const nameInput = document.getElementById('nameInput');
            const legalNameInput = document.getElementById('legalNameInput');
            const idInput = document.getElementById('idInput');
            const urlInput = document.getElementById('urlInput');
            const logoInput = document.getElementById('logoInput');
            const imageInput = document.getElementById('imageInput');
            const descriptionInput = document.getElementById('descriptionInput');
            const telephoneInput = document.getElementById('telephoneInput');
            const emailInput = document.getElementById('emailInput');
            const sameAsInput = document.getElementById('sameAsInput');
            const foundingDateInput = document.getElementById('foundingDateInput');
            const keywordsInput = document.getElementById('keywordsInput');
            const priceRangeInput = document.getElementById('priceRangeInput');
            const openingHoursInput = document.getElementById('openingHoursInput');
            const paymentAcceptedInputInput = document.getElementById('paymentAcceptedInputInput');
            const currenciesAcceptedInputInput = document.getElementById('currenciesAcceptedInputInput');
            const hasMapInput = document.getElementById('hasMapInput');
            const addressCountryInput = document.getElementById('addressCountryInput');
            const streetAddressInput = document.getElementById('streetAddressInput');
            const addressLocalityInput = document.getElementById('addressLocalityInput');
            const addressRegionInput = document.getElementById('addressRegionInput');
            const postalCodeInput = document.getElementById('postalCodeInput');
            const latitudeInput = document.getElementById('latitudeInput');
            const longitudeInput = document.getElementById('longitudeInput');
            const contactTypeInput = document.getElementById('contactTypeInput');
            const contactTelephoneInput = document.getElementById('contactTelephoneInput');
            const contactEmailInput = document.getElementById('contactEmailInput');
            const areaServedInput = document.getElementById('areaServedInput');
            const availableLanguageInput = document.getElementById('availableLanguageInput');
            const ratingValueInput = document.getElementById('ratingValueInput');
            const bestRatingInput = document.getElementById('bestRatingInput');
            const reviewCountInput = document.getElementById('reviewCountInput');
            const itemNameInput = document.getElementById('itemNameInput');
            const itemLogoInput = document.getElementById('itemLogoInput');
            
            // Create an empty object to store the schema properties
            const schemaData = {
                "@context": "https://schema.org",
                "@type": "ProfessionalService"
            };

            // Check if each input field has a value and add it to the schemaData object
            if (nameInput.value) {
                schemaData.name = nameInput.value;
            }
            if (legalNameInput.value) {
                schemaData.legalName = legalNameInput.value;
            }
            if (idInput.value) {
                schemaData.id = idInput.value;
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
            if (foundingDateInput.value) {
                schemaData.foundingDate = foundingDateInput.value;
            }
            if (keywordsInput.value) {
                schemaData.keywords = keywordsInput.value;
            }
            if (priceRangeInput.value) {
                schemaData.priceRange = priceRangeInput.value;
            }
            if (openingHoursInput.value) {
                schemaData.openingHours = openingHoursInput.value;
            }
            if (paymentAcceptedInputInput.value) {
                schemaData.paymentAccepted = paymentAcceptedInputInput.value;
            }
            if (currenciesAcceptedInputInput.value) {
                schemaData.currenciesAccepted = currenciesAcceptedInputInput.value;
            }
            if (hasMapInput.value) {
                schemaData.hasMap = hasMapInput.value;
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
            if (latitudeInput.value) {
                schemaData.geo = {
                    "@type": "GeoCoordinates",
                    "latitude": latitudeInput.value
                };
            }
            if (longitudeInput.value) {
                schemaData.geo.longitude = longitudeInput.value;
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
            if (ratingValueInput.value) {
                schemaData.aggregateRating = {
                    "@type": "AggregateRating",
                    "ratingValue": ratingValueInput.value
                };
            }
            if (bestRatingInput.value) {
                schemaData.aggregateRating.bestRating = bestRatingInput.value;
            }
            if (reviewCountInput.value) {
                schemaData.aggregateRating.reviewCount = reviewCountInput.value;
            }
            if (itemNameInput.value) {
                schemaData.aggregateRating.itemReviewed = {
                    "@type": "Organization",
                    "name": itemNameInput.value
                };
            }
            if (itemLogoInput.value) {
                schemaData.aggregateRating.itemReviewed.logo = itemLogoInput.value;
            }
            // Add other LocalBusiness schema properties based on the input fields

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
            generateLocalBusinessSnippet();
        }

        // Add event listeners to the input fields for instant dynamic output
        const inputFields = document.querySelectorAll('input, textarea');
        inputFields.forEach((input) => {
            input.addEventListener('input', updateSchemaSnippet);
        });
    </script>
</body>
</html>
