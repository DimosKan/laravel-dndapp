<div class="container mt-5">
    <h1>Character Table</h1>
    <table id="character-table">
        <thead>
            <tr>
                <th>Nickname</th>
                <th>HP</th>
                <th>Initiateroll</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
        @foreach($initiaterecords as $record)
        @endforeach
        </tbody>
    </table>
</div>
<div class="container mt-3">
    <h5>Add Character</h5>
    <form id="add-character-form" class="row">
        @csrf
        <div class="form-group col-md-4">
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <div class="form-group col-md-4">
            <label for="hp">HP:</label>
            <input type="number" name="hp" id="hp" class="form-control" required>
        </div>
        <div class="form-group col-md-4">
            <label for="init">Init:</label>
            <input type="number" name="init" id="init" class="form-control" required>
        </div>
        <button type="button" id="add-character-btn" class="btn btn-primary ml-3">Add Character</button>
        <button id="reset-table" class="btn btn-primary ml-2">Reset Table</button>
    </form>
</div>

<script>
    $(document).ready(function() {
        $("#add-character-btn").click(function() {
            $.ajax({
                url: "{{ route('addCharacter') }}",
                type: "POST",
                data: $("#add-character-form").serialize(),
                success: function(response) {
                    var newRow = "<tr id='row_" + response.id + "'>" +
                        "<td>" + response.nickname + "</td>" +
                        "<td><input class='hp-input' type='number' data-id='" + response.id + "' value='" + response.hp + "'></td>" +
                        "<td>" + response.initiateroll + "</td>" +
                        "<td><button class='delete-btn' data-id='" + response.id + "'>Delete</button></td>" +
                        "</tr>";
                    $("#character-table tbody").append(newRow);
                    $("#add-character-form")[0].reset();
                },
                error: function(xhr, status, error) {
                    console.error("Error adding character: " + error);
                }
            });
        });

        $.get("/charactersinit", function(data) {
            // Clear existing rows
            $("#character-table tbody").empty();

            // Iterate over each record and append it to the table
            $.each(data, function(index, record) {
                var row = "<tr id='row_" + record.id + "'>" +
                "<td>" + record.nickname + "</td>" +
                "<td><input class = 'hp-input' type='number' data-id='" + record.id + "' value='" + record.hp + "'></td>" +
                "<td>" + record.initiateroll + "</td>" +
                "<td><button class='delete-btn' data-id='" + record.id + "'>Delete</button></td>" +
                "</tr>";
                $("#character-table tbody").append(row);
            });
        });

        var deleteUrl = "/remove-character/";

        $(document).on("click", ".delete-btn", function() {
            var recordId = $(this).data("id");

            $.post(deleteUrl + recordId, { 
                _method: 'DELETE', 
                _token: $('meta[name="csrf-token"]').attr('content')
            })
            .done(function(response) {
                $("#row_" + recordId).remove();
            })
            .fail(function(xhr, status, error) {
                console.error("Error deleting entry: " + error);
            });
        });

    $(document).on("change", ".hp-input", function() {
            var recordId = $(this).data("id");
            var newHP = $(this).val();

            $.ajax({
                url: "/update-hp/" + recordId,
                type: "patch",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    hp: newHP
                },
                success: function(response) {

                },
                error: function(xhr, status, error) {
                    console.error("Error updating HP: " + error);
                }
            });
        });

        const resetButton = document.getElementById('reset-table');
        if (resetButton) { 
            resetButton.addEventListener('dblclick', function () {
                fetch('/reset-table', {
                    method: 'DELETE',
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
</script>

