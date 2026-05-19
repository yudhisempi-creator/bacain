/**
 * Preview Image before upload
 */
function previewImage(event) {
    const input = event.target;
    const reader = new FileReader();
    
    reader.onload = function() {
        const previewImage = document.getElementById('preview-image');
        const previewContainer = document.getElementById('preview-container');
        
        previewImage.src = reader.result;
        previewContainer.classList.remove('hidden');
    };
    
    if (input.files && input.files[0]) {
        reader.readAsDataURL(input.files[0]);
    }
}

/**
 * Auto-hide success messages after 5 seconds
 */
document.addEventListener('DOMContentLoaded', function() {
    const successMessage = document.querySelector('.bg-green-900\\/20');
    if (successMessage) {
        setTimeout(() => {
            successMessage.style.opacity = '0';
            successMessage.style.transition = 'opacity 1s ease-out';
            setTimeout(() => {
                successMessage.remove();
            }, 1000);
        }, 5000);
    }
});
