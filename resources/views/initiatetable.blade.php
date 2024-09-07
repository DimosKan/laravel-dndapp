<head>
    <style>
        tr input {
            width: 50px !important;
        }
        .table-responsive {
            width:120%;
            margin-left: 50px;
        }
        table {
            width: 200%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
            white-space: nowrap;
        }
        
        #characterForm{
            padding-left: 100px!important;
            width:150%;
        }
    </style>
</head>
<body>
    <div class="container mt-3">
        <h1 class="text-center">Character Table</h1>
        <div class="table-responsive">
            <table id="character-table" class="table table-bordered">
                <thead>
                    <tr>
                        <th class="text-center">Name</th>
                        <th class="text-center" id="hpcolumn">HP</th>
                        <th class="text-center">Initiate</th>
                        <th class="text-center" id ="hpadjuster">Adjust HP</th>
                        <th class="text-center" id="deletecolumn">Delete</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
    <div class="container mt-3" id="characterForm">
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

    <script>
        $(document).ready(function() {
            var campaignId = '{{ request()->route('campaignId') }}';

            function refreshTable() {
                $.get("/campaign/" + campaignId + "/characters", function(data) {
                    $("#character-table tbody").empty();
                    $.each(data, function(index, record) {
                        var row = "<tr id='row_" + record.id + "'>" +
                            "<td>" + record.nickname + "</td>";

                        if (window.isOwner == 1 || window.isMod == 1) {
                            row += "<td class='hp-input' data-id='" + record.id + "'>" + record.hp + "</td>";
                        }

                        row += "<td class='init'>" + record.initiateroll + "</td>";

                        if (window.isOwner == 1 || window.isMod == 1){
                            row += "<td class='adjustment-column'>" +
                                "<input type='number' class='hp-adjust-input' value='0'>" +
                                "<button class='hp-adjust-btn btn btn-success' data-id='" + record.id + "' data-action='add'>+</button>" +
                                "<button class='hp-adjust-btn btn btn-warning' data-id='" + record.id + "' data-action='subtract'>-</button>" +
                                "</td>";
                            row += "<td><button class='delete-btn btn btn-danger' data-id='" + record.id + "'>-</button></td>";
                        }

                        row += "</tr>";
                        $("#character-table tbody").append(row);
                    });
                });
            }

            $("#add-character-btn").click(function() {
                $.ajax({
                    url: "/campaign/" + campaignId + "/add-character",
                    type: "POST",
                    data: $("#add-character-form").serialize(),
                    success: function(response) {
                        refreshTable();
                        refreshGrid();
                        $("#add-character-form")[0].reset();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error adding character: " + error);
                    }
                });
            });

            $(document).on("dblclick", ".delete-btn", function() {
                var recordId = $(this).data("id");
                $.ajax({
                    url: "/campaign/" + campaignId + "/remove-character/" + recordId,
                    type: "DELETE",
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        refreshTable();
                        refreshGrid();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error deleting entry: " + error);
                    }
                });
            });

            $(document).on("click", ".hp-adjust-btn", function() {
                var recordId = $(this).data("id");
                var action = $(this).data("action");
                var inputField = $(this).closest("td").find(".hp-adjust-input");
                var adjustmentValue = parseInt(inputField.val(), 10) || 0;

                if (adjustmentValue === 0) {
                    return; 
                }

                var currentHP = parseInt($("#row_" + recordId + " .hp-input").text(), 10);

                if (action === 'add') {
                    currentHP += adjustmentValue;
                } else if (action === 'subtract') {
                    currentHP -= adjustmentValue;
                }

                $.ajax({
                    url: "/campaign/" + campaignId + "/update-hp/" + recordId,
                    type: "PATCH",
                    data: {
                        _token: '{{ csrf_token() }}',
                        hp: currentHP
                    },
                    success: function(response) {
                        refreshTable();
                        refreshGrid();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error updating HP: " + error);
                    }
                });
                inputField.val(0);
            });

            $("#reset-table").dblclick(function() {
                $.ajax({
                    url: "/campaign/" + campaignId + "/reset-table",
                    type: "DELETE",
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        refreshTable();
                        refreshGrid();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error resetting table: " + error);
                    }
                });
            });

            refreshTable();
            refreshGrid();
        });
    </script>
</body>
