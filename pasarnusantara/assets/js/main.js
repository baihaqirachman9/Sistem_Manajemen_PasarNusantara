// main.js - delete confirmation modal behavior
document.addEventListener('DOMContentLoaded', function () {
  var deleteButtons = document.querySelectorAll('.btn-delete');
  var modal = document.getElementById('confirmDeleteModal');
  var deleteIdInput = document.getElementById('delete-id');
  var modalBodyText = document.getElementById('modal-body-text');
  var bsModal = null;

  if (modal) {
    bsModal = new bootstrap.Modal(modal);
  }

  deleteButtons.forEach(function(btn) {
    btn.addEventListener('click', function() {
      var id = this.getAttribute('data-id');
      var name = this.getAttribute('data-name');
      deleteIdInput.value = id;
      modalBodyText.textContent = 'Apakah Anda yakin ingin menghapus produk "' + name + '" (ID: ' + id + ')?';
      if (bsModal) bsModal.show();
    });
  });
});
