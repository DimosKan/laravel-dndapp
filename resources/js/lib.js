import $ from 'jquery'

const url = window.location.pathname;
export const campaignId = url.split('/').pop();

function setupToken(){
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
}


export async function fetchOwnerStatus() {
    return ajaxRequest(`/${campaignId}/isOwner`, 'GET')
}

export async function fetchModStatus() {
    return ajaxRequest(`/${campaignId}/isMod`, 'GET')
}


export async function ajaxRequest(uri, method, body = null) {
    setupToken();
    return new Promise((resolve, reject) => {
        let ajaxOptions = {
            url: uri,
            type: method,
            dataType: 'json',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            success: function (data) {
                resolve(data);
            },
            error: function (xhr) {
                console.error('Error completing this ajax request', xhr);
                reject(xhr);
            }
        };

        if (method.toUpperCase() === 'GET' && body) {
            const queryString = new URLSearchParams(body).toString();
            ajaxOptions.url += `?${queryString}`;
        } else if (['POST', 'PATCH', 'PUT', 'DELETE'].includes(method.toUpperCase())) {
            ajaxOptions.data = JSON.stringify(body);
        }

        $.ajax(ajaxOptions);
    });
}



