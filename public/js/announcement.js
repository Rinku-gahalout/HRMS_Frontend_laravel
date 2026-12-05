// announcement page more option 
// Toggle "More" description
document.querySelectorAll('.show-more').forEach(button => {
    button.addEventListener('click', () => {
        const parent = button.parentElement;
        const description = parent.querySelector('.description-text');
        const attachment = parent.querySelector('.description-attachment');

        description.classList.toggle('expanded');

        if(attachment) {
            attachment.style.display = attachment.style.display === 'block' ? 'none' : 'block';
        }

        button.textContent = description.classList.contains('expanded') ? 'Less' : 'More';
    });
});

// Toggle dropdown menu on three dots
document.querySelectorAll('.more-btn').forEach(button => {
    button.addEventListener('click', (e) => {
        e.stopPropagation(); // prevent the click from closing immediately
        const dropdown = button.closest('.dropdown');
        dropdown.classList.toggle('show');
    });
});

// Close dropdown if clicked outside
document.addEventListener('click', () => {
    document.querySelectorAll('.dropdown.show').forEach(dropdown => {
        dropdown.classList.remove('show');
    });
});