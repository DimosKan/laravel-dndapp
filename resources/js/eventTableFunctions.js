import $ from 'jquery'
import {ajaxRequest, campaignId } from './lib'

async function fetchEvents() {
    let fetchedEvents = await ajaxRequest(`/campaign/${campaignId}/getEventTable`, 'GET');
        $('#eventTableBody').empty();
    $.each(fetchedEvents.events, function (index, event) {
        $('#eventTableBody').append(`
            <tr data-id="${event.id}">
                <td>${event.EventDescription}</td>
                <td><input type="checkbox" class="toggle-hidden" ${event.IsHidden ? 'checked' : ''}></td>
                <td><button class="btn btn-danger delete-btn">Delete</button></td>
            </tr>
        `);
    });
}

fetchEvents();

$('#addEventBtn').click(async function () {
    let eventDescription = $('#eventDescription').val();
    let isHidden = $('#isHidden').is(':checked') ? 1 : 0;

    if (eventDescription.trim() === '') {
        alert('Please enter an event description.');
        return;
    }

    await ajaxRequest(`/campaign/${campaignId}/insertEvent`, 'POST', { 
        EventDescription: eventDescription,
        IsHidden: isHidden,
    })
    fetchEvents(); 
    $('#eventDescription').val(''); 
    $('#isHidden').prop('checked', false); 

});

$('#eventTable').on('change', '.toggle-hidden', function () {
    let isChecked = $(this).is(':checked') ? 1 : 0;
    let eventId = $(this).closest('tr').data('id');

    ajaxRequest(`/campaign/${campaignId}/updateEvent`, 'PATCH', { 
        id: eventId,
        IsHidden: isChecked
    });
});


$('#eventTable').on('dblclick', '.delete-btn', function () {
    let eventId = $(this).closest('tr').data('id');
    console.log(eventId)
    ajaxRequest(`/campaign/${campaignId}/deleteEvent`, 'DELETE', { 
        id: eventId
    }).then(()=>fetchEvents());
});