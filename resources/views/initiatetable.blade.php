<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campaign</title>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <style>
        tr input {
            width: 50px !important;
        }
        .table-fixed {
            table-layout: fixed;
        }
        .table-fixed th,
        .table-fixed td {
            width: 25%;
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container mt-3">
        <h1 class="text-center">Character Table</h1>
        <div class="table-responsive">
            <table id="character-table" class="table table-bordered table-fixed">
                <thead>
                    <tr>
                        <th class="text-center">Name</th>
                        <th class="text-center" id = "hpcolumn">HP</th>
                        <th class="text-center">Initiate</th>
                        <th class="text-center" id = "deletecolumn">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be populated here by jQuery -->
                </tbody>
            </table>
        </div>
    </div>
    <div class="container mt-3" id = "characterForm">
        <h5 class="text-center">Add Character</h5>
        <form id="add-character-form" class="row">
            @csrf
            <div class="form-group col-md-4">
                <label for="name">Name:</label>
                <input type="text" name="name" id="name" class="form-control" required>
            </div>
            <div  class="form-group col-md-4">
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
            var campaignId = '{{ request()->route('id') }}';

            function refreshTable() {
                $.get("/campaign/" + campaignId + "/characters", function(data) {
                    $("#character-table tbody").empty();
                    $.each(data, function(index, record) {
                        var row = "<tr id='row_" + record.id + "'>" +
                        "<td>" + record.nickname + "</td>";

                        if (window.isOwner == 1 || window.isMod == 1) {
                            row += "<td><input class='hp-input' type='number' data-id='" + record.id + "' value='" + record.hp + "'></td>";
                            
                        }

                        row += "<td class='init'>" + record.initiateroll + "</td>" ;

                        if (window.isOwner == 1 || window.isMod == 1){
                        row += "<td><button class='delete-btn btn btn-danger' data-id='" + record.id + "'>-</button></td>";
                        }

                        "</tr>";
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

            $(document).on("change", ".hp-input", function() {
                var recordId = $(this).data("id");
                var newHP = $(this).val();
                $.ajax({
                    url: "/campaign/" + campaignId + "/update-hp/" + recordId,
                    type: "PATCH",
                    data: {
                        _token: '{{ csrf_token() }}',
                        hp: newHP
                    },
                    success: function(response) {
                        refreshTable();
                        refreshGrid();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error updating HP: " + error);
                    }
                });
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
</html>
