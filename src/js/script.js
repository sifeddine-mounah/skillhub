const dialog = document.getElementById('formationDialog');
const form = document.getElementById('formationForm');

const dialogTitle = document.getElementById('dialogTitle');
const saveButton = form.querySelector('button[type="submit"]');

document.getElementById('openDialog').addEventListener('click', () => {
    form.reset();
    dialogTitle.textContent = 'Ajouter une formation';
    saveButton.textContent = 'Enregistrer la formation';
    dialog.showModal();
});

document.getElementById('closeDialog').addEventListener('click', () => {
    dialog.close();
});

document.getElementById('cancelDialog').addEventListener('click', () => {
    dialog.close();
});
