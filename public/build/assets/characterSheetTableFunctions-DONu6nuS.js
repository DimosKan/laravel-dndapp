import{$ as t}from"./jquery-Da2SryCc.js";import{c,a as r}from"./lib-BE4mZHGu.js";async function n(){let e=await r(`/charactersheettable/${c}/loadCharacterSheets`,"GET");t("#characterTableBody").empty(),e.length===0&&t("#characterTableBody").append(`
            <tr>
                <td>No results found, Make a character sheet by pressing the button</td>
            </tr>
        `),e.forEach(a=>{t("#characterTableBody").append(`
            <tr data-id="${a.id}">
                <td>${a.Title}</td>
                <td>
                    <button class="btn btn-success go-button">Go</button>
                    <button class="btn btn-danger delete-button">Delete</button>
                </td>
            </tr>
        `)})}n();t(".createnewcharsheet").on("click",function(){t("#customModal").fadeIn()});async function l(){const e=t("#characterTitleInput").val();if(e===""){alert("Please enter a character title");return}let a=await r(`/charactersheettable/${c}/createCharacterSheet`,"POST",{Title:e});const o=`/charactersheet/${c}/${a}`;window.location.href=o,t("#customModal").fadeOut()}t("#cancelCharacterBtn").on("click",function(){t("#customModal").fadeOut(),t("#characterTitleInput").val("")});t("#createCharacterBtn").on("click",function(){l()});t(document).on("click",function(e){t(e.target).is("#customModal")&&(t("#customModal").fadeOut(),t("#characterTitleInput").val(""))});t(document).on("click",".go-button",function(){const e=t(this).closest("tr").data("id"),a=`/charactersheet/${c}/${e}`;window.location.href=a});t(document).on("click",".delete-button",async function(){const e=t(this).closest("tr").data("id");confirm("Are you sure you want to delete this character sheet?")&&(await r(`/charactersheettable/ ${c}/deleteCharacterSheet`,"DELETE",{characterSheetId:e}),n())});
