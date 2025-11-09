import{$ as a}from"./jquery-Da2SryCc.js";import{a as o,c as e}from"./lib-BE4mZHGu.js";async function i(){await o(`/campaign/${e}/members`,"GET").then(n=>{const s=a("#members-list");s.empty(),n.forEach(async t=>{const m=t.is_online?"text-success":"";await o(`/campaign/${e}/checkOwnership/${t.userId}`,"GET").then(u=>{let c="";if(u.isOwner){const l=t.isMod?"Demote":"Promote",p=t.isMod?"btn-danger":"btn-success",$=t.isMod?"demote":"promote";c=`
                            <button class="btn ${p} btn-sm promote-btn" data-user-id="${t.userId}" data-action="${$}">
                                ${l}
                            </button>
                        `}const d=`
                        <li class="list-group-item ${m}">
                            ${t.user.name} ${c}
                        </li>
                    `;s.append(d)})})})}a("#members-list").on("dblclick",".promote-btn",function(){const n=a(this).data("user-id"),s=a(this).data("action");b(n,s)});async function b(n,s){await o(`/campaign/${e}/${s}/${n}`,"POST"),i()}async function r(){await o(`/campaign/${e}/track`,"POST")}r();i();setInterval(()=>{r(),i()},3e4);
