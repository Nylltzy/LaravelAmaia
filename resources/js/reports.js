document.addEventListener('DOMContentLoaded', () => {
  const towerSelect = document.getElementById('uploadTowerSelect');
  const unitSelect = document.getElementById('uploadUnitSelect');
  const residentTypeSelect = document.getElementById('uploadRole');
  const residentNameInput = document.getElementById('uploadName');

  const fetchResidentName = async () => {
    const tower = towerSelect.value;
    const unit = unitSelect.value;
    const residentType = residentTypeSelect.value;

    if (tower && unit && residentType) {
      try {
        const response = await fetch(`/api/residents?tower=${tower}&unit=${unit}&type=${residentType}`);
        const data = await response.json();

        if (data && data.name) {
          residentNameInput.value = data.name;
        } else {
          residentNameInput.value = '';
        }
      } catch (error) {
        console.error('Error fetching resident name:', error);
        residentNameInput.value = '';
      }
    } else {
      residentNameInput.value = '';
    }
  };

  towerSelect.addEventListener('change', fetchResidentName);
  unitSelect.addEventListener('change', fetchResidentName);
  residentTypeSelect.addEventListener('change', fetchResidentName);
});