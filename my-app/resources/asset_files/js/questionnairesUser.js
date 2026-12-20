"use strict";

wfl.questionnairesUser = (function () {

    /** Available urls for ajax requests */
    var ajaxUrl = {
        updateAnswer: '/answers/update',
        assignUser: '/questionnaires/assign-user?id=:id'
    };
    
    var video;

    /**
     * Run on page init
     */
    var init = function () {
        var $document = $(document);
        var $questionsForm = $("#questionnaireForm");
        var $questionCardFieldContainer = $(".question-card-field");
        var $questionnaireFormContainer = $(".questionnaire-form");
    
        // Open modal with video on button click
        $questionsForm.on("show.bs.modal", "#questions-video-modal", showVideo);
    
        // pause video if modal get closed
        $questionsForm.on("hidden.bs.modal", "#questions-video-modal", stopVideo);

        // Open modal with information text on button click
        $questionsForm.on("show.bs.modal", "#questions-info-modal", showInfo);
        
        // show uploaded files in modal
        $document.on("show.bs.modal", "#questions-files-modal", showFiles);
    
        // save the answer given by user
        $document.on('click', '.answer-save', saveUserAnswer);
    
        // reopen finished answer
        $document.on("click", ".question-finished", reOpenAnswer);

        // Load content into activity protocol modal
        $document.on('click', '.modal-company--history--button', showActivityProtocol);
        
        // Open modal with form to assign user to a questionnaire
        $("#questionnaire-index").on('click', '.questionnaire-assign-user', showAssignUserModal);
    
        // Questionnaire assignment form submit
        $('#questionnaireAssignModal').on('submit', 'form', submitAssignUserModal);

        // Load create questionnaire from template form
        $document.on('show.bs.modal', '#modal-create--questionnaire--from-template', updateFromTemplateForm);
        $document.on('submit', '#modal-create--questionnaire--from-template form', submitFromTemplateForm);

        // change events for answer selection
        $questionCardFieldContainer.on('change', 'input[type="checkbox"]', updateAnswerFileUploadContentVisibility);
        // radio selection
        $questionCardFieldContainer.on('change', 'input[type="radio"]', updateAnswerFileUploadContentVisibility);
        // dropdown selection - is done internally with radio input fields
        $questionCardFieldContainer.on('change', 'input[type="radio"]', updateAnswerFileUploadContentVisibility);

        // Handle file upload in question form
        $questionnaireFormContainer.on('change', 'input[type=\'file\']', questionFormInputFileChange);
        $questionnaireFormContainer.on('click', '.btn-file-upload', questionFormUploadFile);
        $questionnaireFormContainer.on('click', '.btn-file-delete', questionFormDeleteFile);
        $questionnaireFormContainer.on("click", ".deleteFile", questionFormDeleteFile);

        // update visibilit for user file info for each question
        $questionnaireFormContainer.find('.question-card-field').each(function() {
            updateAnswerFileUploadContentVisibility(null, $(this));
        });

        $questionnaireFormContainer.find('.question-card').each(function() {
            const questionCard = $(this);
            const radioButtons = questionCard.find("input[type='radio']:not(.dropdown-radio)");
            const resetButton = questionCard.find("button.reset-button");
            const saveButton = questionCard.find(".answer-save");

            if (radioButtons.is(':checked')) {
                resetButton.removeClass("hidden");
            } else {
                resetButton.addClass("hidden");
            }

            radioButtons.on("change", function() {
                resetButton.removeClass("hidden");
            });

            resetButton.on("click", function() {
                radioButtons.prop('checked', false);
                radioButtons.find('[data-default]').prop('checked', true);
                resetButton.addClass("hidden");
                saveButton.click();
            });
        });

        $('#back-to-overview-link').on('click', checkAnswers);
    };

    const checkAnswers = function (e) {
        const openQuestions = $('.question-card:visible:not(.question-finished)');

        if (openQuestions.length > 0 && !window.confirm("Es wurden nicht alle Fragen beantwortet, wollen Sie wirklich zurück?"))
        {
            e.preventDefault();
        }
    }

    /**
     * Removes a file form the question form
     *
     * @param e
     */
    var questionFormDeleteFile = function (e) {
        var $button = $(e.currentTarget);
        var $row = $button.closest('.row');
        var $container = $row.parents('.question-card-field');
        var $progressBar = $container.find('.progress-bar');
        var $success = $container.find('.file-success');
        var $request;
        var ajaxSettings = {
            type: "post"
        };
        var $errorContainer = $button.closest("form").find(".error-container");
        // get container because we cant get it when row is removed
        var $questionfieldContainer = $button.parents('div.question-card-field');

        wfl.main.resetErrors($errorContainer);

        if ($button.data('target')) {
            $request = $.ajax($button.data('target'), ajaxSettings);

            $request.done(function () {
                $row.remove();

                // enable user file upload now that existing file was removed
                updateAnswerFileUploadContentVisibility(e, $questionfieldContainer);

                // Reset upload field
                var $fileUploadField = $container.find('input[name^="saveFile[]"]');
                var $fileIdField = $container.find('input[name^="Question[saveFileTitle][]"]');
                var $fileLabel = $container.find('.custom-file-label')

                $fileUploadField.val('');
                $fileIdField.val('');
                $fileLabel.html($fileLabel.data('default'));

                // Reset upload indicator
                $success.addClass('invisible');
                $progressBar.removeClass("bg-success").css('width', 0);
            });

            $request.fail(function (xhr) {
                wfl.main.showErrors(xhr.responseText, $errorContainer);
            });
        } else {
            // only remove row if not needed - upload content still needed when removing question user files
            if(!$button.data('permanent')) {
                $row.remove();
            }
        }
    };

    /**
     * Set the visibility for user file Upload container depending on selected answers
     *
     * @param event
     * @param $questionfieldContainer optional
     *
     */
    var updateAnswerFileUploadContentVisibility = function (event, $questionfieldContainer) {

        var $questionCardFieldContainer = null;
        if ($questionfieldContainer) {
            $questionCardFieldContainer = $questionfieldContainer;
        } else {
            var $clickedElement = $(event.currentTarget);
            $questionCardFieldContainer = $clickedElement.parents('div.question-card-field');
        }

        // get field type of answer to check for selected answer
        var dataFieldType = $questionCardFieldContainer.find('.answer-group-container').data('field-type');

        var selectedInputFields = null;
        // get selected fields by type
        if(dataFieldType === 1) {
            selectedInputFields = $questionCardFieldContainer.find('input');
        } else if (dataFieldType === 3) {
            selectedInputFields = $questionCardFieldContainer.find('input[type="radio"]:checked');
        } else if (dataFieldType === 4) {
            selectedInputFields = $questionCardFieldContainer.find('input[type="radio"]:checked');
        } else if (dataFieldType === 5) {
            selectedInputFields = $questionCardFieldContainer.find('input[type="checkbox"]:checked');
        }

        var uploadEnabled = false;
        // check in case file already was uploaded before
        var alreadyUploadedFileId = $questionCardFieldContainer.find('div.file-entry').data('file');

        // check selected fields for upload option only if there is no file uploaded already
        var selectedAnswerFieldIds = [];
        if (selectedInputFields && !alreadyUploadedFileId) {
            selectedInputFields.each(function(index) {
                if($(this).data('upload-requirement')) {
                    uploadEnabled = true;
                    selectedAnswerFieldIds.push($(this).data('field-id'));
                }
            });
        }

        // show / hide upload content depending on chosen answers
        if (uploadEnabled) {
            $questionCardFieldContainer.find('.file-upload-container').show();

            // handle upload info text visibility
            if (dataFieldType != 1) {
                $questionCardFieldContainer.find('.file-upload-info li').each(function() {
                    if ($.inArray($(this).data('field-id'), selectedAnswerFieldIds) > -1) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            }
        } else {
            $questionCardFieldContainer.find('.file-upload-container').hide();
        }
    };

    /**
     * Uploads a file in question form
     *
     * @param e
     */
    var questionFormUploadFile = function (e) {
        var $button = $(e.currentTarget);
        var $row = $button.closest('.row');
        var token = document.querySelector('meta[name="csrf-token"]').content;
        var $errorContainer = $("#questionModal").find(".error-container");

        var $input = $row.find('.file-upload-select:first-child');
        var $progressBar = $row.find('.progress-bar');

        var file = $input[0].files[0];

        var xhr = new XMLHttpRequest();

        var data = new FormData();
        data.append("file", file);
        data.append("type", file.name);

        wfl.main.resetErrors($errorContainer);

        xhr.addEventListener("readystatechange", function(a) {
            var response, $success;

            if(xhr.readyState === 4) {
                if (xhr.status === 200) {
                    response = JSON.parse(xhr.response);
                    $success = $row.find('.file-success');
                    $success.removeClass('invisible');

                    $progressBar.removeClass("bg-danger");
                    $progressBar.addClass("bg-success");

                    $input.parent().find('.file-id-input').val(response.id);
                    $button.attr('disabled', true);
                } else {
                    response = xhr.response;
                    $progressBar.removeClass("bg-success");
                    $progressBar.addClass("bg-danger");
                    wfl.main.showErrors(response, $errorContainer);
                }
            }
        });

        xhr.upload.addEventListener("progress", function(e) {
            var status_progress;

            if(e.lengthComputable) {
                status_progress = Math.round(e.loaded * 100 / e.total);

                $progressBar.css("width", status_progress + "%")
                    .attr("aria-valuenow", status_progress);
            }
        });

        xhr.upload.addEventListener("error", function(e) {
            wfl.main.showErrors(wfl.translation.uploadError, $errorContainer);
        });

        xhr.upload.addEventListener("abort", function(e) {
            wfl.main.showErrors(wfl.translation.uploadAbort);
        });

        xhr.open("POST", $button.data('target'));
        xhr.setRequestHeader('X-CSRF-TOKEN', token);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.send(data);
    };

    /**
     * Handle change of input file in question form
     *
     * @param e
     */
    var questionFormInputFileChange = function (e) {
        var input_value = this.files[0].name;

        var $input = $(e.currentTarget);
        var $row = $input.closest('.row');

        var $label = $row.find('.custom-file-label');
        var $button = $row.find('.btn');

        $label.html(input_value);
        $button.removeAttr('disabled');
    };
    
    /**
     * Open modal with assign user form
     *
     */
    var showAssignUserModal = function () {
        // Prepare variables
        var $modal = $('#questionnaireAssignModal');
        var $button = $(this);
        var questionnaireId = $button.data('id');
        var ajaxSettings = {
            type: "post"
        };
        var datePickerContainer = ".questionnaire-container";
        
        // Perform request
        var $request = $.post(ajaxUrl.assignUser.replace(':id', questionnaireId), ajaxSettings);
        
        // Clean modal
        $modal.find('.modal-body').html("");
        
        // Handle response
        $request.done(function (data) {
            $modal.find('.modal-body').html(data).modal('handleUpdate');
            
            requestAnimationFrame(function () {
                // pickadate doesn´t remove old instances, so we have to do it
                $(document).find(datePickerContainer).find(".picker").remove();
                
                $modal.find(".assign-datepicker").pickadate({
                    container: datePickerContainer,
                    format: "dd.mm.yyyy"
                });
            });
        });
    };
    
    /**
     * Save questionnaire user assignment
     *
     * @param e
     */
    var submitAssignUserModal = function (e) {
        var $request;
        var ajaxSettings;
        
        var $form = $(this);
        var $modalBody = $form.parents('.modal-body');
        var $modal = $modalBody.parents('.modal');
        
        var ajaxUrl = $form.attr('action');
        var formData = $form.serializeArray();
        
        // Prevent submit
        e.preventDefault();
        
        formData.push({ name: 'save', value : 1 });
        
        // Prepare request options
        ajaxSettings = {
            type: 'post',
            data: formData
        };
        
        // Perform request
        $request = $.ajax(ajaxUrl, ajaxSettings);
        
        $request.done(function (data, textStatus) {
            $modal.modal('toggle');
            
            // Reload questionnaires list
            $.pjax.reload("#questionnaires-pjax-container", {timeout: false});
        });
        
        $request.fail(function (jqXHR) {
            wfl.main.showErrors(jqXHR.responseText, $modal.find(".error-container"));
        });
        
        return false;
    };
    
    /**
     * load video if opening video modal
     *
     * @param e
     */
    var showVideo = function (e) {
        var caller = e.relatedTarget;
        var modal = this;
        var modalBody = modal.querySelector(".modal-body");
        var videoToCall;
        var options = {};
        
        if (!caller.hasAttribute("data-video")) {
            return;
        }
        
        videoToCall = caller.getAttribute("data-video");
        
        if (isNaN(parseInt(videoToCall))) {
            options["url"] = videoToCall;
        } else {
            options["id"] = parseInt(videoToCall);
        }
		options["dnt"] = 1;
        
        if (modalBody.firstElementChild) {
            video.destroy();
        }
        
        video = new Vimeo.Player(modalBody, options);
    };
    
    /**
     * pause video if modal get closed
     */
    var stopVideo = function () {
        video.pause();
    };
    
    /**
     * show uploaded files in file-modal
     *
     * @param e
     */
    var showFiles = function (e) {
        var caller = e.relatedTarget;
        var modal = this;
        var modalBody = modal.querySelector(".modal-body");
        var files;
        var i = 0;
        var htmlString = "<ul class=\"list-unstyled\">";
        
        modalBody.innerHtml = "";
        
        if (!caller.hasAttribute("data-files")) {
            return;
        }
        
        files = JSON.parse(caller.getAttribute("data-files"));
        
        for (i; i < files.length; i++) {
            htmlString += "<li>"
                + "<a href='" + files[i].target + "'"
                + " target='_blank' rel='noopener noreferrer'>"
                + files[i].name + "</a></li>";
        }
        
        htmlString += "</ul>";
        
        modalBody.innerHTML = htmlString;
    };

    /**
     * show information text Modal for this question
     *
     * @param e
     */
    var showInfo = function (e) {
        var caller = e.relatedTarget;
        var modal = this;
        var modalBody = modal.querySelector(".modal-body");
        var files;
        var i = 0;
        var htmlString = "";
        
        modalBody.innerHtml = "";
        
        if (!caller.hasAttribute("data-info")) {
            return;
        }
        htmlString = caller.getAttribute("data-info");
        
        modalBody.innerHTML = htmlString;
    };
    
    /**
     * Insert view data into activity protocol modal in questionnaires list
     *
     * @param e
     */
    var showActivityProtocol = function (e) {
        var $button = $(this);
        var $modal = $(document).find($button.data('target'));
        var $modalBody = $modal.find('.modal-body');
        var $errorContainer = $modal.find(".error-container");

        var dataUrl =  $button.data('url');

        wfl.main.resetErrors($errorContainer);
        $modalBody.html("");

        // Load data
        var ajaxSettings = { type: 'post' };

        // Get questions list
        var $request = $.ajax(dataUrl, ajaxSettings);

        $request.done(function (data) {
            $modalBody.html(data);
        });

        $request.fail(function ( jqXHR, textStatus, errorThrown ) {
            wfl.main.showErrors(jqXHR.responseText, $errorContainer);
        });

    };
    
    /**
     * Handle functionality for saving answers given by user.
     * Data is sent via ajax to server
     */
    var saveUserAnswer = function () {
        var $request;
        var $questionParent = $(this).parents('.question-card');
        var $answerGroupContainer = $questionParent.find('.answer-group-container');
        var groupId = $answerGroupContainer.data('group-id');
        var questionnaireId = $('.questionnaire-form').data('id');
        var fieldType = $answerGroupContainer.data('field-type');
        var $fileIdField = $questionParent.find('input[name^="saveFile"]');
        var fileId = $fileIdField.val();
        var $errorContainer = $questionParent.find(".error-container");

        // validate answered data
        var validationErrors = validateAnswer(fieldType, $answerGroupContainer);

        // get value
        var answerValues = getAnswerValues(fieldType, $answerGroupContainer);
        var ajaxSettings = {
            type: 'post',
            data: {
                answers: answerValues,
                fieldType: fieldType,
                questionnaireId: questionnaireId,
                groupId: groupId,
                fileId: fileId
            }
        };
        
        wfl.main.resetErrors($errorContainer);
        
        if(validationErrors.error) {
            // toDo: [stefan] richtigen Error-Container zusammen (wie widgets/error.php)
            wfl.main.showErrors(validationErrors.msg, $errorContainer);
            return false;
        }
        
        // Get questions list
        $request = $.ajax(ajaxUrl.updateAnswer, ajaxSettings);
        $request.done(function (data) {
            var $questionCards = $(".question-card");

            // Validate upload; if required upload is missing, don't mark question as answered
            var uploadErrors = validateFileUploadByAnswer(fieldType, $answerGroupContainer);

            if (data.answers.length > 0 && uploadErrors.error === 0) {
                $questionParent.addClass("question-finished");
            }
            
            if ($("#questionnaire-view").length > 0) {
                if (data.show.length > 0) {
                    // array mit question id´s
                    data.show.forEach(function (questionId) {
                        $questionCards.filter("[data-question-id='" + questionId + "']").show();
                    });
                }
                
                if (data.hide.length > 0) {
                    // array mit question id´s
                    data.hide.forEach(function (questionId) {
                        $questionCards.filter("[data-question-id='" + questionId + "']").hide();
                    });
                }
            }

            // update user file view
            if(data.uploadedFile) {
                // view of uploaded file
                $questionParent.find('.uploaded-user-files').append(data.uploadedFile);
                // hide upload container because file is already uploaded
                $questionParent.find('.file-upload-container').hide();
                $fileIdField.val('');
            }
        });
        
        $request.fail(function (jqXHR, textStatus, errorThrown) {
            wfl.main.showErrors(jqXHR.responseText, $errorContainer);
        });
        
        return false;
    };

    /**
     * Validates answered data
     *
     * @param fieldType
     * @param $answerGroupContainer
     */
    function validateAnswer(fieldType, $answerGroupContainer)
    {
        return validateValueByAnswerType(fieldType, $answerGroupContainer);
    }

    /**
     * Checks if file upload is required and validates this for the answer
     *
     * @param fieldType
     * @param $answerGroupContainer
     */
    function validateFileUploadByAnswer(fieldType, $answerGroupContainer)
    {
        var validateErrors = {'error': 0};
        var $questionFieldContainer = $answerGroupContainer.parents('div.question-card-field');
        var value = $answerGroupContainer.find('input').val();

        // If is admins answer no need to validate; they can't uploading anything as answer
        if (!$questionFieldContainer.find('.file-upload-container').length) {
            return validateErrors;
        }

        // validate required file upload
        var selectedInputFields = undefined;

        // get selected fields by type
        if(fieldType === 1) {
            selectedInputFields = $questionFieldContainer.find('input');
        } else if (fieldType === 3) {
            selectedInputFields = $questionFieldContainer.find('input[type="radio"]:checked');
        } else if (fieldType === 4) {
            selectedInputFields = $questionFieldContainer.find('input[type="radio"]:checked');
        } else if (fieldType === 5) {
            selectedInputFields = $questionFieldContainer.find('input[type="checkbox"]:checked');
        }

        var requiredUpload = false;
        // check selected fields for upload requirement
        if (selectedInputFields) {
            selectedInputFields.each(function( index ) {
                if($(this).data('upload-requirement') === 2) {
                    requiredUpload = true;
                    return false;
                }
            });
        }

        // get file id if new file was uploaded
        var fileId = $questionFieldContainer.find('input[name^="saveFile"]').val();
        // check in case file already was uploaded before
        var alreadyUploadedFileId = $questionFieldContainer.find('div.file-entry').data('file');

        if (requiredUpload && !fileId && !alreadyUploadedFileId) {
            validateErrors.error = 1;
            validateErrors.msg = wfl.translation.inputErrorUploadRequired;
        }

        return validateErrors;
    }
    
    /**
     * reopen a closed question
     *
     */
    var reOpenAnswer = function () {
        this.classList.remove("question-finished");
    };

    /**
     * Load form to create or update questionnaire from template
     *
     * @param event
     */
    var updateFromTemplateForm = function (e) {
        // Prepare variables
        var $modal = $(e.currentTarget);
        var $button = $(e.relatedTarget);
        var ajaxSettings = {
            type: 'get'
        };

        // Clean modal
        $modal.find('.modal-body').html('');

        // Perform request
        var $request = $.ajax($button.data('form-target'), ajaxSettings);

        // Handle response
        $request.done(function (data) {
            $modal.find('.modal-body').html(data).modal('handleUpdate');
        });
    };

    /**
     * Save questionnaire from template form
     *
     * @param e
     */
    var submitFromTemplateForm = function (e) {
        e.preventDefault();
        // Prepare variables
        var $form = $(e.currentTarget);
        var $errorContainer = $form.find('.error-container');
        var ajaxSettings = {
            type: 'post',
            data: $form.serializeArray()
        };

        // Purge errors
        wfl.main.resetErrors($errorContainer);

        // Perform request
        var $request = $.ajax($form.attr('action'), ajaxSettings);

        // Handle response
        $request.done(function (data) {
            $modal.find('.modal-body').html(data).modal('handleUpdate');
        });

        $request.fail(function (jqXHR, textStatus, errorThrown) {
            wfl.main.showErrors(jqXHR.responseText, $errorContainer);
        });
    };
    
    /**
     * Validates the values from answer group by type and return errors if validation fails
     *
     * @param type
     * @param $answerGroupContainer
     * @returns {{error: number}}
     */
    function validateValueByAnswerType(type, $answerGroupContainer) {
        
        var validateErrors = {'error': 0};
        if(type === 1) {
            validateErrors = validateTextfield($answerGroupContainer);
        } else if (type === 3) {
            validateErrors = validateDropDown($answerGroupContainer);
        } else if (type === 4) {
            validateErrors = validateRadioButton($answerGroupContainer)
        } else if (type === 5) {
            validateErrors = validateCheckbox($answerGroupContainer);
        } else if (type === 6) {
            validateErrors = validateDate($answerGroupContainer);
        } else if (type === 7) {
            validateErrors = validateDatetime($answerGroupContainer);
        }
        return validateErrors;
    }
    
    /**
     * Validates text input
     *
     * @param $answerGroupContainer
     * @returns {{error: number}}
     */
    function validateTextfield($answerGroupContainer) {
        var value = $answerGroupContainer.find('textarea').val();
        
        var validateErrors = {'error': 0};
        /* Temporarily disabled until request by customer to enable
        if(!value) {
            validateErrors.error = 1;
            validateErrors.msg = wfl.translation.inputErrorMessage;
        }*/

        return validateErrors;
    }
    
    /**
     * Validates select input
     *
     * @param $answerGroupContainer
     * @returns {{error: number}}
     */
    function validateDropDown($answerGroupContainer) {
        var value = $answerGroupContainer.find('input[type="radio"]').val();
        
        var validateErrors = {'error': 0};

        /* Temporarily disabled until request by customer to enable
        if(!value || value === 0) {
            validateErrors.error = 1;
            validateErrors.msg = wfl.translation.checkboxErrorMessage;
        }*/
        
        return validateErrors;
    }
    
    /**
     * Validates radio button input
     *
     * @param $answerGroupContainer
     * @returns {{error: number}}
     */
    function validateRadioButton($answerGroupContainer) {
        var validateErrors = {'error': 0};

        /* Temporarily disabled until request by customer to enable
        if(!$answerGroupContainer.find('input[type=radio]:checked').length) {
            validateErrors.error = 1;
            validateErrors.msg = wfl.translation.checkboxErrorMessage;
        }*/

        return validateErrors;
    }
    
    /**
     * Validates checkbox input
     *
     * @param $answerGroupContainer
     * @returns {{error: number}}
     */
    function validateCheckbox($answerGroupContainer) {
        var validateErrors = {'error': 0};

        /* Temporarily disabled until request by customer to enable
        if(!$answerGroupContainer.find('input[type=checkbox]:checked').length) {
            validateErrors.error = 1;
            validateErrors.msg = wfl.translation.checkboxErrorMessage;
        }*/
        
        return validateErrors;
    }



     /**
     * Validates Date input
     *
     * @param $answerGroupContainer
     * @returns {{error: number}}
     */
         function validateDate($answerGroupContainer) {
            var value = $answerGroupContainer.find('input[name=answers-value]').val();
            
            var validateErrors = {'error': 0};
            /* Temporarily disabled until request by customer to enable
            if(!value) {
                validateErrors.error = 1;
                validateErrors.msg = wfl.translation.inputErrorMessage;
            }*/
    
            return validateErrors;
        }


     /**
     * Validates Datetime input
     *
     * @param $answerGroupContainer
     * @returns {{error: number}}
     */
    function validateDatetime($answerGroupContainer) {
        var value = $answerGroupContainer.find('input[name=answers-value]').val();
        
        var validateErrors = {'error': 0};
        /* Temporarily disabled until request by customer to enable
        if(!value) {
            validateErrors.error = 1;
            validateErrors.msg = wfl.translation.inputErrorMessage;
        }*/

        return validateErrors;
    }
    
    
    /**
     * Gets answers from question with needed field id and its value
     *
     * @returns {Array}
     */
    function getAnswerValues(type, $answerGroupContainer) {
        var answerValues = [];
        var value;
        var fieldId;

        if (type === 1) {
            value = $answerGroupContainer.find('textarea').val();
            fieldId = $answerGroupContainer.find('textarea').data('field-id');
            answerValues.push({'id': fieldId, 'value': value});
        } else if (type === 3) {
            fieldId = $answerGroupContainer.find('input[type="radio"]:checked').val();
            // we dont need the value here because fieldId is precise
            answerValues.push({'id': fieldId, 'value': null});
        } else if (type === 4) {
            $answerGroupContainer.find('input[type=radio]:checked').each(function (index) {
                // we dont need the value here because fieldId is precise
                answerValues.push({'id': $(this).val(), 'value': null});
            });
        } else if (type === 5) {
            $answerGroupContainer.find('input[type=checkbox]:checked').each(function (index) {
                // we dont need the value here because fieldId is precise
                answerValues.push({'id': $(this).val(), 'value': null});
            });
        } else if (type === 6) {
            //type Date
            value = $answerGroupContainer.find('input[name=answers-value]').val();
            fieldId = $answerGroupContainer.find('input[name=answers-value]').data('field-id');
            answerValues.push({'id': fieldId, 'value': value});
        } else if (type === 7) {
            //type Datetime
            value = $answerGroupContainer.find('input[name=answers-value]').val();
            fieldId = $answerGroupContainer.find('input[name=answers-value]').data('field-id');
            answerValues.push({'id': fieldId, 'value': value});
        }

        return answerValues;
    }
    
    init();
})();
