import $ from 'jquery';
import {ajaxRequest, campaignId } from './lib.js';
import {displayMessage} from './invitationFunctions';

export let selectedCampaignId = null;


export async function fetchCampaigns() {
        const response = await ajaxRequest('/campaigns/show', 'GET');

        $('#campaignsTable tbody').empty();
        $.each(response.campaign, function (index, campaign) {
            let encodedCampaignId = encodeURIComponent(campaign.id);
            let encodedCampaignIdOnString = `'${encodedCampaignId}'`;

            $('#campaignsTable tbody').append(`
                <tr data-campaign-id="${encodedCampaignId}">
                    <td>${campaign.CampaignName}</td>
                    <td>${campaign.CampaignOwner}</td>
                    <td>
                        <a class="btn btn-primary mb-3" href="/campaign/${encodedCampaignId}">Join</a>
                        ${campaign.isOwner 
                            ? `<button class="btn btn-danger mb-3 delete-campaign-btn" data-campaign-id="${encodedCampaignId}">Delete Campaign</button>` 
                            : `<button class="btn btn-danger mb-3 leave-campaign-btn" data-campaign-id="${encodedCampaignId}">Leave Campaign</button>`
                        }
                    </td>
                </tr>
            `);
        });

        $('#campaignsTable tbody').off('click', '.delete-campaign-btn').on('click', '.delete-campaign-btn', function () {
            const campaignId = $(this).data('campaign-id');
            deleteCampaign(campaignId);
        });

        $('#campaignsTable tbody').off('dblclick', '.leave-campaign-btn').on('dblclick', '.leave-campaign-btn', function () {
            const campaignId = $(this).data('campaign-id');
            deleteUserCampaign(campaignId);
        });

        $('#campaignsTable tbody').off('dblclick', 'tr').on('dblclick', 'tr', function () {
            const campaignId = $(this).data('campaign-id');
            if (selectedCampaignId === campaignId) {
                $(this).removeClass('selected-row');
                selectedCampaignId = null;
            } else {
                $('#campaignsTable tbody tr').removeClass('selected-row');
                $(this).addClass('selected-row');
                selectedCampaignId = campaignId;
            }
        });
}

async function deleteCampaign(campaignId) {
    campaignId = campaignId + "";
    await ajaxRequest('/campaign/${campaignId}', 'DELETE').catch(()=>{displayMessage('danger', 'Failed to delete campaign.', 'messageContainer');
        console.error(error);});
    $('#invitationsReceived tbody').empty();
    fetchCampaigns();
}

async function deleteUserCampaign(campaignId) {
    await ajaxRequest(`/user/campaign/leave/${campaignId}`, 'DELETE')
    .catch(()=>{displayMessage('danger', 'Failed to delete campaign.', 'messageContainer');
    console.error(error);});
    $('#invitationsReceived tbody').empty();
    fetchCampaigns();
}


fetchCampaigns();