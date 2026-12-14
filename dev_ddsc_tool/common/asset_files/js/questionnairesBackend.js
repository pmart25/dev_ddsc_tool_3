"use strict";

wfl.questionnairesBackend = (function () {

    /** Filled by init function with current questionnaire id */
    var questionnaireId;

    /** Available urls for ajax requests */
    var ajaxUrl = {
        newQuestion: '/questions/create',
        updateQuestion: '/questions/update?id=:id',
        changeQuestionSort: '/questions/change-sort',
        listQuestions: '/questions',
        deleteQuestion: '/questions/delete',
        deleteQuestionCategory: '/questions/delete-category?id=:id',
    };

    var questionUpdateSortTimeout = 0;

    /**
     * Run on page init
     */
    var init = function () {
        var $questionModal = $("#questionModal");
        var $deleteModal = $("#deleteModal");
        var $questionnaireFormContainer = $(".questionnaire-form");
        var $document = $(document);
        
        // Save questionnaire id for later reference
        questionnaireId = $('#add-question-button').data('questionnaire-id');

        // Open modal with question form on button click
        $questionModal.on('show.bs.modal', questionModal);
        
        $questionModal.on("click", ".answer-delete", deleteAnswer);

        // Submit question post (create + update) on button click
        $questionModal.on('submit', '#questionForm', questionFormSubmit);

        // Handle answer type change in question form
        $questionModal.on('change', '[name="AnswerGroup[answer_type]"]', questionFormAnswerTypeChange);

        // Handle add new file button in question form
        $questionnaireFormContainer.on('click', '.addFile', questionFormAddFile);
        
        // Handle video upload for questionnaire
        $(".addVideo").on("click", questionnaireAddVideoRow);
        
        // Handle deleting of video row
        $questionnaireFormContainer.on("click", ".video-delete", questionnaireDeleteVideoRow);

        // Handle add new field button in question form
        $questionModal.on('click', '.addField', questionFormAddAnswerField);

        // Handle add new field button in question form
        $questionModal.on('click', '.addFieldUpdate', questionFormAddAnswerFieldUpdate);
        
        // Handle new child questionnaires
        $questionModal.on("click", ".add-child-questionnaire-item", addChildQuestionnaireToList);
        
        $document.on('input propertychange', '.question-card-sort', questionInputSortChange);
        $deleteModal.on("click", ".question-card-delete", deleteQuestion);
        $deleteModal.on("click", ".question-category-delete", deleteQuestionCategory);
        
        $(".create-questionnaire").on("click", createQuestionnaire);
        $(".update-questionnaire").on("click", createQuestionnaire);
        $deleteModal.on("click", ".questionnaire-delete", deleteQuestionnaire);

        // Handle visiblity rules in form
        $questionModal.on('click', '.addVisibilityRule', visibilityAddRule)
            .on('change', '.visibility-rule-question', visibilityHandleQuestionUpdate)
            .on('click', '.visibility-rule-delete', visibilityDeleteRule);
    
        // Handle delete modal
        $deleteModal.on("show.bs.modal", handleDeleteModal);
        $deleteModal.on("hidden.bs.modal", closeToolTip);
    };

    var getUUID = function () {
        return '_' + Math.random().toString(36).substr(2, 9);
    };

    /**
     * Opens modal with form
     *
     * @param e
     */
    var questionModal = function (e) {
        var $request;
        var $modal = $(this);
        var $button = $(e.relatedTarget);
        var questionId = $button.data('question-id');
        var questionIndex = $button.data("question-index");
        var modalTitle = wfl.translation.questionModalTitle;

        // Prepare ajax settings
        var ajaxSettings = {
            type: 'post'
        };
    
        wfl.main.resetErrors($modal.find(".error-container"));
        $modal.find('.modal-body').html("");

        // Check if question id exists
        if (!questionId) {
            // Get form for new question
            ajaxSettings["data"] = {
                "questionnaireId": $button.data("questionnaire-id")
            };
            $request = $.ajax(ajaxUrl.newQuestion, ajaxSettings);
        } else {
            // Get form to edit question
			ajaxSettings["data"] = {
                "questionnaireId": $button.data("questionnaire-id")
            };
            $request = $.ajax(ajaxUrl.updateQuestion.replace(':id', questionId), ajaxSettings);
        }
        
        if (questionIndex) {
            modalTitle += " " + questionIndex;
        }

        $request.done(function (data) {
            $modal.find('.modal-title').html(modalTitle);
            $modal.find('.modal-body').html(data);
            $modal.modal('handleUpdate');
            $modal.find("select[name^='questionVisibilityRules[update]']").select2({width: "100%", dropdownParent: $modal, dropdownAutoWidth: true});
        });
        
        $request.fail(function (xhr) {
            wfl.main.showErrors(xhr.responseText, $modal.find(".error-container"));
        });
    };

    /**
     * Submit question post (create + update) on button click
     *
     * @param e
     * @returns {boolean}
     */
    var questionFormSubmit = function (e) {
        var $request;
        var ajaxSettings;

        var $form = $(this);
        var $modalBody = $form.parents('.modal-body');
        var $modal = $modalBody.parents('.modal');

        var ajaxUrl = $form.attr('action');
        var formData = $form.serializeArray();
    
        // Prevent submit
        e.preventDefault();

        // Add uploaded files to form data
        $.each($form.find('input[type="file"]'), function(i, tag) {
            $.each($(tag)[0].files, function(i, file) {
                formData.push({name: 'uploadedFiles[]', value: file.name});
            });
        });

        formData.push({ name: 'save', value : 1 });
        formData.push({ name: 'questionnaireId', value: questionnaireId });

        // Prepare request options
        ajaxSettings = {
            type: 'post',
            data: formData
        };

        // Perform request
        $request = $.ajax(ajaxUrl, ajaxSettings);

        $request.done(function (data, textStatus) {
            $modal.modal('toggle');

            // Reload questions list
            reloadQuestionsList();
        });

        $request.fail(function (jqXHR) {
            wfl.main.showErrors(jqXHR.responseText, $modal.find(".error-container"));
        });

        return false;
    };

    /**
     * Handle change of answer type in question form
     */
    var questionFormAnswerTypeChange = function () {
        var $answerFields = $('.answer-fields');
        var $textFieldOptions = $('.text-field-options');
        var answerType = parseInt($(this).val());
        var multiFieldAnswerTypes = $answerFields.data('multiple-fields');

        // Check if can have multiple fields
        if (multiFieldAnswerTypes.indexOf(answerType) === -1) {
            $answerFields.removeClass('active');
            $textFieldOptions.addClass('active');
        } else if (!$answerFields.hasClass('active')) {
            $answerFields.addClass('active');
            $textFieldOptions.removeClass('active');
        }
    };

    /**
     * Handle add new file button in question form
     */
    var questionFormAddFile = function () {
        var $button = $(this);
        var $fileTemplate = $(document).find('.file-template');

        // Clone template
        var $fileTemplateClone = $fileTemplate.clone();
        var inputElement = $fileTemplateClone[0].querySelector("input");

        $fileTemplateClone.removeClass('file-template hidden');
        inputElement.removeAttribute("disabled");

        // Add clone to list
        $button.before($fileTemplateClone);
    };
    
    /**
     * add video row to questionnaire introduction
     */
    var questionnaireAddVideoRow = function () {
        var $button = $(this);
        var $template = $(document).find(".video-template");
        var $newRow = $template.clone();
        
        $newRow.removeClass("video-template hidden");
        $newRow.find("input").val("");
        
        $button.before($newRow);
    };
    
    /**
     * delete video from questionnaire introduction
     */
    var questionnaireDeleteVideoRow = function () {
        var $button = $(this);
        
        $button.parent().remove();
    };

    /**
     * Handle add new field button in question form
     */
    var questionFormAddAnswerField = function () {
        
        
        var $button = $(this);
        var $answerFields = $button.parents('.answer-fields');
        var fieldTemplate = document.querySelector('.field-template');
        var fieldOptionClone = fieldTemplate.cloneNode(true);
        var answerField = fieldOptionClone.querySelector(".answer-field");
        var dropDownMenu = fieldOptionClone.querySelectorAll(".dropdown-menu");
        var userUploadHelpField = fieldOptionClone.querySelector(".user-upload-help-text");
        var checkBoxes = $(dropDownMenu).find("input[type='checkbox'], input[type='radio']");

                
        var messageAnswerField = fieldOptionClone.querySelector(".message-answer-field");
        var messageAnswerHelp = fieldOptionClone.querySelector(".message-user-upload-help-text");
    
        //add uuid - needed for adding references to field questionnaires assignments
        var uuid = getUUID();
        
        // change name of answer field, add field-id and reset value
        answerField.name = answerField.name.replace("__new__", uuid);
        answerField.setAttribute("data-field-id", uuid);
        userUploadHelpField.name = userUploadHelpField.name.replace("__new__", uuid);
        messageAnswerField.name = messageAnswerField.name.replace("__new__", uuid);
        messageAnswerHelp.name = messageAnswerHelp.name.replace("__new__", uuid);
    
        // reset checked options in dropDown and change name
        for (var i = checkBoxes.length - 1; i >= 0; i--) {
            if (checkBoxes[i].checked) {
                checkBoxes[i].checked = false;
            }
    
            checkBoxes[i].name = checkBoxes[i].name.replace("__new__", uuid);
        }
    
        // empty list of selected child questionnaires
        fieldOptionClone.querySelector(".selected-child-questionnaires").innerHTML = "";
        
        // remove template classes
        fieldOptionClone.classList.remove("field-template");
        fieldOptionClone.classList.remove("hidden");
        
        answerField.removeAttribute("disabled");
        
        $answerFields.find(".field-options").before(fieldOptionClone);
        
        answerField.focus();
    };
    

    /**
     * Handle add new field button in question form
     */
     var questionFormAddAnswerFieldUpdate = function () {
        
        console.log ("I am here field update");
        var $button = $(this);
        var $answerFields = $button.parents('.answer-fields');
        var fieldTemplate = document.querySelector('.field-template');
        var fieldOptionClone = fieldTemplate.cloneNode(true);
        var answerField = fieldOptionClone.querySelector(".answer-field");
        var dropDownMenu = fieldOptionClone.querySelectorAll(".dropdown-menu");
        var userUploadHelpField = fieldOptionClone.querySelector(".user-upload-help-text");
        var checkBoxes = $(dropDownMenu).find("input[type='checkbox'], input[type='radio']");

                
        var messageAnswerField = fieldOptionClone.querySelector(".message-answer-field");
        var messageAnswerHelp = fieldOptionClone.querySelector(".message-user-upload-help-text");
    
        //add uuid - needed for adding references to field questionnaires assignments
        var uuid = getUUID();
        
        // change name of answer field, add field-id and reset value
        answerField.name = answerField.name.replace("__new__", uuid);
        answerField.setAttribute("data-field-id", uuid);
        userUploadHelpField.name = userUploadHelpField.name.replace("__new__", uuid);
        //messageAnswerField.name = messageAnswerField.name.replace("__new__", uuid);
        //messageAnswerHelp.name = messageAnswerHelp.name.replace("__new__", uuid);
    
        // reset checked options in dropDown and change name
        for (var i = checkBoxes.length - 1; i >= 0; i--) {
            if (checkBoxes[i].checked) {
                checkBoxes[i].checked = false;
            }
    
            checkBoxes[i].name = checkBoxes[i].name.replace("__new__", uuid);
        }
    
        // empty list of selected child questionnaires
        fieldOptionClone.querySelector(".selected-child-questionnaires").innerHTML = "";
        
        // remove template classes
        fieldOptionClone.classList.remove("field-template");
        fieldOptionClone.classList.remove("hidden");
        
        answerField.removeAttribute("disabled");
        
        $answerFields.find(".field-options").before(fieldOptionClone);
        
        answerField.focus();
    };


    /**
     * Delete an additional answer field
     *
     * @param e
     */
    var deleteAnswer = function (e) {
        var fieldOption = e.target.parentNode;
        fieldOption.parentNode.removeChild(fieldOption);
    };
    
    var addChildQuestionnaireToList = function () {
        var checkbox = this;
        var $checkbox = $(checkbox);
        var $dropDownMenu = $checkbox.closest(".dropdown-menu");
        var $selectedChildQuestionnaires = $dropDownMenu.find(".add-child-questionnaire-item").filter(":checked");
        var childrenList = $checkbox.closest(".field-option").find(".selected-child-questionnaires")[0];
        var textTemplate = document.createElement("span");
    
        childrenList.innerHTML = "";
        textTemplate.className = "child-questionnaire";
        
        $selectedChildQuestionnaires.each(function () {
            var clone = textTemplate.cloneNode();
            clone.textContent = this.nextElementSibling.querySelector(".label-text").textContent;
            childrenList.appendChild(clone);
        });
    }

    /**
     * Reload questions list
     */
    var reloadQuestionsList = function () {
        var $request;
        var $questionsContainer = $('#questions-container');
        var questionnaireId = $('.questionnaire-form').data('id');

        // Prepare ajax settings
        var ajaxSettings = {
            type: 'post',
            data: {
                questionnaireId: questionnaireId
            }
        };

        // Get questions list
        $request = $.ajax(ajaxUrl.listQuestions, ajaxSettings);

        $request.done(function (data) {
            $questionsContainer.html(data);
        });
    };
    
    /**
     * delete a question from a questionnaire
     */
    var deleteQuestion = function () {
        var caller = this;
    
        if (!caller.hasAttribute("data-question-id")) {
            return;
        }
    
        // delete question
        let url = ajaxUrl.deleteQuestion + "?id=" + caller.getAttribute("data-question-id");

        if (caller.hasAttribute("data-questionnaire-id")) {
            url += "&questionnaireId=" + caller.getAttribute("data-questionnaire-id");
        }

        handleDeleteModalAction(url, function () {
            $(document).find(".question-card").filter("[data-question-id='"
                + caller.getAttribute("data-question-id")
                + "']").remove();

            if (document.getElementById("modalTable-pjax-container") !== null) {
                $.pjax.reload("#modalTable-pjax-container", {timeout: false}).done(function () {
                    $("#deleteModal").modal("hide");
                });
            }
            else
            {
                $("#deleteModal").modal("hide");
            }
    
            // toDo: [stefan] Question-Counter muss aktualisiert werden
        });
    };
    
    /**
     * Delete a category
     */
    var deleteQuestionCategory = function () {
        var caller = this;

        handleDeleteModalAction(caller.getAttribute("data-url"), function () {
            // Reload questionnaires list
            if (document.getElementById("#modalTable-pjax-container") !== null) {
                $.pjax.reload("#modalTable-pjax-container", {timeout: false});
            }
            // hide modal
            $("#deleteModal").modal("hide");
        });
    };
    
    /**
     * create a questionnaire
     */
    var createQuestionnaire = function () {
        var form = document.getElementById("questionnaireForm");
        var $form = $(form);
        var $errorContainer = $(".questionnaire-container").find(".error-container").first();
        var formData = new FormData();
        var formParams = $form.serializeArray();
        var $request;
        
        $form.find("input[type='file']").each(function () {
           formData.append(this.name, this.files[0].name);
        });
        
        formParams.forEach(function (input) {
            formData.append(input.name, input.value);
        });
        
        $request = $.ajax({
            type: "POST",
            url: form.action,
            data: formData,
            processData: false,
            contentType: false
        });
        
        $request.done(function (data) {
            var pjaxContainerId = "questionnaires-files-pjax-container";
            
            if (document.getElementById(pjaxContainerId) !== null) {
                $.pjax.reload("#" + pjaxContainerId, {timeout: false});
            }
            
            // show success message
            wfl.main.showErrors(data, $errorContainer);
        });
    
        $request.fail(function (xhr) {
            wfl.main.showErrors(xhr.responseText, $errorContainer);
        });
    };
    
    /**
     * Delete a questionnaire
     */
    var deleteQuestionnaire = function () {
        var caller = this;
        
        handleDeleteModalAction(caller.getAttribute("data-url"), function () {
            if (document.getElementById("questionnaires-pjax-container") !== null) {
                $.pjax.reload("#questionnaires-pjax-container", {timeout: false}).done(function () {
                    $("#deleteModal").modal("hide");
                });
            }
            else
            {
                $("#deleteModal").modal("hide");
            }
        });
    };

    /**
     * Triggered on click of add button in visibility rules part of question form
     *
     */
    var visibilityAddRule = function () {
        // Get needed elements
        var $container = $(this).parent('.visibility-rules');
        var $template = $(document).find('.visibility-rule-template');

        var uid = getUUID();

        // Clone template
        var $newRule = $template.clone();
        $newRule.removeClass('visibility-rule-template hidden');

        // Display first answer field select
        $newRule.find('.visibility-answer-field').first().removeClass('hidden');

        // Insert uid in all fields
        var $newRuleContent = $newRule.html().replace(/__UID__/g, uid);
        $newRule = $newRule.html($newRuleContent);
        $newRule.find("select").attr("id", uid);

        $newRule.attr("data-visibility-rule-id", uid);

        // Append rule to form
        $(this).before($newRule);
        $(`select#${uid}`).select2({width: "100%", dropdownParent: $container, dropdownAutoWidth: true});
    };

    /**
     * Triggered on change of question select in visibility rules part of question form
     * Changed the options of the field dropdown -> show answer of selected question
     *
     */
    var visibilityHandleQuestionUpdate = function () {
        // Get needed elements
        var $questionSelect = $(this);
        var $visibilityRule = $questionSelect.closest('.visibility-rule');
        var $dropDown = $visibilityRule.find(".options-dropdown");
        var dropDown = $dropDown[0];
        var optionTemplate = $visibilityRule.find(".dropdown-item")[0].cloneNode(true);
        var checkedInputs = optionTemplate.querySelector("input:checked");
        var visibilityRuleId = $visibilityRule.data("visibility-rule-id");
        var inputName = "questionVisibilityRules";

        // Get selected question id
        var selectedQuestionId = $questionSelect.val();

        dropDown.innerHTML = "";

        if ($visibilityRule.data("create")) {
            inputName += "[create]";
        } else {
            inputName += "[update]";
        }

        inputName += "[" + visibilityRuleId + "][answer_field_id]";

        optionTemplate.querySelector("input").name = inputName;
        
        // remove this event-listener, because only options of question-dropdown should trigger it
        optionTemplate.querySelector("input").classList.remove("visibility-rule-question");
       
        // de-check all checked inputs. we want them "fresh"
        if (checkedInputs !== null) {
            optionTemplate.querySelector("input:checked").checked = false;
        }

        // show default placeholder of dropdown
        $dropDown.siblings(".dropdown-toggle").find(".dropdown-text").html(wfl.translation.visibilityFieldOption);
        
        // iterate all answer for selected question and add them as option to field-dropdown
        wfl.questionsArray[selectedQuestionId].forEach(function (questionAnswers) {
            var clone = optionTemplate.cloneNode(true);
            var input = clone.querySelector("input");
            input.value = questionAnswers.id;
            clone.querySelector("label").textContent = questionAnswers.title;
            dropDown.appendChild(clone);
        });

    };

    /**
     * Triggered on delete visibility rule button click
     *
     * @param e
     */
    var visibilityDeleteRule = function (e) {
        var $button = $(this);
        var $rule = $button.parents('.visibility-rule');

        $rule.remove();
    };

    
    /**
     * Handle change of sort input of a question
     */
    var questionInputSortChange = function (e) {
        var $input = $(this);
        var val = $input.val();
        
        $input.val(val.replace(/[^\d]+/g, ''));
        
        if ($input.val() === val) {
            if (questionUpdateSortTimeout) {
                clearTimeout(questionUpdateSortTimeout);
            }
            
            questionUpdateSortTimeout = setTimeout(function () {
                questionUpdateSort($input);
            }, 500);
        }
    };
    
    /**
     * Save the new sort order of a question
     */
    var questionUpdateSort = function ($input) {
        var questionId = $input.data('question-id');
		var questionnaireId = $input.data('questionnaire-id');
        var value = $input.val();

        var ajaxSettings = {
            type: 'post',
            data: {
                sort: value
            }
        };
        
        var $request = $.ajax(ajaxUrl.changeQuestionSort  + '?id=' + questionId + '&Qid=' + questionnaireId, ajaxSettings);

        $request.done(function (data) {
        });
        
        $request.fail(function (jqXHR, textStatus, errorThrown ) {
            alert('Fehler beim Speichern');
        });
    };
    
    /**
     * Confirm-boxes can, depending on the browser, be disabled. So user´s could prevent themself from deleting somethng.
     * For that reason we are rebuilding the confirm-boxes to modals.
     * They all share the same modal, but content depend on the calling buttons.
     * This method handle the changes.
     *
     * @param e
     */
    var handleDeleteModal = function (e) {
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
        
        if (caller.hasAttribute("data-question-id")) {
            confirmButton.setAttribute("data-question-id", caller.getAttribute("data-question-id"));
        }
		
		if (caller.hasAttribute("data-questionnaire-id")) {
            confirmButton.setAttribute("data-questionnaire-id", caller.getAttribute("data-questionnaire-id"));
        }
        
        if (caller.hasAttribute("data-delete-class")) {
            confirmButton.classList.add(caller.getAttribute("data-delete-class"));
        }
        
        if (caller.hasAttribute("data-url")) {
            confirmButton.setAttribute("data-url", caller.getAttribute("data-url"));
        }
    };
    
    /**
     * For some unknown reason the tooltip of the call button re-appear after closing the modal.
     * So we have to close manually all tooltips who are reopening.
     */
    var closeToolTip = function () {
        requestAnimationFrame(function () {
            $("[data-tooltip]").tooltip("hide");
        });
    }
    
    /**
     * Logic for deleting a questionnaire, question, user or company are the same, so ...DRY
     *
     * @param url
     * @param successCallback
     */
    var handleDeleteModalAction = function (url, successCallback) {
        var $request;
        var ajaxSettings = {
            type: "post"
        };
        var $errorContainer = $("#deleteModal").find(".error-container");
    
        wfl.main.resetErrors($errorContainer);
    
        if (!url) {
            return;
        }
        
        // start delete ajax-call
        $request = $.ajax(
            url,
            ajaxSettings
        );
    
        $request.done(successCallback);
    
        $request.fail(function (xhr) {
            wfl.main.showErrors(xhr.responseText, $errorContainer);
        });
    }
    
    init();
})();
