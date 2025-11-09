import $ from 'jquery';
import {ajaxRequest, campaignId } from './lib.js';

(async function() {
    const weatherResponse = await ajaxRequest(`/time/${campaignId}/get`, 'GET')
    $('#timeModule').val(weatherResponse.time);
    updateWeatherLabel(weatherResponse.weather);
})();

$('#timeModule').change(async function() {
    var formData = $('#timeModule').val();
    const weatherResponse = await ajaxRequest(`/time/${campaignId}/update`, 'POST', {
        timeModule: formData
    });
    updateWeatherLabel(weatherResponse.weather);
});

function updateWeatherLabel(weather) {
    $('#weather-label').remove();

    if (weather === 'EXTREME') {
        $('<span>', {
            id: 'weather-label',
            text: ' (EXTREME)',
            css: { 'color': 'red', 'font-weight': 'bold' }
        }).insertAfter('#timeModule');
    }
}