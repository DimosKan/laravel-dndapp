@include('menu')
@include('diceroller')

@include('initiatetable')

@include('time')
@include('footer')




<script>
        document.addEventListener('DOMContentLoaded', function () {
        const removeButtons = document.querySelectorAll('.remove-character');
        removeButtons.forEach(button => {
            button.addEventListener('click', function () {
                const characterId = button.getAttribute('data-id');
                fetch(`/remove-character/${characterId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                }).then(response => {
                    if (response.ok) {
                        button.closest('tr').remove(); 
                    }
                }).catch(error => {
                    console.error('Error:', error);
                });
            });
        });

        const resetButton = document.getElementById('reset-table');
        if (resetButton) { 
            resetButton.addEventListener('click', function () {
                fetch('/reset-table', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                }).then(response => {
                    if (response.ok) {
                        const tbody = document.querySelector('tbody');
                        if (tbody) {
                            tbody.innerHTML = '';
                        }
                    }
                }).catch(error => {
                    console.error('Error:', error);
                });
            });
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        const addButton = document.getElementById('add-field');
        const diceFields = document.getElementById('dice-fields');

        addButton.addEventListener('click', function () {
            const newField = diceFields.firstElementChild.cloneNode(true);
            newField.querySelector('.quantity').value = 1;
            diceFields.appendChild(newField);
        });

        diceFields.addEventListener('click', function (event) {
            if (event.target.classList.contains('remove-field')) {
                const fieldCount = diceFields.childElementCount;
                if (fieldCount > 1) {
                    event.target.parentNode.remove();
                }
            }
        });
    });
    </script>