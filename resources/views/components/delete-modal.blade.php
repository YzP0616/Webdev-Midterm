<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="deleteConfirmForm" method="POST" action="">
                @csrf
                <input type="hidden" name="_method" id="deleteConfirmMethod" value="DELETE">

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold" id="deleteConfirmModalLabel">Confirm delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body text-muted" id="deleteConfirmMessage">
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
        const titleEl = document.getElementById('deleteConfirmModalLabel');
        const messageEl = document.getElementById('deleteConfirmMessage');
        const submitBtn = document.getElementById('deleteConfirmSubmit');

        form.action = trigger.getAttribute('data-action') || '';
        methodInput.value = trigger.getAttribute('data-method') || 'DELETE';
        titleEl.textContent = trigger.getAttribute('data-title') || 'Confirm delete';
        messageEl.textContent = trigger.getAttribute('data-message') || 'Are you sure you want to proceed?';
        submitBtn.textContent = trigger.getAttribute('data-button-label') || 'Delete';
    });
});
</script>
@endonce
