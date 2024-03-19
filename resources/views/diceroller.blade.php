<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container {
            max-width: 400px;
        }
        .dice-field {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .dice, .quantity {
            flex: 1;
            margin-right: 5px;
        }
        .remove-field {
            flex: 0 0 auto;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1>Roll Dice</h1>
        <form id="roll-form">
            @csrf
            <div id="dice-fields">
                <div class="form-group dice-field">
                    <select name="dice[]" class="form-control dice">
                        <option value="4">D4</option>
                        <option value="6">D6</option>
                        <option value="8">D8</option>
                        <option value="10">D10</option>
                        <option value="12">D12</option>
                        <option value="20">D20</option>
                    </select>
                    <input type="number" name="quantity[]" class="form-control quantity" min="1" value="1">
                    <button type="button" class="btn btn-danger remove-field">-</button>
                </div>
            </div>
            <button type="button" id="add-field" class="btn btn-primary btn-sm">Add Dice Field</button>
            <button type="submit" class="btn btn-success btn-sm">Roll</button>
        </form>

        <div id="resultroll" class="alert alert-info mt-3" role="alert"></div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#roll-form').submit(function(event) {
                event.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    url: '{{ route('rollDice') }}',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        console.log(response)
                        $('#resultroll').text('Result: ' + response);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                    }
                });
            });

            $('#add-field').click(function() {
                var newField = $('#dice-fields').children().first().clone();
                newField.find('.quantity').val(1);
                $('#dice-fields').append(newField);
            });

            $(document).on('click', '.remove-field', function() {
                var fieldCount = $('#dice-fields').children().length;
                if (fieldCount > 1) {
                    $(this).closest('.dice-field').remove();
                }
            });
        });
    </script>
</body>
</html>
