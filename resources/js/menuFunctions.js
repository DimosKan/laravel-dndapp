import $ from 'jquery';
$(document).ready(function() {
    const campaignId = window.location.pathname.split('/').pop();
    localStorage.setItem('currentCampaignId', campaignId);

    const storedCampaignId = localStorage.getItem('currentCampaignId');
    const menuLinks = {
        '#campaignIndex': `/campaign/${storedCampaignId}`,
        '#professionAlgorithm': `/professions/${storedCampaignId}`,
        '#searcher': `/searchbar/${storedCampaignId}`,
        '#eventMenuButton': `/events/${storedCampaignId}`,
        '#imagesMenuButton': `/imageuploader/${storedCampaignId}`,
        '#characterSheetButton': `/charactersheettable/${storedCampaignId}`,
    };

    $.each(menuLinks, function(id, link) {
        const menuLink = $(id);
        menuLink.attr('href', storedCampaignId ? link : '/mysessionlist');
    });
});
