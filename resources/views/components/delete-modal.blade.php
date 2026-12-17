<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="deleteConfirmForm" method="POST" action="">
                @csrf
                <input type="hidden" name="_method" id="deleteConfirmMethod" value="DELETE">
                <div id="deleteConfirmBulkInputs"></div>

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold" id="deleteConfirmModalLabel">Confirm delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body text-body-secondary" id="deleteConfirmMessage">
                    Are you sure you want to delete this item?
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" id="deleteConfirmSubmit">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

@once
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('deleteConfirmModal');
    if (!modalEl) return;

    modalEl.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        if (!trigger) return;

        const form = document.getElementById('deleteConfirmForm');
        const methodInput = document.getElementById('deleteConfirmMethod');
        const bulkInputs = document.getElementById('deleteConfirmBulkInputs');
        const titleEl = document.getElementById('deleteConfirmModalLabel');
        const messageEl = document.getElementById('deleteConfirmMessage');
        const submitBtn = document.getElementById('deleteConfirmSubmit');

        bulkInputs.innerHTML = '';

        const bulkSelector = trigger.getAttribute('data-bulk-selector');
        const itemLabel = trigger.getAttribute('data-bulk-label') || 'records';

        form.action = trigger.getAttribute('data-action') || '';
        methodInput.value = trigger.getAttribute('data-method') || 'DELETE';
        submitBtn.textContent = trigger.getAttribute('data-button-label') || 'Delete';

        if (bulkSelector) {
            const checked = Array.from(document.querySelectorAll(bulkSelector + ':checked'));
            checked.forEach((checkbox) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = checkbox.value;
                bulkInputs.appendChild(input);
            });

            const count = checked.length;
            const noun = count === 1 ? itemLabel.replace(/s$/, '') : itemLabel;
            titleEl.textContent = trigger.getAttribute('data-title') || `Delete ${count} ${noun}?`;
            messageEl.textContent = `${count} ${noun} will be moved to Trash and can be restored.`;
        } else {
            titleEl.textContent = trigger.getAttribute('data-title') || 'Confirm delete';
            messageEl.textContent = trigger.getAttribute('data-message') || 'Are you sure you want to proceed?';
        }
    });
});
</script>
@endonce
