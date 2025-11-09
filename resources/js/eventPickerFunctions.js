import $ from 'jquery'
import {ajaxRequest, campaignId } from './lib.js'

$('#eventPicker').click(async function() {
    let response = await ajaxRequest(`/campaign/${campaignId}/pickEvent`, 'GET');
    $('#resultingEvent').text('Result: ' + response.event);
});