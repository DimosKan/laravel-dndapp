import{$ as t}from"./jquery-Da2SryCc.js";import{a as c}from"./lib-BE4mZHGu.js";let o=null;async function d(){const a=await c("/campaigns/show","GET");t("#campaignsTable tbody").empty(),t.each(a.campaign,function(e,n){let i=encodeURIComponent(n.id);t("#campaignsTable tbody").append(`
                <tr data-campaign-id="${i}">
                    <td>${n.CampaignName}</td>
                    <td>${n.CampaignOwner}</td>
                    <td>
                        <a class="btn btn-primary mb-3" href="/campaign/${i}">Join</a>
                        ${n.isOwner?`<button class="btn btn-danger mb-3 delete-campaign-btn" data-campaign-id="${i}">Delete Campaign</button>`:`<button class="btn btn-danger mb-3 leave-campaign-btn" data-campaign-id="${i}">Leave Campaign</button>`}
                    </td>
                </tr>
            `)}),t("#campaignsTable tbody").off("click",".delete-campaign-btn").on("click",".delete-campaign-btn",function(){t(this).data("campaign-id"),v()}),t("#campaignsTable tbody").off("dblclick",".leave-campaign-btn").on("dblclick",".leave-campaign-btn",function(){const e=t(this).data("campaign-id");u(e)}),t("#campaignsTable tbody").off("dblclick","tr").on("dblclick","tr",function(){const e=t(this).data("campaign-id");o===e?(t(this).removeClass("selected-row"),o=null):(t("#campaignsTable tbody tr").removeClass("selected-row"),t(this).addClass("selected-row"),o=e)})}async function v(a){await c("/campaign/${campaignId}","DELETE").catch(()=>{s("danger","Failed to delete campaign.","messageContainer"),console.error(error)}),t("#invitationsReceived tbody").empty(),d()}async function u(a){await c(`/user/campaign/leave/${a}`,"DELETE").catch(()=>{s("danger","Failed to delete campaign.","messageContainer"),console.error(error)}),t("#invitationsReceived tbody").empty(),d()}d();function s(a,e,n){const i=`
        <div class="alert alert-${a} alert-dismissible fade show" role="alert">
            ${e}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    `;t(`#${n}`).html(i)}t("#invitationForm").submit(function(a){a.preventDefault();const e=t("#email").val(),n=o;if(!n){s("warning","Double Click on the table to select a Campaign","messageContainer");return}c("/invitations/send","POST",{email:e,campaignId:n}).then(s("success","User invited successfully.","messageContainer")).catch(i=>s("danger",i.responseJSON.error,"messageContainer"))});async function l(){t("#invitationsReceived tbody").empty();let a=await c("/invitations/check","GET");t.each(a.invitations,function(e,n){const i=n.created_at,r=i.split("T")[0],p=i.split("T")[1].split(".")[0],g=`User ${n.campaign.CampaignOwner} invited you to join ${n.campaign.CampaignName} at ${r} and ${p}`,b=`<button class="btn btn-success acceptInvButton" data-invitation-id="${n.id}">Join</button> <button class="btn btn-danger declineInvButton" data-invitation-id="${n.id}">Delete</button>`;t("#invitationsReceived tbody").append(`
             <tr>
                 <td>${g}</td>
                 <td>${b}</td>
             </tr>
         `)})}t("#invitationsReceived").on("click",".acceptInvButton",async function(){const a=t(this).data("invitation-id");await m(a,"join")});t("#invitationsReceived").on("click",".declineInvButton",async function(){const a=t(this).data("invitation-id");await m(a,"delete")});async function m(a,e){await c(`/invitations/respond/${a}`,"POST",{action:e}),l(),t("#invitationsReceived tbody").empty(),d(),s("success","Invitation response recorded.","messageContainerInvitations")}l();setInterval(l,5e3);export{s as d};
