<?php
$assetPath = '../';
$pageTitle = 'FAQPage Schema Generator | ArvinWP';
$toolTitle = 'FAQPage Schema Generator';
$backLink  = '../index.php';
$backText  = 'Back to Schema Types';
include '../header.php';
?>

<main>
        <div class="body-section">
            <div class="left-column">
                <h2>Schema Input</h2>
                <div>
                    <label for="questionInput">Question:</label>
                    <input type="text" id="questionInput" placeholder="Enter the question">
                </div>
                <div>
                    <label for="answerInput">Answer:</label>
                    <textarea id="answerInput" placeholder="Enter the answer"></textarea>
                </div>
                <div>
                    <button class="faq-add-btn" id="addButton">Add</button>
                    <button class="faq-remove-btn" id="removeButton">Remove</button>
                </div>
                <div>
                    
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
        // Function to generate the FAQPage schema snippet
        function generateFAQPageSnippet() {
            const faqItems = document.getElementsByClassName('faq-item');
            const faqList = [];

            for (let i = 0; i < faqItems.length; i++) {
                const questionElement = faqItems[i].querySelector('.faq-question');
                const answerElement = faqItems[i].querySelector('.faq-answer');
                const questionValue = questionElement.textContent.trim();
                const answerValue = answerElement.textContent.trim();

                if (questionValue && answerValue) {
                    const faq = {
                        "@type": "Question",
                        "name": questionValue,
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": answerValue
                        }
                    };

                    faqList.push(faq);
                }
            }

            const schemaData = {
                "@context": "https://schema.org",
                "@type": "FAQPage",
                "mainEntity": faqList
            };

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

        // Add event listener to the input fields for instant dynamic output
        const inputFields = document.querySelectorAll('input, textarea');
        inputFields.forEach((input) => {
            input.addEventListener('input', generateFAQPageSnippet);
        });

        // Add event listener to the add button
        const addButton = document.getElementById('addButton');
        addButton.addEventListener('click', () => {
            addQuestion();
        });

        // Add event listener to the remove button
        const removeButton = document.getElementById('removeButton');
        removeButton.addEventListener('click', () => {
            removeQuestion();
        });

        // Function to add a new question and answer to the FAQPage
        function addQuestion() {
            const questionInput = document.getElementById('questionInput');
            const answerInput = document.getElementById('answerInput');
            const questionValue = questionInput.value.trim();
            const answerValue = answerInput.value.trim();

            // Skip if both question and answer fields are empty
            if (!questionValue && !answerValue) {
                return;
            }

            const faq = document.createElement('div');
            faq.classList.add('faq-item');
            faq.innerHTML = `
                <div class="faq-question" style="display:none;">${questionValue}</div>
                <div class="faq-answer" style="display:none;">${answerValue}</div>
            `;

            const faqContainer = document.querySelector('.left-column');
            faqContainer.appendChild(faq);

            // Clear the question and answer fields
            questionInput.value = '';
            answerInput.value = '';

            // Update the schema snippet
            generateFAQPageSnippet();
        }

        // Function to remove the last question and answer from the FAQPage
        function removeQuestion() {
            const faqContainer = document.querySelector('.left-column');
            const faqItems = faqContainer.getElementsByClassName('faq-item');
            const lastItem = faqItems[faqItems.length - 1];
            if (lastItem) {
                faqContainer.removeChild(lastItem);
            }

            // Update the schema snippet
            generateFAQPageSnippet();
        }
    </script>
</body>
</html>
