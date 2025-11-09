import $ from 'jquery';
import {ajaxRequest} from './lib.js';
import {fetchCampaigns,selectedCampaignId} from './campaignTableFunctions.js';

export function displayMessage(type, message, containerId) {
    const messageHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    `;
    $(`#${containerId}`).html(messageHtml);
}

$('#invitationForm').submit(function(e) {
    e.preventDefault();
    const email = $('#email').val();
    const campaignId = selectedCampaignId;

    if (!campaignId) {
        displayMessage('warning', 'Double Click on the table to select a Campaign', 'messageContainer');
        return;
    }

    ajaxRequest(`/invitations/send`, 'POST', {            
        email: email,
        campaignId: campaignId
    })
    .then(displayMessage('success', 'User invited successfully.', 'messageContainer'))
    .catch((xhr)=>displayMessage('danger', xhr.responseJSON.error, 'messageContainer'));

});

async function fetchInvitationsReceived() {
    $('#invitationsReceived tbody').empty();
    let invitationListResults =  await ajaxRequest('/invitations/check', 'GET')
    $.each(invitationListResults.invitations, function(index, invitation) {
        const dateInvited = invitation.created_at
        const date = dateInvited.split('T')[0];
        const time = dateInvited.split('T')[1].split('.')[0];
         const message = `User ${invitation.campaign.CampaignOwner} invited you to join ${invitation.campaign.CampaignName} at ${date} and ${time}`;
         const action = `<button class="btn btn-success acceptInvButton" data-invitation-id="${invitation.id}">Join</button> <button class="btn btn-danger declineInvButton" data-invitation-id="${invitation.id}">Delete</button>`;
         $('#invitationsReceived tbody').append(`
             <tr>
                 <td>${message}</td>
                 <td>${action}</td>
             </tr>
         `);
     });
}

$('#invitationsReceived').on('click', '.acceptInvButton', async function() {
    const invitationId = $(this).data('invitation-id');
    await respondInvitation(invitationId, 'join');
});

$('#invitationsReceived').on('click', '.declineInvButton', async function() {
    const invitationId = $(this).data('invitation-id');
    await respondInvitation(invitationId, 'delete');
});

async function respondInvitation(invitationId, action) {
    await ajaxRequest(`/invitations/respond/${invitationId}`, 'POST',{action: action});
    fetchInvitationsReceived();
    $('#invitationsReceived tbody').empty();
    fetchCampaigns();
    displayMessage('success', 'Invitation response recorded.', 'messageContainerInvitations');
}

fetchInvitationsReceived();
setInterval(fetchInvitationsReceived, 5000);