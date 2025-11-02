
function submitFormWithRecaptcha() {
        grecaptcha.ready(function() {
                  grecaptcha.execute('6LfBbgUqAAAAAE5NTM1oikRgKfWmLgUvi9UxcFcg', { action: 'login' }).then(function (token) {
                document.getElementById('recaptcha_token').value = token;
                document.getElementById('login_form').submit();
            });
        });
    }
/*---- Popup form functions -----*/
function loadPage(url, formData) {

    // Perform reCAPTCHA verification before making the AJAX call
    grecaptcha.ready(function () {

        grecaptcha.execute('6LfBbgUqAAAAAE5NTM1oikRgKfWmLgUvi9UxcFcg', { action: 'submit' }).then(function (token) {
            // Remove the old reCAPTCHA token from the form data
            formData.delete('recaptcha_token');

            // Set the new reCAPTCHA token to the hidden input field
            $('#recaptcha_token').val(token);

            // Add the new reCAPTCHA token to the form data
            formData.append('recaptcha_token', token);

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    $('body').html(data);
                    // executeScripts(data);
                },
            });
        });
    });
}

function btnClick(btn) {

    let loginForm = document.getElementById('login_form');
    let formData = new FormData(loginForm);

    loadPage($(btn).data("url"), formData);

}

function getContent(page) {
    $("#ma-popupContent").html('Loading...');
    $.get(page, function (data) {
        $("#ma-popupContent").html(data);
        $("#ma-popup").modal("show");
        datePickerSupport();
    });
}

function postContent(callBack, page, formData) {
    $("#ma-popupContent").html('Loading...');
    
    $.ajax({
        url: page,
        type: 'POST',
        data: formData,
        processData: false, // Prevent jQuery from processing FormData
        contentType: false, // Prevent jQuery from setting a default Content-Type
        success: function(data) {
            if (typeof data === 'string') {
                try {
                    data = JSON.parse(data);
                } catch (e) {
                    $("#ma-popupContent").html(data);
                    datePickerSupport();
                    return;
                }
            }

            if (data.code === 1) {
                callBack(data);
            } else {
                $("#ma-popupContent").html(data);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', status, error);
            $("#ma-popupContent").html('<p>An error occurred. Please try again.</p>');
        }
    });
}

function postFormdata(callBack, page, formdata) {
    $("#ma-popupContent").html('Loading...');
    var respArr = [];
    if (formdata) {
        $.ajax({
            url: page,
            type: "POST",
            data: formdata,
            processData: false,
            contentType: false,
            success: function (res) {
                try {
                    respArr = JSON.parse(res);
                } catch (e) {
                    $("#ma-popupContent").html(res);
                    datePickerSupport();
                }
                if (respArr['code'] === 1) {
                    callBack(respArr);
                }
            }
        });
    }
}
function loadingModal(state) {
    $("#ma-popupContent").html('Loading...');
    $('#ma-popup').modal(state);
}

/*---------------- Bind datepicker -----------------------*/
$(document).on('mouseover mouseout click focus', '[bindwg="date-picker"]', function () {
    var mindt = $(this).attr('min-date');
    var maxdt = $(this).attr('max-date');
    if (mindt == 'undefined') {
        mindt = null;
    }
    if (maxdt == 'undefined') {
        maxdt = null;
    }
    $(this).datepicker({
        dateFormat: "dd-M-yy",
        prevText: "click for previous months",
        nextText: "click for next months",
        showOtherMonths: true,
        selectOtherMonths: false,
        changeMonth: true,
        changeYear: true,
        minDate: mindt,
        maxDate: maxdt
    });
});

/*$('#ma-popup').on("keyup keypress", function(e) {
  var code = e.keyCode || e.which; 
  if (code  == 13) {               
      
    e.preventDefault();
    return false;
  }
});*/

// Since confModal is essentially a nested modal it's enforceFocus method
// must be no-op'd or the following error results 
// "Uncaught RangeError: Maximum call stack size exceeded"
// But then when the nested modal is hidden we reset modal.enforceFocus
function datePickerSupport() {
    var $confModal = $("#modal");
    var enforceModalFocusFn = $.fn.modal.Constructor.prototype.enforceFocus;
    $.fn.modal.Constructor.prototype.enforceFocus = function () { };
    $confModal.on('hidden', function () {
        $.fn.modal.Constructor.prototype.enforceFocus = enforceModalFocusFn;
    });
    $confModal.modal({ backdrop: false });
}
function openDatePicker(selector, minDate = '', maxDate = '') {
    $(selector).focus();
    var mindt = null;
    var maxdt = null;
    if (minDate != '') {
        mindt = minDate;
    }
    if (maxDate != '') {
        maxdt = maxDate;
    }
    $(selector).datepicker({
        dateFormat: "dd-M-yy",
        prevText: "click for previous months",
        nextText: "click for next months",
        showOtherMonths: true,
        selectOtherMonths: false,
        changeMonth: true,
        changeYear: true,
        minDate: mindt,
        maxDate: maxdt
    }).datepicker("show");
}

$(document).ready(function () {
    $('[data-toggle="popover"]').popover({
        container: 'body'
    }).on('show.bs.popover', function () {
        $('#background-overlay').show();
    }).on('hidden.bs.popover', function () {
        $('#background-overlay').hide();
    });
});

function getPopupForm(page) {
    getContent(page);
}
function postPopupForm(formId, page) {
    var form = document.querySelector(formId);
    var formData = new FormData(form);

    // Pass the FormData object to postContent
    postContent(handleResponse, page, formData);
} 

function postPopupFormSeries(formId, page) {
    var qStr = $(formId).serialize();
    qStr += "&highlights=" + encodeURIComponent(window.parent.tinymce.get('highlights').getContent());
    postContent(handleResponse, page, qStr);
}
function postPopupFormBook(formId, page) {
    var qStr = $(formId).serialize();
    qStr += "&description=" + encodeURIComponent(window.parent.tinymce.get('description').getContent());
    postContent(handleResponse, page, qStr);

}
function postPopupFormDays(formId, page) {
    var qStr = $(formId).serialize();
    qStr += "&description=" + encodeURIComponent(window.parent.tinymce.get('description').getContent());
    qStr += "&Q_A=" + encodeURIComponent(window.parent.tinymce.get('Q_A').getContent());
    postContent(handleResponse, page, qStr);
}
function postPopupFormTraining(formId, page) {
    var qStr = $(formId).serialize();
    qStr += "&highlights=" + encodeURIComponent(window.parent.tinymce.get('highlights').getContent());
    qStr += "&application=" + encodeURIComponent(window.parent.tinymce.get('application').getContent());
    qStr += "&eiligibility=" + encodeURIComponent(window.parent.tinymce.get('eiligibility').getContent());
    postContent(handleResponse, page, qStr);
}

function handleResponse(respArr) {
    if (respArr['close_popup'] == "1") {
        /*switch(respArr['module']) {
            case "user" : close_user_popup();
                break;
            case "customer" : close_customer_popup();
                break;
            case "customer_admin" : close_customer_admin_popup();
                break; 
            case "customer_group" : close_customer_group_popup();
                break; 
            case "customer_user" : close_customer_user_popup();
                break;
        }*/
    } else {
        window.location = respArr['redirectPath'];
    }
}

function getInpFile(inpId) {
    var input = document.getElementById(inpId);
    var i = 0, len = input.files.length, file = [];
    for (; i < len; i++) {
        file[i] = input.files[i];
    }
    return file;
}
function set_rec_per_page(req_url, redirect_url) {
    $.get(req_url, function (data) {
        var respArr;
        respArr = JSON.parse(data);
        if (respArr['redirect'] === 1) {
            $('#icon').show(); 
            window.location = redirect_url;
        }
    });
}

function download_excel(page) {
    var search = $("#search_log_report").val();
    window.location = page + "/" + search;
}

function close_popup_form(req_url) {
        $.get(req_url, function (data) {
        var respArr;
        respArr = JSON.parse(data);
        if (respArr['redirect'] === 1) {
            $('#ma-popup').modal('hide');
        }
    });
}

function searchRecord(search_id, page, status) {
    var search_str;
    if (search_id != "") {
        search_str = $(search_id).val();
    } else {
        search_str = status;
    }
    $.get(page + "/" + search_str, function (data) {
        var respArr;
        respArr = JSON.parse(data);
        if (respArr['redirect_path'] !== "") {
            window.location = respArr['redirect_path'];
        }
    });
}

// Function to remove the search criteria
function removeSearchCriteria() {
    // Clear the searched value from sessionStorage
    sessionStorage.removeItem('searched_value');
    // Clear the searched value from the display
    $('#searched_value').text('');
    // Hide the "Remove Criteria" button
    $('#remove_criteria_button').hide();
    // Reload the list view
    $('#project_search_topic').val('');
    searchSeminarsRecord('#project_search_topic', '<?= base_url()?>project/');
}

function searchSeminarsRecord(inputField, url) {
    var searchValue = $(inputField).val().trim();
    // Store the searched value in sessionStorage
    sessionStorage.setItem('searched_value', searchValue);

    $.ajax({
        type: 'POST',
        url: url + '/' + encodeURIComponent(searchValue),
        dataType: 'json', // Expect a JSON response
        success: function(response) {
            if (response.redirect_path) {
                window.location.href = response.redirect_path;
            }
            // Update the left-hand side with the searched value
            if (searchValue !== '') {
                $('#searched_value').text('Project Name: ' + searchValue);
                // Show the "Remove Criteria" button
                $('#remove_criteria_button').show();
            }
        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText);
        }
    });
}

$(document).ready(function () {
    var searchedValue = sessionStorage.getItem('searched_value');
    if (searchedValue) {
        $('#searched_value').html('<strong>Project Name:</strong> ' + searchedValue);
        // Show the "Remove Criteria" button
        $('#remove_criteria_button').show();
    }
});

$('#allButton').click(function () {
    hideSearchCriteria();
});

function hideSearchCriteria() {
    $('#searched_value').hide();  // Hide the Project Name and its value
    $('#remove_criteria_button').hide();  // Hide the cross button
    sessionStorage.removeItem('searched_value'); // Remove the searched value from sessionStorage
}

function postEventForm(page, form) {
    var formdata = false;
    if (window.FormData) {
        formdata = new FormData();
    }
    if (formdata) {
        switch (form) {
            case "event":
                var files = getInpFile("file_name");
                for (var i = 0; i < files.length; i++) {
                    formdata.append("file_name[" + i + "]", files[i]);
                }
                formdata.append("event_id", $("input[name='event_id']").val());
                formdata.append("event_category_id", $("select[name='event_category_id']").val());
                formdata.append("prev_file", $("#prev_file").val());
                formdata.append("event_title", $("#event_title").val());
                /* formdata.append("event_abbr", $("#event_abbr").val());*/
                formdata.append("event_date", $("#event_date").val());
                formdata.append("registration_last_date", $("#registration_last_date").val());
                formdata.append("short_description", window.parent.tinymce.get('short_description').getContent());

                /* event start time */
                if ($("#event_start_time_hr").val() !== "") {
                    formdata.append("event_start_time", $("#event_start_time_hr").val() + ":" + $("#event_start_time_min").val() + " " + $("select[name='event_start_time_meridian']").val());
                } else {
                    formdata.append("event_start_time", "");
                }
                formdata.append("event_start_time_hr", $("#event_start_time_hr").val());
                formdata.append("event_start_time_min", $("#event_start_time_min").val());
                formdata.append("event_start_time_meridian", $("select[name='event_start_time_meridian']").val());
                /*Event end Time */
                if ($("#event_end_time_hr").val() !== "") {
                    formdata.append("event_end_time", $("#event_end_time_hr").val() + ":" + $("#event_end_time_min").val() + " " + $("select[name='event_end_time_meridian']").val());
                } else {
                    formdata.append("event_end_time", "");
                }
                formdata.append("event_end_time_hr", $("#event_end_time_hr").val());
                formdata.append("event_end_time_min", $("#event_end_time_min").val());
                formdata.append("event_end_time_meridian", $("select[name='event_end_time_meridian']").val());

                if ($("#reg_end_time_hr").val() !== "") {
                    formdata.append("reg_end_time", $("#reg_end_time_hr").val() + ":" + $("#reg_end_time_min").val() + " " + $("select[name='reg_end_time_meridian']").val());
                } else {
                    formdata.append("reg_end_time", "");
                }
                formdata.append("reg_end_time_hr", $("#reg_end_time_hr").val());
                formdata.append("reg_end_time_min", $("#reg_end_time_min").val());
                formdata.append("reg_end_time_meridian", $("select[name='reg_end_time_meridian']").val());

                formdata.append("audience_limit", $("#audience_limit").val());
                formdata.append("location", $("#location").val());
                formdata.append("iframe_code", $("#iframe_code").val());
                formdata.append("support_phone", $("#support_phone").val());
                formdata.append("registration_fee", $("#registration_fee").val());
                formdata.append("description", window.parent.tinymce.get('description').getContent());
                break;
            case "speaker":
                var files = getInpFile("photo");
                for (var i = 0; i < files.length; i++) {
                    formdata.append("photo[" + i + "]", files[i]);
                }
                formdata.append("event_id", $("input[name='event_id']").val());
                formdata.append("event_speaker_id", $("input[name='event_speaker_id']").val());
                formdata.append("prev_file", $("#prev_file").val());
                formdata.append("speaker_name", $("#speaker_name").val());
                formdata.append("designation", $("#designation").val());
                formdata.append("description", $("#description").val());
                break;
            case "schedule":
                formdata.append("event_id", $("input[name='event_id']").val());
                formdata.append("event_schedule_id", $("input[name='event_schedule_id']").val());
                formdata.append("description", $("#description").val());
                /* event start time */
                if ($("#sch_start_time_hr").val() !== "") {
                    formdata.append("sch_start_time", $("#sch_start_time_hr").val() + ":" + $("#sch_start_time_min").val());
                } else {
                    formdata.append("sch_start_time", "");
                }
                formdata.append("sch_start_time_hr", $("#sch_start_time_hr").val());
                formdata.append("sch_start_time_min", $("#sch_start_time_min").val());
                formdata.append("sch_start_time_meridian", $("select[name='sch_start_time_meridian']").val());
                /*Event end Time */
                if ($("#sch_end_time_hr").val() !== "") {
                    formdata.append("sch_end_time", $("#sch_end_time_hr").val() + ":" + $("#sch_end_time_min").val());
                } else {
                    formdata.append("sch_end_time", "");
                }
                formdata.append("sch_end_time_hr", $("#sch_end_time_hr").val());
                formdata.append("sch_end_time_min", $("#sch_end_time_min").val());
                formdata.append("sch_end_time_meridian", $("select[name='sch_end_time_meridian']").val());
                break;
            case "org_spon_asso":
                var files = getInpFile("photo");
                for (var i = 0; i < files.length; i++) {
                    formdata.append("photo[" + i + "]", files[i]);
                }
                formdata.append("event_id", $("input[name='event_id']").val());
                formdata.append("event_org_spon_asso_id", $("input[name='event_org_spon_asso_id']").val());
                formdata.append("prev_file", $("#prev_file").val());
                formdata.append("name", $("#name").val());
                formdata.append("type", $("select[name='type']").val());
                break;
            case "photo":
                var files = getInpFile("photo");
                for (var i = 0; i < files.length; i++) {
                    formdata.append("photo[" + i + "]", files[i]);
                }
                formdata.append("event_id", $("input[name='event_id']").val());
                formdata.append("event_photo_id", $("input[name='event_photo_id']").val());
                formdata.append("prev_file", $("#prev_file").val());
                formdata.append("title", $("#title").val());
                break;
        }
    }
    postFormdata(handleResponse, page, formdata);
}

function showPhotoTitleField(title, span_id, event_photo_id) {
    $("#" + span_id).html("");
    var titleField = '<input type="text" onblur="changeTitle(this,\'' + event_photo_id + '\',\'' + span_id + '\');" style="padding: 3px; width:100%; margin-top:2px;" name="title_field" id="title_field" value="' + title + '">';
    $("#" + span_id).html(titleField);
    //$("#title_field").focus();
    var title_field = $('#title_field');
    var strLength = title_field.val().length * 2;
    title_field.focus();
    title_field[0].setSelectionRange(strLength, strLength);
}

function changeTitle(titleFileldEle, event_photo_id, span_id) {
    var title = $(titleFileldEle).val();
    var base_url = $("#site_url").val();
    page = base_url + "manage_event/change_photo_title/";
    qStr = "&event_photo_id=" + event_photo_id + "&title=" + title + "&span_id=" + span_id;
    $.post(page, qStr)
        .done(function (data) {
            respArr = JSON.parse(data); 
            var span_id = respArr['span_id'];
            var title = respArr['title'] == "" ? "Set Title" : respArr['title'];
            var event_photo_id = respArr['event_photo_id'];
            $("#" + span_id).html();
            var title_link_str = '<a href="javascript:void(0);" title="Click to change photo title" onclick="showPhotoTitleField(\'' + title + '\', \'' + span_id + '\',\'' + event_photo_id + '\');">' + title + '</a>';
            $("#" + span_id).html(title_link_str);
        });
}
function chPosition(prevOrder, currOrder, page, event_id) {
    var newPos = [], prevPos, currPos, cnt = 0;
    prevOrder = prevOrder.filter(function (e) { return e === 0 || e });
    currOrder = currOrder.filter(function (v) { return v === 0 || v });
    for (var i = 0; i < currOrder.length; i++) {
        prevPos = prevOrder[i];
        currPos = currOrder[i];
        if (prevPos != currPos) {
            newPos[cnt] = { id: $("#" + currPos).attr("rec_id"), position: $("#" + prevPos).attr("pos") };
            cnt++;
        }
    }

    var jscurrOrd = JSON.stringify(newPos);
    var orderArr = {
        "pos_record": jscurrOrd,
        "event_id": event_id
    };
    //postValues(orderArr);   
    postContent(handleResponse, page, orderArr);
}
function remove_graphics(page) {
    $.get(page, function (data) {
        $(".prev-graphics").css("display", "none");
    });
}

function postUploadimgForm(page) {
    var formdata = false;
    if (window.FormData) {
        formdata = new FormData();
    }
    if (formdata) {
        var files = getInpFile("book_img");
        for (var i = 0; i < files.length; i++) {
            formdata.append("book_img[" + i + "]", files[i]);
        }
        formdata.append("book_id", $("input[name='book_id']").val());
    }
    postFormdata(handleResponse, page, formdata);
}

function postUploadprojectimgForm(page) {
    var formdata = false;
    console.log(formdata);
    if (window.FormData) {
        formdata = new FormData();
    }
    if (formdata) {
        var files = getInpFile("files");
        for (var i = 0; i < files.length; i++) {
            formdata.append("files[" + i + "]", files[i]);
        }
        formdata.append("id", $("input[name='id']").val());
    }
    postFormdata(handleResponse, page, formdata);
}
