<!-- resources/views/events.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Table</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
@include('navbar')
@include('menu')
<div class="container mt-5">
    <h2>Campaign Events</h2>
    
    <!-- Event Table -->
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Event Description</th>
            <th>Hidden</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody id="eventTableBody">
        <!-- Events will be dynamically loaded here -->
        </tbody>
    </table>

    <!-- Form to add a new event -->
    <div class="mt-4">
        <input type="text" id="eventDescription" class="form-control mb-2" placeholder="Enter Event Description">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="isHidden">
            <label class="form-check-label" for="isHidden">Hidden</label>
        </div>
        <button class="btn btn-primary mt-2" id="addEventBtn">Add Event</button>
    </div>
</div>

<style>
    td , th {
        background-color: rgba(255,255,255,0.3)!important;
    }
</style>

<script>

    $(document).ready(function () {
        const url = window.location.pathname;
        const campaignId = url.split('/').pop();
        function fetchEvents() {
            $.ajax({
                url: `/campaign/${campaignId}/getEventTable`, 
                type: 'GET',
                success: function (response) {
                    $('#eventTableBody').empty();
                    $.each(response.events, function (index, event) {
                        $('#eventTableBody').append(`
                            <tr data-id="${event.id}">
                                <td>${event.EventDescription}</td>
                                <td><input type="checkbox" class="toggle-hidden" ${event.IsHidden ? 'checked' : ''}></td>
                                <td><button class="btn btn-danger delete-btn">Delete</button></td>
                            </tr>
                        `);
                    });
                }
            });
        }

        fetchEvents();

        $('#addEventBtn').click(function () {
        let eventDescription = $('#eventDescription').val();
        let isHidden = $('#isHidden').is(':checked') ? 1 : 0;

        if (eventDescription.trim() === '') {
            alert('Please enter an event description.');
            return;
        }

        $.ajax({
            url: `/campaign/${campaignId}/insertEvent`,
            type: 'POST',
            data: {
                EventDescription: eventDescription,
                IsHidden: isHidden,
                _token: '{{ csrf_token() }}'
            },
            success: function (response) {
                fetchEvents(); 
                $('#eventDescription').val(''); 
                $('#isHidden').prop('checked', false); 
            },
            error: function (xhr) {
                alert('An error occurred. Please try again.');
            }
        });
    });

            $(document).on('change', '.toggle-hidden', function () {
            let isChecked = $(this).is(':checked') ? 1 : 0;
            let eventId = $(this).closest('tr').data('id');

            $.ajax({
                url: `/campaign/${campaignId}/updateEvent`,
                type: 'PATCH',
                data: {
                    id: eventId,
                    IsHidden: isChecked,
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {

                },
                error: function (xhr) {
                    alert('An error occurred while updating the event.');
                }
            });
        });


        $(document).on('dblclick', '.delete-btn', function () {
            let eventId = $(this).closest('tr').data('id');

            $.ajax({
                url: `/campaign/${campaignId}/deleteEvent`,
                type: 'DELETE',
                data: {
                    id: eventId,
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    fetchEvents(); 
                }
            });
        });
    });
</script>

</body>
</html>
