"use strict";

wfl.eLearning = (function ($) {
    var scrollTimeInMs = 750;
    var headerOffset = 90;
    
    $(".eLearning--anchor-item").on("click", function (e) {
        var linkElement = this;
        e.preventDefault();
        
        $("html, body").animate({
            /*
            linkElement.href returns a full url (http://...#id)
            linkElement.getAttribute("href") returns the pure href ("#id")
             */
            scrollTop: $(linkElement.getAttribute("href")).offset().top - headerOffset
        }, scrollTimeInMs);
    });
})($);