"use strict";

wfl.modalTables = (function () {
    /**
     * public methods and variables of class wfl.modalTables
     * @type object
     */
    var modalTablesPublic = {};
    /**
     * private methods and variables of class wfl.modalTables
     * @type object
     */
    var modalTablesPrivate = {};
    
    /**
     * initialize
     */
    modalTablesPrivate.init = function () {
        modalTablesPrivate.createDataRow();
        modalTablesPrivate.updateDataRow();
        modalTablesPrivate.inviteUser();
        modalTablesPrivate.deleteDataRow();
        modalTablesPrivate.resetForms();
        modalTablesPrivate.handleDeleteModal();
    }
    
    /**
     * create a company. Earlier on it included also user creation but that options was deleted
     */
    modalTablesPrivate.createDataRow = function () {
        var $modal = $(".modalTable-create");
        var $form = $modal.find("form");
        var $errorContainer = $(".error-container");
        var $companyErrorContainer = $("#company-error-container");
    
        // company creation was successful
        var successCallback = function (successHtml) {
            // reload table to show new elements
            modalTablesPrivate.reloadTable($modal);
            
            // give the user a feedback
            wfl.main.showErrors(successHtml, $companyErrorContainer);
        };
        
        // company creation was not successful
        var errorCallback = function (errorHtml) {
            wfl.main.showErrors(errorHtml, $errorContainer);
        };
    
        $companyErrorContainer.html("");
        $errorContainer.html("");
        
        modalTablesPrivate.modalAjaxCalls($form, successCallback, errorCallback);
    };
    
    /**
     * invite a user
     */
    modalTablesPrivate.inviteUser = function () {
        var $modal = $("#modal-users--invite");
        var $form = $modal.find("form");
        var $errorContainer = $modal.find(".error-container");
        var $userErrorContainer = $("#user-error-container");
        
        // user invite was successful
        var successCallback = function (successHtml) {
            // reload table to show new elements
            modalTablesPrivate.reloadTable($modal);
    
            // give the user a feedback
            wfl.main.showErrors(successHtml, $userErrorContainer);
        };
        
        // user invite was not successful
        var errorCallback = function (errorHtml) {
            wfl.main.showErrors(errorHtml, $errorContainer);
        };
    
        $userErrorContainer.html("");
        $errorContainer.html("");
        
        modalTablesPrivate.modalAjaxCalls($form, successCallback, errorCallback);
    };
    
    /**
     * update a user / company
     */
    modalTablesPrivate.updateDataRow = function () {
        var $modal = $(".modalTable-update");
        var $errorContainer = $modal.find(".error-container");
        
        // user update was successful
        var successCallback = function (data) {
            modalTablesPrivate.reloadTable($modal);
        };
    
        // user update was not successful
        var errorCallback = function (errorHtml) {
            wfl.main.showErrors(errorHtml, $errorContainer);
        };
    
        /**
         * click on edit-button
         */
        $(".site-table").on("click", ".modalTable--update-data", function (e) {
            var $getCall = $.get(this.getAttribute("data-url"), {
               "idToUpdate": this.getAttribute("data-id-to-update")
            });

            $getCall.done(function (data, textStatus) {
                if (textStatus === "success") {
                    /**
                     * show modal
                     */
                    $modal.find(".modal-body").html(data);
                    $modal.modal();
                    
                    requestAnimationFrame(function () {
                        var $form = $modal.find("form");

                        try {
                            $form.yiiActiveForm("init");
                        } catch (exception) {
                            console.warn(exception);
                        }
                        
                        modalTablesPrivate.modalAjaxCalls($form, successCallback, errorCallback);
                    });
                }
            });
            
            $getCall.fail(function (xhr, textStatus, errorMessage) {
                console.log("textStatus", textStatus);
                console.warn(errorMessage);
            });
           
           e.preventDefault();
        });
    };
    
    /**
     * delete a user / company
     */
    modalTablesPrivate.deleteDataRow = function () {
        var $deleteModal = $("#deleteModal");
    
        $deleteModal.on("click", ".modalTable--delete-data", function () {
            var $postCall;
            
            $postCall = $.post(this.getAttribute("data-url"), {
                "idToDelete": this.getAttribute("data-id-to-delete")
            });

            $postCall.done(function (data, textStatus) {
                if (textStatus === "success") {
                    $deleteModal.modal("hide");
                    modalTablesPrivate.reloadTable();
                }
            });

            $postCall.fail(function (xhr, textStatus, errorMessage) {
                console.warn(errorMessage);
            });
        });
    };
    
    /**
     * reset form and error containers inside a modal when opening
     */
    modalTablesPrivate.resetForms = function () {
        $(".modal-modalTable--ajax").on("show.bs.modal", function () {
            var modal = this;
            var $modal = $(modal);
            
            $modal.find(".error-container").html("");
            modal.querySelector("form").reset();
        });
    };
    
    /**
     * reload pjax-container to refresh table
     *
     * @param $modal
     */
    modalTablesPrivate.reloadTable = function ($modal) {
        $.pjax.reload("#modalTable-pjax-container", {timeout: false});
    
        /**
         * if modal was defined, close it
         */
        if (typeof $modal !== "undefined") {
            $modal.modal("hide");
        }
    };
    
    /**
     * submit forms inside modal per ajax
     *
     * @param $form
     * @param successCallback
     * @param errorCallback
     */
    modalTablesPrivate.modalAjaxCalls = function ($form, successCallback, errorCallback) {
        var form = $form[0];
        var $postCall;
    
        if ($form.length <= 0) {
            return;
        }
        
        $form.on("beforeSubmit", function () {
            $postCall = $.post(form.action, $form.serialize());
    
            $postCall.done(function (data) {
                successCallback(data);
            });
    
            $postCall.fail(function (xhr) {
                errorCallback(xhr.responseText);
            });
        });
        
        $form.on("submit", function (e) {
            e.preventDefault();
        });
    };
    
    /**
     * Confirm-boxes can, depending on the browser, be disabled. So user´s could prevent themself from deleting somethng.
     * For that reason we are rebuilding the confirm-boxes to modals.
     * They all share the same modal, but content depend on the calling buttons.
     * This method handle the changes.
     *
     */
    modalTablesPrivate.handleDeleteModal = function () {
        $("#deleteModal").on("show.bs.modal", function (e) {
            var modal = e.target;
            var caller = e.relatedTarget;
            var confirmButton = modal.querySelector(".confirm-button");
    
            // hide tooltip
            $(caller).tooltip("hide");
    
            if (caller.hasAttribute("data-label")) {
                modal.querySelector(".modal-title").textContent = caller.getAttribute("data-label");
            }
    
            if (caller.hasAttribute("data-content")) {
                modal.querySelector(".modal-body").innerHTML = caller.getAttribute("data-content");
            }
    
            if (caller.hasAttribute("data-delete-class")) {
                confirmButton.classList.add(caller.getAttribute("data-delete-class"));
            }
    
            if (caller.hasAttribute("data-url")) {
                confirmButton.setAttribute("data-url", caller.getAttribute("data-url"));
            }
    
            if (caller.hasAttribute("data-id-to-delete")) {
                confirmButton.setAttribute("data-id-to-delete", caller.getAttribute("data-id-to-delete"));
            }
        });
    };
    
    modalTablesPrivate.init();
    
    return modalTablesPublic;
})();
