/*---- Popup form functions -----*/
function getContent(page){
    $( "#ud-popupContent" ).html( 'Loading...' );
    $.get( page, function( data ) {
        $( "#ud-popupContent" ).html( data );
        datePickerSupport();
    });
}

function postContent(callBack,page,qStr){
    $( "#ud-popupContent" ).html( 'Loading...' );
    var respArr = [];
    $.post( page, qStr)
    .done(function( data ) {
        try{
            respArr = JSON.parse(data);
        }catch(e){
            $( "#ud-popupContent" ).html( data );            
            datePickerSupport();
        }        
        if(respArr['code'] === 1){
            callBack(respArr);
        } 
    });
}

function postFormdata(callBack,page, formdata) {
    $("#ud-popupContent").html('Loading...');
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
                    $("#ud-popupContent").html(res);
                    datePickerSupport();
                }
                if (respArr['code'] === 1) {
                    callBack(respArr);
                }
            }
        });
    }
}
function loadingModal(state){
    $( "#ud-popupContent" ).html( 'Loading...' );
    $('#ud-popup').modal(state);
}



/*---------------- Bind datepicker -----------------------*/
$(document).on('mouseover mouseout click focus', '[bindwg="date-picker"]', function(){
    var mindt = $(this).attr('min-date');    
    var maxdt = $(this).attr('max-date');    
    if(mindt=='undefined'){
        mindt = null;
    }
    if(maxdt=='undefined'){
        maxdt = null;
    }
    $( this ).datepicker({        
        dateFormat: "dd-M-yy",
        prevText:"click for previous months",
        nextText:"click for next months",
        showOtherMonths:true,
        selectOtherMonths: false,
        changeMonth: true,
        changeYear: true,
        minDate: mindt,
        maxDate: maxdt
    });
});

/*$('#ud-popup').on("keyup keypress", function(e) {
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
function datePickerSupport(){
    var enforceModalFocusFn = $.fn.modal.Constructor.prototype.enforceFocus;
    $.fn.modal.Constructor.prototype.enforceFocus = function() {};
    $confModal.on('hidden', function() {
        $.fn.modal.Constructor.prototype.enforceFocus = enforceModalFocusFn;
    });
    $confModal.modal({ backdrop : false });
}
function openDatePicker(selector,minDate='',maxDate=''){
    $(selector).focus();
    var mindt = null;
    var maxdt = null;
    if(minDate != ''){
        mindt = minDate;
    }
    if(maxDate != ''){
        maxdt = maxDate;
    }
    $( selector ).datepicker({
        dateFormat: "dd-M-yy",
        prevText:"click for previous months",
        nextText:"click for next months",
        showOtherMonths:true,
        selectOtherMonths: false,
        changeMonth: true,
        changeYear: true,
        minDate: mindt,
        maxDate: maxdt
    }).datepicker( "show" );    
}



$(document).ready(function(){
    $('[data-toggle="popover"]').popover({
        container: 'body'
    }).on('show.bs.popover', function(){
        $('#background-overlay').show();
    }).on('hidden.bs.popover', function(){
        $('#background-overlay').hide();
    }); 
});

function getPopupForm(page){    
    getContent(page);
}
function postPopupForm(formId, page){    
    var qStr = $(formId).serialize();
    postContent(handleResponse,page,qStr);
}
function handleResponse(respArr){   
    if(respArr['close_popup'] == "1") {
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
        window.location=respArr['redirectPath'];
    }
}

function getInpFile(inpId){
	var input = document.getElementById(inpId);
	var i = 0, len = input.files.length, file=[]; 
    for ( ; i < len; i++ ) {
      file[i] = input.files[i];
    }
	return file;
}
function set_rec_per_page(req_url, redirect_url){
    $.get( req_url, function( data ) {
        var respArr;
        respArr = JSON.parse(data);
        if (respArr['redirect'] === 1) {
           window.location=redirect_url;
        }
    });
}

function download_excel(page){
    var search = $("#search_log_report").val();
    window.location = page+"/"+search;
}

function close_popup_form(req_url){
    $.get( req_url, function( data ) {
        var respArr;
        respArr = JSON.parse(data);
        if (respArr['redirect'] === 1) {
           $('#ud-popup').modal('hide');
        }
    });
}

function searchRecord(search_id, page) {
    var search_str = $(search_id).val();
    $.get( page+"/"+search_str, function( data ) {
        var respArr;
        respArr = JSON.parse(data);
        if (respArr['redirect_path'] !== "") {
           window.location = respArr['redirect_path'];
        }
    });
}

function postEventForm (page, form){
	var formdata = false;
	if (window.FormData) {
            formdata = new FormData();
	}
	if (formdata) {
            switch(form) {
                case "event":
                    var files = getInpFile("file_name");
                    for(var i=0; i<files.length;i++){
                        formdata.append("file_name["+i+"]", files[i]);
                    }
                    formdata.append("event_id", $("input[name='event_id']").val());
                    formdata.append("event_category_id", $("select[name='event_category_id']").val());
                    formdata.append("prev_file", $("#prev_file").val());
                    formdata.append("event_title", $("#event_title").val());
                   /* formdata.append("event_abbr", $("#event_abbr").val());*/
                    formdata.append("event_date", $("#event_date").val());
                    formdata.append("registration_last_date", $("#registration_last_date").val());
                    formdata.append("short_description", window.parent.tinymce.get('description').getContent()); 

                    /* event start time */
                    if($("#event_start_time_hr").val() !== "") {
                        formdata.append("event_start_time", $("#event_start_time_hr").val()+":"+$("#event_start_time_min").val()+" "+$("select[name='event_start_time_meridian']").val());
                    } else {
                        formdata.append("event_start_time", "");
                    }
                    formdata.append("event_start_time_hr", $("#event_start_time_hr").val());
                    formdata.append("event_start_time_min", $("#event_start_time_min").val());
                    formdata.append("event_start_time_meridian", $("select[name='event_start_time_meridian']").val());
                    /*Event end Time */
                    if($("#event_end_time_hr").val() !== "") {
                        formdata.append("event_end_time", $("#event_end_time_hr").val()+":"+$("#event_end_time_min").val()+" "+$("select[name='event_end_time_meridian']").val());
                    } else {
                        formdata.append("event_end_time", "");
                    }
                    formdata.append("event_end_time_hr", $("#event_end_time_hr").val());
                    formdata.append("event_end_time_min", $("#event_end_time_min").val());
                    formdata.append("event_end_time_meridian", $("select[name='event_end_time_meridian']").val());

                    formdata.append("location", $("#location").val());
                    formdata.append("iframe_code", $("#iframe_code").val());
                    formdata.append("support_phone", $("#support_phone").val());
                    formdata.append("registration_fee", $("#registration_fee").val());
                    formdata.append("description", window.parent.tinymce.get('description').getContent());            
                    break;
                case "speaker":
                    var files = getInpFile("photo");
                    for(var i=0; i<files.length;i++){
                        formdata.append("photo["+i+"]", files[i]);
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
                    if($("#sch_start_time_hr").val() !== "") {
                        formdata.append("sch_start_time", $("#sch_start_time_hr").val()+":"+$("#sch_start_time_min").val());
                    } else {
                        formdata.append("sch_start_time", "");
                    }
                    formdata.append("sch_start_time_hr", $("#sch_start_time_hr").val());
                    formdata.append("sch_start_time_min", $("#sch_start_time_min").val());
                    formdata.append("sch_start_time_meridian", $("select[name='sch_start_time_meridian']").val());
                    /*Event end Time */
                    if($("#sch_end_time_hr").val() !== "") {
                        formdata.append("sch_end_time", $("#sch_end_time_hr").val()+":"+$("#sch_end_time_min").val());
                    } else {
                        formdata.append("sch_end_time", "");
                    }
                    formdata.append("sch_end_time_hr", $("#sch_end_time_hr").val());
                    formdata.append("sch_end_time_min", $("#sch_end_time_min").val());
                    formdata.append("sch_end_time_meridian", $("select[name='sch_end_time_meridian']").val());
                    break;
                case "org_spon_asso" : 
                    var files = getInpFile("photo");
                    for(var i=0; i<files.length;i++){
                        formdata.append("photo["+i+"]", files[i]);
                    }
                    formdata.append("event_id", $("input[name='event_id']").val());
                    formdata.append("event_org_spon_asso_id", $("input[name='event_org_spon_asso_id']").val());
                    formdata.append("prev_file", $("#prev_file").val());
                    formdata.append("name", $("#name").val());
                    formdata.append("type", $("select[name='type']").val());
                    break;
                case "photo" : 
                    var files = getInpFile("photo");
                    for(var i=0; i<files.length;i++){
                        formdata.append("photo["+i+"]", files[i]);
                    }
                    formdata.append("event_id", $("input[name='event_id']").val());
                    formdata.append("event_photo_id", $("input[name='event_photo_id']").val());
                    formdata.append("prev_file", $("#prev_file").val());
                    formdata.append("title", $("#title").val());
                    break;
            }
	}
    postFormdata(handleResponse,page,formdata);
}

function showPhotoTitleField(title, span_id, event_photo_id) {
    $("#"+span_id).html("");
    var titleField = '<input type="text" onblur="changeTitle(this,\''+event_photo_id+'\',\''+span_id+'\');" style="padding: 3px; width:100%; margin-top:2px;" name="title_field" id="title_field" value="'+title+'">';
    $("#"+span_id).html(titleField);
    //$("#title_field").focus();
    var title_field = $('#title_field');
    var strLength = title_field.val().length * 2;
    title_field.focus();
    title_field[0].setSelectionRange(strLength, strLength);
}

function changeTitle(titleFileldEle, event_photo_id, span_id) {
    var title = $(titleFileldEle).val();
    var base_url = $("#site_url").val();
    page = base_url+"manage_event/change_photo_title/";
    qStr = "&event_photo_id=" + event_photo_id + "&title=" + title + "&span_id=" + span_id; 
    $.post( page, qStr)
    .done(function( data ) {
        respArr = JSON.parse(data);
        var span_id = respArr['span_id'];
        var title = respArr['title'] == "" ? "Set Title" : respArr['title'];
        var event_photo_id = respArr['event_photo_id'];
        $("#"+span_id).html();
        var title_link_str = '<a href="javascript:void(0);" title="Click to change photo title" onclick="showPhotoTitleField(\''+title+'\', \''+span_id+'\',\''+event_photo_id+'\');">'+title+'</a>';
        $("#"+span_id).html(title_link_str);
    });
}
function chPosition(prevOrder,currOrder,page,event_id){
	var newPos=[], prevPos, currPos, cnt=0;
	prevOrder = prevOrder.filter(function(e){ return e === 0 || e });
        currOrder = currOrder.filter(function(v){return v === 0 || v });
	for(var i=0; i < currOrder.length; i++){
		prevPos = prevOrder[i];
		currPos = currOrder[i];
		if(prevPos != currPos){
			newPos[cnt] = {id: $("#"+currPos).attr("rec_id"), position: $("#"+prevPos).attr("pos")};
			cnt++;
		}
	}
        
	var jscurrOrd = JSON.stringify(newPos);
	var orderArr = {
		"pos_record": jscurrOrd,
                "event_id" : event_id
	};
	//postValues(orderArr);   
        postContent(handleResponse,page,orderArr);
}
function remove_graphics(page){
    $.get( page, function( data ) {
        $(".prev-graphics").css("display","none");
    });
}