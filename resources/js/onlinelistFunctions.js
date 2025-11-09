import $ from 'jquery';
import {ajaxRequest, campaignId } from './lib';

    async function fetchMembers() {
        await ajaxRequest(`/campaign/${campaignId}/members`,'GET').then((response)=>{
            const membersList = $('#members-list');
            membersList.empty();
            response.forEach(async member => {
                const onlineClass = member.is_online ? 'text-success' : '';
                await ajaxRequest(`/campaign/${campaignId}/checkOwnership/${member.userId}`, 'GET').then((ownershipResponse)=>{
                    let buttonHtml = '';

                    if (ownershipResponse.isOwner) {
                        const action = member.isMod ? 'Demote' : 'Promote';
                        const btnClass = member.isMod ? 'btn-danger' : 'btn-success';
                        const route = member.isMod ? 'demote' : 'promote';

                        buttonHtml = `
                            <button class="btn ${btnClass} btn-sm promote-btn" data-user-id="${member.userId}" data-action="${route}">
                                ${action}
                            </button>
                        `;
                    }
                    const listItem = `
                        <li class="list-group-item ${onlineClass}">
                            ${member.user.name} ${buttonHtml}
                        </li>
                    `;
                    membersList.append(listItem);
                });
            });
        });
    }
    
    $('#members-list').on('dblclick', '.promote-btn', function () {
        const userId = $(this).data('user-id');
        const action = $(this).data('action');
        promoteDemoteMember(userId, action);
    });


    async function promoteDemoteMember(userId, action) {

        await ajaxRequest(`/campaign/${campaignId}/${action}/${userId}`,'POST')
        fetchMembers();

    }

    async function trackUser() {
        await ajaxRequest(`/campaign/${campaignId}/track`,'POST')
    }

    trackUser();
    fetchMembers();

    setInterval(() => {
        trackUser();
        fetchMembers();
    }, 30000);