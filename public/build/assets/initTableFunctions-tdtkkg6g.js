import{$ as t}from"./jquery-Da2SryCc.js";import{f as m,b as p,a as d,c as o}from"./lib-BE4mZHGu.js";import{s as b,a as h,c as f,b as s,u as w}from"./roundCounterFunctions-DnI69HlQ.js";import{r as l}from"./characterGridFunctions-Crc_LnWl.js";const I=t("#name"),D=t("#hp"),P=t("#init");(async function(){const n=await m(),r=await p();(n==1||r==1)&&(t("#add-character-form").append(`
                        <div class="form-group col-md-4">
                            <label for="name">Name:</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                            <div id="results-container" class="results-container"></div>

                        </div>
                        <div class="form-group col-md-4">
                            <label for="hp">HP:</label>
                            <input type="text" name="hp" id="hp" class="form-control" pattern="[0-9]+" title="Please enter numbers only" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="init">Init:</label>
                            <input type="text" name="init" id="init" class="form-control" pattern="[0-9]+" title="Please enter numbers only" required>
                        </div>
                        <div class="col-md-12 text-center">
                            <button type="button" id="add-character-btn" class="btn btn-primary">Add Character</button>
                            <button id="reset-table" class="btn btn-danger ml-2">Reset Table</button>
                        </div>`),t("#characterForm").append(`
                      <h5 class="text-center">Add Character</h5>
                    <form id="add-character-form" class="row">
                        <div class="form-group col-md-4">
                            <label for="name">Name:</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                            <div id="results-container" class="results-container"></div>

                        </div>
                        <div class="form-group col-md-4">
                            <label for="hp">HP:</label>
                            <input type="text" name="hp" id="hp" class="form-control" pattern="[0-9]+" title="Please enter numbers only" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="init">Init:</label>
                            <input type="text" name="init" id="init" class="form-control" pattern="[0-9]+" title="Please enter numbers only" required>
                        </div>
                        <div class="col-md-12 text-center">
                            <button type="button" id="add-character-btn" class="btn btn-primary">Add Character</button>
                            <button id="reset-table" class="btn btn-danger ml-2">Reset Table</button>
                        </div>
                    </form>
                    <h5 class="text-center">Add from Character Sheet</h5>
                    <form id="add-character-form" class="row">
                        <div class="form-group col-md-12 dropdown">
                            <label for="char">Name:</label>
                            <input 
                                type="text" 
                                name="char" 
                                id="char" 
                                class="form-control" 
                                autocomplete="off"
                                placeholder="Search character..." 
                            >
                            <ul id="char-dropdown-menu" class="dropdown-menu w-100">
                            </ul>
                        </div>
                        <div class="col-md-12 text-center mt-3">
                        </div>
                    </form>`))})();async function u(){const e=await m(),n=await p(),r=await d(`/campaign/${o}/characters`,"GET");t("#character-table tbody").empty(),(e==1||n==1)&&t("#character-table thead #hpcolumn").length===0&&t("#character-table thead tr").append(`
                    <th class="text-center" id="hpcolumn">HP</th>
                    <th class="text-center">Initiate</th>
                    <th class="text-center" id="hpadjuster">Adjust HP</th>
                    <th class="text-center" id="deletecolumn">Delete</th>
                `),t.each(r,function(i,a){let c=`<tr id="row_${a.id}">
                <td>${a.nickname}</td>`;(e==1||n==1)&&(c+=`<td class="hp-input" data-id="${a.id}">${a.hp}</td>`,c+=`<td class="init">${a.initiateroll}</td>`),(e==1||n==1)&&(c+=`<td class="adjustment-column">
                    <input type="number" class="hp-adjust-input" min="0" value="0">
                    <button class="hp-adjust-btn btn btn-success" data-id="${a.id}" data-action="add">+</button>
                    <button class="hp-adjust-btn btn btn-warning" data-id="${a.id}" data-action="subtract">-</button>
                </td>
                <td><button class="delete-btn btn btn-danger" data-id="${a.id}">-</button></td>`),c+="</tr>",t("#character-table tbody").append(c)}),w(s)}t(document).on("click","#add-character-btn",async function(){const e=t("#init").val(),i=t("#character-table tbody tr.table-success").children("td").map(function(){return t(this).text().trim()}).get()[2];await d(`/campaign/${o}/add-character`,"POST",{name:t("#name").val(),hp:t("#hp").val(),init:t("#init").val()}),u(),l(),t("#add-character-form")[0].reset(),e>i&&(b(s+1),h(s,f))});t(document).on("dblclick",".delete-btn",async function(){const e=t(this).data("id"),i=t(this).closest("tr").children("td").map(function(){return t(this).text().trim()}).get()[2],v=t("#character-table tbody tr.table-success").children("td").map(function(){return t(this).text().trim()}).get()[2];await d(`/campaign/${o}/remove-character/${e}`,"DELETE",t("#add-character-form").serialize()),u(),l(),i>v&&(b(s-1),h(s,f))});t(document).on("click",".hp-adjust-btn",async function(){var e=t(this).data("id"),n=t(this).data("action"),r=t(this).closest("td").find(".hp-adjust-input"),i=Math.abs(parseInt(r.val(),10))||0;if(i!==0){var a=parseInt(t("#row_"+e+" .hp-input").text(),10);n==="add"?a+=i:n==="subtract"&&(a-=i),await d(`/campaign/${o}/update-hp/${e}`,"PATCH",{hp:a}),u(),l(),r.val(0)}});t("#reset-table").dblclick(async function(){await d(`/campaign/${o}/reset-table`,"DELETE"),h(null,1),u(),l()});u();l();export{D as h,P as i,I as s};
