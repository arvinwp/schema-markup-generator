// Shared navigation script — used on every page via footer.php
// Handles the "Schema Type" dropdown + "Go" button.
//
// window.SCHEMA_TOOL_BASE is set by header.php:
//   "" on index.php (tool root)
//   "../" on any page inside schema-types/

function handleGoButtonClick() {
    const schemaTypeSelect = document.getElementById('schemaTypeSelect');
    const selectedSchemaType = schemaTypeSelect.value;

    if (selectedSchemaType === 'Select Schema Type') {
        alert('Please select a schema type');
        return;
    }

    const base = typeof window.SCHEMA_TOOL_BASE !== 'undefined' ? window.SCHEMA_TOOL_BASE : '';
    const isInsideSchemaTypesFolder = base !== '';

    let schemaTypePagePath;
    if (isInsideSchemaTypesFolder) {
        // Already inside schema-types/, base is "../" so just swap the filename
        schemaTypePagePath = base + selectedSchemaType + '.php';
    } else {
        // On the root index.php, go into schema-types/
        schemaTypePagePath = 'schema-types/' + selectedSchemaType + '.php';
    }

    window.location.href = schemaTypePagePath;
}

const goButton = document.getElementById('goButton');
if (goButton) {
    goButton.addEventListener('click', handleGoButtonClick);
}
