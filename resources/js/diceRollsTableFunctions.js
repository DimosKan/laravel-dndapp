import $ from 'jquery'
import { ajaxRequest,campaignId  } from './lib.js'



async function fetchLogs(page = 1) {
    let diceRollLog = await ajaxRequest(`/${campaignId}/getRollLog?page=${page}`,'GET')
    let logsHtml = '';
    diceRollLog.data.forEach(log => {
        let formattedDate = new Date(log.created_at);
        let timeString = formattedDate.toLocaleTimeString();
        let dateString = formattedDate.toLocaleDateString();
        let fullDateString = `${timeString} ${dateString}`;

        logsHtml += `
            <tr>
                <td>${log.username}</td>
                <td>${log.dicetype}</td>
                <td>${log.result}</td>
                <td>
                    <span data-bs-toggle="modal" data-bs-target="#dateModal" 
                            data-full-date="${log.created_at}" 
                            class="hover-text">${fullDateString}</span>
                </td>
            </tr>
        `;
    });
    $('#logTableBody').html(logsHtml);
    updatePagination(diceRollLog.links);
}
$('#paginationLinks').on('click', '.page-link', function(e) {
    e.preventDefault();
    console.log(e);
   let page = $(this).data('url');

   fetchLogs(page);
})

function updatePagination(links) {
    let paginationLinks = '';

    links.forEach(link => {
        const pageMatch = link.url ? link.url.match(/page=(\d+)/) : null;
        const page = pageMatch ? parseInt(pageMatch[1]) : null; 

        if (link.active) {
            paginationLinks += `<li class="page-item active"><span class="page-link">${link.label}</span></li>`;
        } else if (page) {
            paginationLinks += `<li class="page-item"><li class="page-item"><a class="page-link" href="#" data-url="${page}">${link.label}</a></li>`;
        } else {
            paginationLinks += `<li class="page-item disabled"><span class="page-link">${link.label}</span></li>`;
        }
    });

    $('#paginationLinks').html(paginationLinks);
}

var tooltip = $('<div id="hoverTooltip"></div>');
$('body').append(tooltip);

$('.rollhistory').on('mouseover', '#logTableBody td', function (event) {
    var fullText = $(this).text();  
    $('#hoverTooltip').text(fullText);
    $('#hoverTooltip').show();
    $('#hoverTooltip').css({
        top: event.pageY + 10 + 'px',
        left: event.pageX + 10 + 'px'
    });
});

$('.rollhistory').on('mouseleave', '#logTableBody td', function () {
    $('#hoverTooltip').hide();
});

$('#roll-form').submit(async function (event) {
    event.preventDefault();
    let diceArray = [];
    let quantityArray = [];

    $('.dice-field').each(function () {
        let diceType = $(this).find('.dice').val();
        let quantity = $(this).find('.quantity').val(); 

        diceArray.push(diceType);
        quantityArray.push(quantity);
    });

   let diceResult = await ajaxRequest(`/${campaignId}/roll`,'POST',{
    dice: diceArray,
    quantity: quantityArray
    });
   $('#resultroll').text('Result: ' + diceResult.result);
   fetchLogs(1)
});

$('#add-field').click(function () {
    var newField = $('#dice-fields').children().first().clone();
    newField.find('.quantity').val(1);
    $('#dice-fields').append(newField);
});

$('.dice-fields').on('click', '.remove-field', function () {
    var fieldCount = $('#dice-fields').children().length;
    if (fieldCount > 1) {
        $(this).closest('.dice-field').remove();
    }
});
fetchLogs()
