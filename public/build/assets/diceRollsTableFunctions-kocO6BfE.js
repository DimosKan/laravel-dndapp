import{$ as t}from"./jquery-Da2SryCc.js";import{a as d,c}from"./lib-BE4mZHGu.js";async function s(e=1){let a=await d(`/${c}/getRollLog?page=${e}`,"GET"),l="";a.data.forEach(i=>{let o=new Date(i.created_at),n=o.toLocaleTimeString(),r=o.toLocaleDateString(),p=`${n} ${r}`;l+=`
            <tr>
                <td>${i.username}</td>
                <td>${i.dicetype}</td>
                <td>${i.result}</td>
                <td>
                    <span data-bs-toggle="modal" data-bs-target="#dateModal" 
                            data-full-date="${i.created_at}" 
                            class="hover-text">${p}</span>
                </td>
            </tr>
        `}),t("#logTableBody").html(l),f(a.links)}t("#paginationLinks").on("click",".page-link",function(e){e.preventDefault(),console.log(e);let a=t(this).data("url");s(a)});function f(e){let a="";e.forEach(l=>{const i=l.url?l.url.match(/page=(\d+)/):null,o=i?parseInt(i[1]):null;l.active?a+=`<li class="page-item active"><span class="page-link">${l.label}</span></li>`:o?a+=`<li class="page-item"><li class="page-item"><a class="page-link" href="#" data-url="${o}">${l.label}</a></li>`:a+=`<li class="page-item disabled"><span class="page-link">${l.label}</span></li>`}),t("#paginationLinks").html(a)}var u=t('<div id="hoverTooltip"></div>');t("body").append(u);t(".rollhistory").on("mouseover","#logTableBody td",function(e){var a=t(this).text();t("#hoverTooltip").text(a),t("#hoverTooltip").show(),t("#hoverTooltip").css({top:e.pageY+10+"px",left:e.pageX+10+"px"})});t(".rollhistory").on("mouseleave","#logTableBody td",function(){t("#hoverTooltip").hide()});t("#roll-form").submit(async function(e){e.preventDefault();let a=[],l=[];t(".dice-field").each(function(){let o=t(this).find(".dice").val(),n=t(this).find(".quantity").val();a.push(o),l.push(n)});let i=await d(`/${c}/roll`,"POST",{dice:a,quantity:l});t("#resultroll").text("Result: "+i.result),s(1)});t("#add-field").click(function(){var e=t("#dice-fields").children().first().clone();e.find(".quantity").val(1),t("#dice-fields").append(e)});t(".dice-fields").on("click",".remove-field",function(){var e=t("#dice-fields").children().length;e>1&&t(this).closest(".dice-field").remove()});s();
