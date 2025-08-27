        // Form validation and submission
        document.getElementById('property-survey').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate required fields
            const requiredFields = document.querySelectorAll('[required]');
            let valid = true;
            
            requiredFields.forEach(field => {
                if (!field.value) {
                    valid = false;
                    field.style.borderColor = '#e53e3e';
                } else {
                    field.style.borderColor = '#cbd5e0';
                }
            });
            
            if (valid) {
                alert('Terima kasih! Data Anda telah berhasil dikirim.');
                // In a real app, you would submit the form to a server here
                // this.submit();
            } else {
                alert('Mohon lengkapi semua field yang wajib diisi.');
            }
        });
        
        // Add hover effect to option items
        const optionItems = document.querySelectorAll('.option-item');
        optionItems.forEach(item => {
            item.addEventListener('mouseenter', () => {
                item.style.transform = 'translateY(-3px)';
                item.style.boxShadow = '0 4px 8px rgba(0, 0, 0, 0.1)';
            });
            
            item.addEventListener('mouseleave', () => {
                item.style.transform = 'none';
                item.style.boxShadow = 'none';
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const ratingOptions = document.querySelectorAll('.rating-option');
            const submitBtn = document.getElementById('submit-btn');
            const thankYou = document.getElementById('thank-you');
            
            let selectedRating = null;
            
            // Add click event to each rating option
            ratingOptions.forEach(option => {
                option.addEventListener('click', function() {
                    // Remove selected class from all options
                    ratingOptions.forEach(opt => opt.classList.remove('selected'));
                    
                    // Add selected class to clicked option
                    this.classList.add('selected');
                    
                    // Store selected value
                    selectedRating = this.getAttribute('data-value');
                });
            });
            
            // Submit button handler
            submitBtn.addEventListener('click', function() {
                if (selectedRating) {
                    // Show thank you message
                    thankYou.style.display = 'block';
                    
                    // You can add code here to submit the data to a server
                    console.log('Rating yang dipilih:', selectedRating);
                    
                    // Scroll to thank you message
                    thankYou.scrollIntoView({ behavior: 'smooth' });
                } else {
                    alert('Silakan pilih tingkat kepuasan terlebih dahulu.');
                }
            });
        });