document.addEventListener('DOMContentLoaded', function() {

    const btnSelesai = document.querySelectorAll('.btn-outline-success');
    
    btnSelesai.forEach(function(btn) {
        btn.addEventListener('click', function() {

            const taskCard = this.closest('.task-card');

            const badge = taskCard.querySelector('.status-badge');
            
            if (badge) {
                badge.textContent = 'Selesai';
                badge.classList.add('badge-selesai');
            }
        });
    });


    const btnHapus = document.querySelectorAll('.btn-outline-danger');
    
    btnHapus.forEach(function(btn) {
        btn.addEventListener('click', function() {

            const taskCard = this.closest('.task-card');
            if (taskCard) {
                taskCard.remove();
            }
        });
    });
});