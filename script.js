// Function to handle the "Go" button click
function handleGoButtonClick() {
    const schemaTypeSelect = document.getElementById('schemaTypeSelect');
    const selectedSchemaType = schemaTypeSelect.value;
  
    // Check if a schema type is selected
    if (selectedSchemaType === 'Select Schema Type') {
      alert('Please select a schema type');
      return;
    }
  
    // Get the current URL path
    const currentPath = window.location.pathname;
  
    // Check if the current file is already inside the 'Schema Types' folder
    const isInsideSchemaTypesFolder = currentPath.toLowerCase().includes('/schema%20types/');
  
    // Construct the relative path to the schema type page
    let schemaTypePagePath;
    if (isInsideSchemaTypesFolder) {
      // If already inside 'Schema Types' folder, only update the file name
      schemaTypePagePath = currentPath.substring(0, currentPath.lastIndexOf('/') + 1) + selectedSchemaType + '.html';
    } else {
      // If in the root folder, construct the full path to the 'Schema Types' folder
      const rootFolder = currentPath.substring(0, currentPath.lastIndexOf('/'));
      schemaTypePagePath = `${rootFolder}/Schema%20Types/${selectedSchemaType}.html`;
    }
  
    // Redirect to the corresponding schema type page
    window.location.href = schemaTypePagePath;
  }
  
  // Add event listener to the "Go" button
  document.getElementById('goButton').addEventListener('click', handleGoButtonClick);
  