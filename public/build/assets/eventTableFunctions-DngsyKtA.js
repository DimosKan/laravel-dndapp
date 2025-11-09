import{$ as e}from"./jquery-Da2SryCc.js";import{a as i,c as d}from"./lib-BE4mZHGu.js";async function c(){let t=await i(`/campaign/${d}/getEventTable`,"GET");e("#eventTableBody").empty(),e.each(t.events,function(n,a){e("#eventTableBody").append(`
            <tr data-id="${a.id}">
                <td>${a.EventDescription}</td>
                <td><input type="checkbox" class="toggle-hidden" ${a.IsHidden?"checked":""}></td>
                <td><button class="btn btn-danger delete-btn">Delete</button></td>
            </tr>
        `)})}c();e("#addEventBtn").click(async function(){let t=e("#eventDescription").val(),n=e("#isHidden").is(":checked")?1:0;if(t.trim()===""){alert("Please enter an event description.");return}await i(`/campaign/${d}/insertEvent`,"POST",{EventDescription:t,IsHidden:n}),c(),e("#eventDescription").val(""),e("#isHidden").prop("checked",!1)});e("#eventTable").on("change",".toggle-hidden",function(){let t=e(this).is(":checked")?1:0,n=e(this).closest("tr").data("id");i(`/campaign/${d}/updateEvent`,"PATCH",{id:n,IsHidden:t})});e("#eventTable").on("dblclick",".delete-btn",function(){let t=e(this).closest("tr").data("id");console.log(t),i(`/campaign/${d}/deleteEvent`,"DELETE",{id:t}).then(()=>c())});
