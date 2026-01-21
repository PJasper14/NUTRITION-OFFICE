// Main JavaScript for Nutrition Office System

document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const sidebar = document.querySelector('.sidebar');
    const menuToggle = document.getElementById('menu-toggle');
    
    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar.classList.toggle('open');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 480 && sidebar.classList.contains('open')) {
                if (!sidebar.contains(e.target) && e.target !== menuToggle && !menuToggle.contains(e.target)) {
                    sidebar.classList.remove('open');
                }
            }
        });
    }
    
    // Auto-calculate total members
    const ageGroupInputs = document.querySelectorAll('.age-group-item input[type="number"]');
    const totalMembersInput = document.getElementById('number_of_members');
    
    if (ageGroupInputs.length > 0 && totalMembersInput) {
        ageGroupInputs.forEach(input => {
            input.addEventListener('input', calculateTotalMembers);
        });
    }
    
    function calculateTotalMembers() {
        let total = 0;
        ageGroupInputs.forEach(input => {
            const value = parseInt(input.value) || 0;
            total += value;
        });
        if (totalMembersInput) {
            totalMembersInput.value = total;
        }
    }
    
    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#c41e3a';
                } else {
                    field.style.borderColor = '#ddd';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });
    
    // Auto-generate summary from households
    const generateSummaryBtn = document.getElementById('generate-summary');
    if (generateSummaryBtn) {
        generateSummaryBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('This will generate summary data from all household records. Continue?')) {
                // This will be handled by PHP
                window.location.href = 'generate_summary.php?barangay=' + 
                    encodeURIComponent(document.getElementById('barangay').value) + 
                    '&year=' + encodeURIComponent(document.getElementById('survey_year').value);
            }
        });
    }
});
