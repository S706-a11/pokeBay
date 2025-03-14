document.addEventListener('DOMContentLoaded', function () {
    // Review form enhancements
    setupReviewForm();

    // Initialize existing functionality
    initializeRatingStars();
    setupPreviewButton();
});

function setupReviewForm() {
    const reviewForm = document.querySelector('.review-form-container form');
    const textarea = document.querySelector('.review-textarea');

    if (!reviewForm || !textarea) return;

    // Character counter (without minimum requirement)
    const counterContainer = document.createElement('div');
    counterContainer.className = 'text-sm text-gray-400 mt-1 flex justify-between';
    counterContainer.innerHTML = `
        <span class="character-count">0 characters</span>
    `;
    textarea.parentNode.appendChild(counterContainer);

    const characterCount = counterContainer.querySelector('.character-count');

    // Update character count
    textarea.addEventListener('input', function () {
        const count = this.value.length;
        characterCount.textContent = count === 1 ? '1 character' : `${count} characters`;
    });

    // Auto-expanding textarea
    textarea.addEventListener('input', function () {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });

    // Form validation
    reviewForm.addEventListener('submit', function (e) {
        const rating = this.querySelector('input[name="rating"]:checked');
        const content = textarea.value.trim();

        if (!rating) {
            e.preventDefault();
            showFormError('Please select a rating');
            return;
        }

        // Show submission animation
        const submitBtn = this.querySelector('.review-submit-btn');
        submitBtn.innerHTML = `
            <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Submitting...
        `;
        submitBtn.disabled = true;
    });
}

function showFormError(message) {
    // Remove any existing error messages
    const existingError = document.querySelector('.review-form-error');
    if (existingError) existingError.remove();

    // Create error message
    const errorDiv = document.createElement('div');
    errorDiv.className = 'review-form-error bg-red-100 border-l-4 border-red-500 text-red-700 p-4 my-2 rounded';
    errorDiv.innerHTML = `
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm0-2a6 6 0 100-12 6 6 0 000 12zm0-9a1 1 0 011 1v3a1 1 0 11-2 0v-3a1 1 0 011-1zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
            </svg>
            ${message}
        </div>
    `;

    // Add error to form
    const form = document.querySelector('.review-form-container form');
    form.insertBefore(errorDiv, form.firstChild);

    // Animate error message
    errorDiv.style.animation = 'shake 0.5s ease';

    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        errorDiv.style.animation = 'fade-out 0.5s ease forwards';
        setTimeout(() => errorDiv.remove(), 500);
    }, 5000);
}

function initializeRatingStars() {
    const ratingContainer = document.querySelector('div.flex.items-center.space-x-1');
    if (!ratingContainer) return;

    // Add animation to rating stars
    const ratingOptions = ratingContainer.querySelectorAll('.rating-option');
    ratingOptions.forEach((option, index) => {
        // Add hover effect
        option.addEventListener('mouseover', () => {
            // Highlight current and previous stars
            for (let i = 0; i <= index; i++) {
                ratingOptions[i].classList.add('rating-hovered');
                // Add staggered animation
                ratingOptions[i].style.animationDelay = `${i * 0.05}s`;
            }
        });

        option.addEventListener('mouseout', () => {
            // Remove highlight
            ratingOptions.forEach(opt => opt.classList.remove('rating-hovered'));
        });

        // Add click animation
        option.addEventListener('click', () => {
            option.style.animation = 'rating-pop 0.3s ease';
            setTimeout(() => {
                option.style.animation = '';
            }, 300);
        });
    });
}

function setupPreviewButton() {
    const previewButton = document.getElementById('preview-button');
    const previewContainer = document.querySelector('.review-preview');

    if (!previewButton || !previewContainer) return;

    // Enhance preview button
    previewButton.addEventListener('click', function () {
        // Only show preview if content exists
        const content = document.querySelector('textarea[name="content"]').value.trim();
        const rating = document.querySelector('input[name="rating"]:checked');

        if (!content) {
            showFormError('Please write a review before previewing');
            return;
        }

        if (!rating) {
            showFormError('Please select a rating before previewing');
            return;
        }

        // Update preview content
        const previewContent = previewContainer.querySelector('.preview-content');

        // Convert line breaks to <br> tags
        const formattedContent = content.replace(/\n/g, '<br>');

        previewContent.innerHTML = `
            <div class="flex items-center gap-2 mb-2">
                <span class="bg-yellow-500 text-gray-900 font-bold px-3 py-1 rounded-lg">${rating.value}/10</span>
                <span class="text-gray-300 font-medium">Preview</span>
            </div>
            <div class="preview-text">${formattedContent}</div>
        `;

        // Show preview container with enhanced animation
        previewContainer.classList.remove('hidden');
        previewContainer.style.animation = 'fade-in-scale 0.3s ease forwards';

        // Add edit and close buttons
        const actionButtons = document.createElement('div');
        actionButtons.className = 'flex justify-end mt-4 gap-2';
        actionButtons.innerHTML = `
            <button type="button" class="edit-preview-btn bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                Edit
            </button>
            <button type="button" class="close-preview-btn bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                Close
            </button>
        `;

        // Replace any existing action buttons
        const existingButtons = previewContainer.querySelector('.flex.justify-end');
        if (existingButtons) {
            existingButtons.remove();
        }

        previewContainer.appendChild(actionButtons);

        // Add button event listeners
        actionButtons.querySelector('.edit-preview-btn').addEventListener('click', () => {
            previewContainer.classList.add('hidden');
            document.querySelector('textarea[name="content"]').focus();
        });

        actionButtons.querySelector('.close-preview-btn').addEventListener('click', () => {
            previewContainer.style.animation = 'fade-out 0.3s ease forwards';
            setTimeout(() => {
                previewContainer.classList.add('hidden');
            }, 300);
        });

        // Scroll to preview
        setTimeout(() => {
            previewContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }, 100);
    });
}

// Add CSS keyframes for animations
const styleElement = document.createElement('style');
styleElement.textContent = `
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
        20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
    
    @keyframes rating-pop {
        0% { transform: scale(1); }
        50% { transform: scale(1.3); }
        100% { transform: scale(1); }
    }
    
    .rating-hovered {
        transform: scale(1.2);
        background-color: #FFD700 !important;
        color: #333 !important;
        box-shadow: 0 0 10px rgba(255, 215, 0, 0.7);
        animation: rating-pulse 0.5s infinite alternate;
    }
    
    @keyframes rating-pulse {
        0% { box-shadow: 0 0 5px rgba(255, 215, 0, 0.7); }
        100% { box-shadow: 0 0 15px rgba(255, 215, 0, 0.9); }
    }
    
    .preview-text {
        line-height: 1.6;
    }
`;

document.head.appendChild(styleElement);