<link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<div class="container mt-3">
    <h1 class="text-center">Character Table</h1>
    <div class="table-responsive">
        <table id="character-table" class="table table-bordered table-fixed">
            <thead>
                <tr>
                    <th class="text-center">Nickname</th>
                    <th class="text-center">HP</th>
                    <th class="text-center">Initiate</th>
                    <th class="text-center">Delete</th>
                </tr>
            </thead>
            <tbody>
                @foreach($initiaterecords as $record)
                <tr>
                    <td class="text-center">{{ $record->nickname }}</td>
                    <td class="text-center"><input class='hp-input' type='number' data-id='{{ $record->hp }}' value= response.hp ></td>
                    <td class="text-center">{{ $record->initiateroll }}</td>
                    <td class="text-center">
                        <button class="btn btn-danger delete-btn" data-id="{{ $record->id }}">-</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="container mt-3">
    <h5 class="text-center">Add Character</h5>
    <form id="add-character-form" class="row">
        @csrf
        <div class="form-group col-md-4">
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <div class="form-group col-md-4">
            <label for="hp">HP:</label>
            <input type="text" name="hp" id="hp" class="form-control" pattern="[0-9]+" title="Please enter numbers only" required>
        </div>
        <div class="form-group col-md-4">
            <label for="init">Init:</label>
            <input type="text" name="init" id="init" class="form-control" pattern="[0-9]+" title="Please enter numbers only" required>
        </div>
        <div class="col-md-12 text-center">
            <button type="button" id="add-character-btn" class="btn btn-primary">Add Character</button>
            <button id="reset-table" class="btn btn-danger ml-2">Reset Table</button>
        </div>
    </form>
</div>


<style>
    tr input{
        width: 50px!important
    }

.table-fixed {
    table-layout: fixed;
}

.table-fixed th,
.table-fixed td {
    width: 25%; /* Set width for each column */
    padding: 10px; /* Add padding to cells */
    border: 1px solid #ccc; /* Add border to cells */
    text-align: center; /* Center-align text */
}
</style>

<script>

    $(document).ready(function() {
        
        function updateGrid() {
            
        $('.characters').html(characters.map((character) =>
            `<div class="character"><div class="stats" id = "${character.id}"><p>${character.name}</p><p>hp: ${character.hp}</p></div></div>`).join(``));
        }
 

        function populateCharactersArray() {
        characters = [];

        // Iterate over table rows
        $("#character-table tbody tr").each(function() {
            var $row = $(this);
            var name = $row.find("td:eq(0)").text().trim();
            var hpInput = $row.find(".hp-input");
            var hp = hpInput.data('id');
            var id = parseInt($row.find("button.delete-btn").data("id"));

            characters.push({
                id: id,
                name: name,
                hp: hp
            });
        });
    }

    populateCharactersArray();
    updateGrid();
    
        $("#add-character-btn").click(function() {
            $.ajax({
                url: "{{ route('addCharacter') }}",
                type: "POST",
                data: $("#add-character-form").serialize(),
                success: function(response) {
                    characters.push({id: response.id ,name: response.nickname , hp:response.hp, type: "human"})
                    updateGrid();
                    var newRow = "<tr id='row_" + response.id + "'>" +
                        "<td>" + response.nickname + "</td>" +
                        "<td><input class='hp-input' type='number' data-id='" + response.id + "' value='" + response.hp + "'></td>" +
                        "<td id = 'init'>" + response.initiateroll + "</td>" +
                        "<td><button class='delete-btn btn btn-danger' data-id='" + response.id + "'>-</button></td>" +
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
            $("#character-table tbody").empty();

            $.each(data, function(index, record) {
                var row = "<tr id='row_" + record.id + "'>" +
                "<td>" + record.nickname + "</td>" +
                "<td><input class = 'hp-input' type='number' data-id='" + record.id + "' value='" + record.hp + "'></td>" +
                "<td>" + record.initiateroll + "</td>" +
                "<td><button class='delete-btn btn btn-danger' data-id='" + record.id + "'>-</button></td>" +
                "</tr>";
                $("#character-table tbody").append(row);
            });
        });

        var deleteUrl = "/remove-character/";

        $(document).on("dblclick", ".delete-btn", function() {
            var recordId = $(this).data("id");
            
            characters = characters.filter(function(character) {
        return character.id !== recordId;
    });
            $.post(deleteUrl + recordId, { 
                _method: 'DELETE', 
                _token: $('meta[name="csrf-token"]').attr('content')
            })
            .done(function(response) {
                $("#row_" + recordId).remove();
                updateGrid();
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
                        characters = [];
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

