<dialog id="global-confirmation-modal" class="backdrop:bg-black/50 backdrop:backdrop-blur-sm bg-white p-0 rounded-lg shadow-xl w-full max-w-md m-auto open:flex flex-col border border-gray-200" style="display: none;">
    <div class="p-6">
        <h3 id="confirm-modal-title" class="text-lg font-bold text-[#111111] mb-2">Konfirmasi Tindakan</h3>
        <p id="confirm-modal-desc" class="text-sm text-[#737373] mb-6">Apakah kamu yakin ingin melanjutkan tindakan ini?</p>
        
        <div class="flex flex-col-reverse sm:flex-row justify-end gap-3">
            <button type="button" id="confirm-modal-cancel" class="btn btn--outline" style="min-width: 100px;">
                Batal
            </button>
            <button type="button" id="confirm-modal-confirm" class="btn btn--primary" style="min-width: 100px;">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</dialog>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dialog = document.getElementById('global-confirmation-modal');
        const titleEl = document.getElementById('confirm-modal-title');
        const descEl = document.getElementById('confirm-modal-desc');
        const btnCancel = document.getElementById('confirm-modal-cancel');
        const btnConfirm = document.getElementById('confirm-modal-confirm');
        
        let targetForm = null;
        let previousActiveElement = null;

        // Fix browser <dialog> styling when open
        // Alpine or Tailwind might fight the 'display' property of dialog, so we toggle it
        dialog.addEventListener('close', () => {
            dialog.style.display = 'none';
            if (previousActiveElement) {
                previousActiveElement.focus();
            }
        });

        window.openConfirmationModal = function (title, description, confirmText, formId, isDanger = false) {
            previousActiveElement = document.activeElement;
            titleEl.textContent = title;
            descEl.textContent = description;
            btnConfirm.textContent = confirmText;
            targetForm = document.getElementById(formId);
            
            if (isDanger) {
                // Keep monochrome but make it bolder
                btnConfirm.style.backgroundColor = '#111111';
                btnConfirm.style.color = '#FFFFFF';
                btnConfirm.style.fontWeight = '700';
            } else {
                btnConfirm.style.backgroundColor = '';
                btnConfirm.style.color = '';
                btnConfirm.style.fontWeight = '';
            }

            dialog.style.display = 'flex';
            dialog.showModal();
        };

        btnCancel.addEventListener('click', () => {
            dialog.close();
            targetForm = null;
        });

        // Close on backdrop click
        dialog.addEventListener('click', (e) => {
            const rect = dialog.getBoundingClientRect();
            const isInDialog = (rect.top <= e.clientY && e.clientY <= rect.top + rect.height &&
                rect.left <= e.clientX && e.clientX <= rect.left + rect.width);
            if (!isInDialog) {
                dialog.close();
                targetForm = null;
            }
        });

        btnConfirm.addEventListener('click', () => {
            if (targetForm) {
                // Prevent double submit
                btnConfirm.disabled = true;
                btnConfirm.style.opacity = '0.5';
                btnConfirm.textContent = 'Memproses...';
                targetForm.submit();
            }
        });
    });
</script>

<style>
    /* Native dialog reset for Tailwind */
    dialog::backdrop {
        background: rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(2px);
    }
</style>
