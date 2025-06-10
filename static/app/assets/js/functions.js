var Models = {};
/// requests and responses for loading image
var requests = 0;
var responses = 0;
var data_sync_from_offline_running = 0;
var offline_connection;
Models.connection = 0;
Models.offline_connection = null;


Models.intervals = [];
Models.scanners = [];

var ResouceInitializer = {
    script_load: function (url,call_back=function () {}) {
        if ((new URL(url,'http://localhost')).search === ''){
            url += "?version="+AppVersion;
        }
        else{
            url += "&version="+AppVersion;
        }

        if ($("script[src='"+url+"']").length){
            let fns = {
                total_loop:0,
                check_load:function(load_call_back) {
                    if (fns.total_loop > 10){
                        load_call_back();
                    }
                    else{
                        fns.total_loop += 1;
                        let loaded = $("script[src='"+url+"']").attr("loaded");
                        if (loaded !== undefined){
                            load_call_back();
                        }
                        else{
                            fns.check_load(function () {
                                load_call_back();
                            })
                        }
                    }

                }
            };

            fns.check_load(function () {
                call_back();

            })
        }
        else{
            let script = document.createElement('script');
            script.onload = function () {
                $("script[src='"+url+"']").attr("loaded",true);
                call_back();
            };
            // script.src = url;
            script.setAttribute("src", url);
            script.setAttribute("async", "false");

            document.body.appendChild(script);
        }


    },
    css_load:function (url,call_back=function () {}) {
        if ((new URL(url,'http://localhost')).search === ''){
            url += "?version="+AppVersion;
        }
        else{
            url += "&version="+AppVersion;
        }
        if ($("link[href='"+url+"']").length){
            let fns = {
                total_loop:0,
                check_load:function(load_call_back) {
                    if (fns.total_loop > 10){
                        load_call_back();
                    }
                    else{
                        setTimeout(function () {
                            fns.total_loop += 1;
                            let loaded = $("link[href='"+url+"']").attr("loaded");
                            if (loaded !== undefined){
                                load_call_back();
                            }
                            else{
                                fns.check_load(function () {
                                    load_call_back();
                                })
                            }
                        },1000);
                    }

                }
            };

            fns.check_load(function () {
                call_back();

            })
        }
        else{
            let script = document.createElement('link');
            script.onload = function () {
                $("link[href='"+url+"']").attr("loaded",true);
                call_back();
            };
            // script.rel = "stylesheet";
            // script.media = "all";
            // script.href = url;

            script.setAttribute("rel", "stylesheet");
            script.setAttribute("media", "all");
            script.setAttribute("href", url);

            document.head.appendChild(script);
        }

    },
    multiple_script_loader: function(script_list,call_back=function () {}){
        let fns = {
            loader:function (script_list,call_back) {
                let instance = this;
                if (script_list.length){
                    let current_script = script_list[0];

                    ResouceInitializer.script_load(current_script,function () {

                        script_list.shift();
                        instance.loader(script_list,function () {
                            call_back();
                        });
                    });
                }
                else{
                    call_back();
                }

            },
            init:function (script_list,call_back) {
                this.loader(script_list,function () {
                    call_back();
                });

            }
        };
        fns.init(script_list,function () {
            call_back();
        });
        return fns;
    },

};

Models.custom_filter = function(obj,key_name,value,list=false,negetive=false){
    let find_item=obj.filter(function(item){
        if (negetive) {
            if (item[key_name] === undefined){
                return true;
            }
            else{
                return item[key_name]!==value;
            }

        }
        else{
            if (item[key_name] === undefined){
                return false;
            }
            else{
                return item[key_name]===value;
            }

        }

    });
    if(list){
        return find_item;
    }
    else{
        for(let x in find_item){
            return find_item[x];
        }
    }
};

Models.filter_in_array = function(filter_list,filter_keys,list=false,negative=false,lower_string = false){
    let keys_list = Object.keys(filter_keys);
    let total_keys = keys_list.length;
    let find_item=filter_list.filter(function(item){
        let true_count = 0;
        if (negative) {
            for (let key in filter_keys){
                let value = filter_keys[key];
                if (item[key] === undefined){
                    true_count++;

                }
                else{
                    if (lower_string){
                        if (typeof item[key] === 'string'){
                            if (item[key].toLowerCase() != value.toLowerCase()){
                                true_count++;
                            }
                        }
                        else{
                            if (item[key]!=value){
                                true_count++;
                            }
                        }
                    }
                    else{
                        if (item[key]!=value){
                            true_count++;
                        }
                    }


                }
            }

        }
        else{
            for (let key in filter_keys){
                let value = filter_keys[key];
                if (item[key] !== undefined){
                    if (lower_string){
                        if (typeof item[key] === 'string'){
                            if (item[key].toLowerCase() == value.toLowerCase()){
                                true_count++;
                            }
                        }
                        else{
                            if (item[key] == value){
                                true_count++;
                            }
                        }
                    }
                    else{
                        if (item[key] == value){
                            true_count++;
                        }
                    }


                }
            }

        }

        if (true_count == total_keys){
            return true;
        }
        else{
            return false;
        }

    });
    if(list){
        return find_item;
    }
    else{
        if (!find_item.length){
            return null;
        }
        else{
            return find_item[0];
        }
    }
};
Models.unique_checker = function (obj_list,checker_obj){
    let find_item=obj_list.filter(function(item){
        let result = true;
        for(let key in item){
            if (key !== "$$hashKey"){
                let value = item[key];
                let checker_value = checker_obj[key];
                if (checker_value === undefined){
                    result = false;
                }
                else{
                    if (checker_value !== value){
                        result =  false;
                    }
                }
            }
        }

        return result;
    });
    let unique = true;
    if (find_item !== undefined){
        if (find_item.length){
            unique = false;
        }
    }
    return unique;
};


Models.not_found_message = function(message="Not found"){
    var html="<div class='md-card'>";
        html+="<div class='md-card-content'>";
        html+="<h2 class='not-found-message'>"+message+"</h2>";
        html+="</div>";
        html+="</div>";
    return html;

};
Models.common_request_object = function(function_name=''){
    let extra_data = false;
    if(function_name === ''){
        console.log('Common request function name empty')
    }
    else{
        extra_data = {
            request_name: function_name,
            request_type:"asset"
        };
    }
    return extra_data;

};
Models.retrive_request_object = function(function_name=''){
    let extra_data = false;
    if(function_name === ''){
        console.log('Retrieve request function name empty')
    }
    else{
        extra_data = {
            request_name: function_name,
            request_type:"get"
        };
    }
    return extra_data;

};

Models.passed_request_object = function(function_name=''){
    let extra_data = false;
    if(function_name === ''){
        console.log('Passed request function name empty')
    }
    else{
        extra_data = {
            request_name: function_name,
            request_type:"post"
        };
    }
    return extra_data;

};
Models.modify_request_object = function(function_name=''){
    let extra_data = false;
    if(function_name === ''){
        console.log('Modify request function name empty')
    }
    else{
        extra_data = {
            request_name: function_name,
            request_type:"update"
        };
    }
    return extra_data;

};
Models.other_request_object = function(function_name=''){
    let extra_data = false;
    if(function_name === ''){
        console.log('Other request function name empty')
    }
    else{
        extra_data = {
            request_name: function_name,
            request_type:"other"
        };
    }
    return extra_data;

};


//processing image on
Models.loading_on = function(){
    if (requests < 1){
        altair_helpers.content_preloader_show('regular');
    }
    requests++;
    // When any form submit first disabled all button in form element
    $("form button").addClass("uk-disabled");
};
Models.loading_off = function (){
    responses++;
    if (requests === responses){
        altair_helpers.content_preloader_hide();
        requests = 0;
        responses = 0;
    }
    //remove disabled all button in form element
    $("form button").removeClass("uk-disabled");
};
Models.small_loading = function(elem,this_switch = 1,result="",size=24){
    if (this_switch){
        let html = "";
        html = "<img src='static/app/assets/img/spinners/spinner_small.gif' width='"+size+"' height='"+size+"'>";
        $(elem).html(html).addClass("uk-disabled")
    }
    else{
        $(elem).html(result).removeClass("uk-disabled");
    }
};

Models.clean = function(form_id) {
    document.getElementById(form_id).reset();
};
Models.modal_close = function () {
    $(".uk-modal-close").click();
};

Models.redirect = function (page_name) {
    window.location=path+page_name;
};
Models.notify = function (message='Changed has been saved',pos="top-center",timeout="5000") {
    UIkit.notify({
        message: message,
        status:  '',
        timeout: timeout,
        group: null,
        pos: pos,
        onClose: function() {

        }
    });

};

Models.have = function (element){
    if($(element).length>0){
        return true;
    }
    else{
        return false;
    }
};
Models.response = function (data) {
    UIkit.modal.info(data);
};
Models.get_form_data = function (form_name) {
    var form_data=new FormData($(form_name)[0]);
    return form_data;

};

Models.confirm = function(action, message = "Are you sure?",oncancel = function () {},options={labels:{Ok:"Ok",Cancel:"Cancel"},onModalShow:function () {}}){

    Models.confirm_positive(message,function () {
        action();
    },function () {
        oncancel();
    },options);
};

Models.delete_confirm = function(action,oncancel = function () {},options={labels:{Ok:"Ok",Cancel:"Cancel"},onModalShow:function () {}}){
    let content = "<h3>Deletion process</h3>";
    content += '<div class="uk-grid modal-with-delete-reason" data-uk-grid-margin="">' +
        '<div class="uk-width-medium-1-1">' +
        '<label>Enter reason</label>'+
        '<input type="text"  class="md-input" name="reason"> '+
        '</div>'+
        '<div class="uk-width-medium-1-1">' +
        '<input type="text" style="display:none;">' +
        '</div>' +
        '<div class="uk-width-medium-1-1">' +
        '<label>Your password</label>'+
        '<input type="password" class="md-input" name="password"> '+
        '</div>';
    content += '</div>';
    Models.confirm_positive(content,function () {
        action();
    },function () {
        oncancel();
    },options);
};


Models.confirm_positive = function(content="Are you sure?", onconfirm, oncancel,custom_options={onModalShow:function () {}}) {
    let UI = UIkit;
    var options = arguments.length > 1 && arguments[arguments.length-1] ? arguments[arguments.length-1] : {};
    Object.assign(options,custom_options);
    onconfirm = UI.$.isFunction(onconfirm) ? onconfirm : function(){};
    oncancel  = UI.$.isFunction(oncancel) ? oncancel : function(){};
    options   = UI.$.extend(true, {bgclose:false,stack:true, keyboard:true, modal:true, labels:UI.modal.labels}, UI.$.isFunction(options) ? {}:options);

    var modal = UI.modal.dialog(([
        '<div class="uk-margin uk-modal-content">'+content+'</div>',
        '<div class="uk-modal-footer uk-text-right"><button class="uk-button js-modal-confirm">'+options.labels.Ok+'</button> <button class="uk-button uk-button-primary js-modal-confirm-cancel">'+options.labels.Cancel+'</button></div>'
    ]).join(""), options);

    modal.element.find(".js-modal-confirm, .js-modal-confirm-cancel").on("click", function(){
        UI.$(this).is('.js-modal-confirm') ? onconfirm(modal) : oncancel(modal);
        modal.hide();
    });
    modal.on('show.uk.modal', function(){
        options.onModalShow(modal);
    });

    return modal.show();
};


// using jQuery
Models.getCookie = function (name) {
    var cookieValue = null;
    if (document.cookie && document.cookie !== '') {
        var cookies = document.cookie.split(';');
        for (var i = 0; i < cookies.length; i++) {
            var cookie = jQuery.trim(cookies[i]);
            // Does this cookie string begin with the name we want?
            if (cookie.substring(0, name.length + 1) === (name + '=')) {
                cookieValue = decodeURIComponent(cookie.substring(name.length + 1));
                break;
            }
        }
    }
    return cookieValue;
};
Models.csrftoken = Models.getCookie('csrftoken');

Models.request = function (form_name,call_back,loading=true,extra_data=[],extra_images=[],fancy_tree=[]){
    var form_data=Models.get_form_data(form_name);
    for(item in extra_images){
        form_data.append(extra_images[item],document.getElementById(extra_images[item]).files[0]);
    }
    var tree_keys=Object.keys(fancy_tree);
    if(tree_keys.length>0){

        for(item in fancy_tree){    $(fancy_tree[item].element_name).fancytree("getTree").generateFormElements(fancy_tree[item].selected_name,fancy_tree[item].active_name);

        }
        form_data=Models.get_form_data(form_name);
    }
    for(item in extra_data){
        var field_name=extra_data[item].name;
        var value=extra_data[item].value;
        form_data.append(field_name,value);

    }
    let token = form_data.get("csrfmiddlewaretoken");
    if (!token){
        if(form_name === ""){
            form_data.append("csrfmiddlewaretoken",Models.csrftoken);
        }
        else {
            // form_data.append("csrfmiddlewaretoken",document.getElementsByName('csrfmiddlewaretoken')[0].value);
        }

    }

    if(loading){
       Models.loading_on();
       }

    $.ajax({
        url:"/control/request/",
        data:form_data,
        type:"POST",
        processData: false,
        contentType: false,
        // dataType:"json",
        success:function(data,status){
            if (loading) {
                Models.loading_off();
            }
            call_back(data,status);
        },
        complete:function (xhr,status) {
            if(status != "success"){
                let error=xhr.responseText;
                console.log(error);
            }
        }

    });
};

Models.form_data_maker = function (form_element_name,extra_data={},extra_images=[],fancy_tree=[],data_list=[],form_data_objects=[]) {
    // form name format like ("element")/ like jquery selector
    var form_data=Models.get_form_data(form_element_name);

    // Image an array []
    //format is array = [file_input_id_name]
    //example <input type='file' id='image'> array key is (image)
    for(item in extra_images){
        form_data.append(extra_images[item],document.getElementById(extra_images[item]).files[0]);
    }

    // tree make follow the fancytree rules
    //array format [{},{}]
    // tree = [
    //      {
    //         element_name:".categories.fancytree_radio" ,
    //         selected_name:"category" ,
    //         active_name:"parent"
    //      }
    //  ];
    //
    //
    for(item in fancy_tree){
        if ($(fancy_tree[item].element_name).length){
            $(fancy_tree[item].element_name).fancytree("getTree").generateFormElements(fancy_tree[item].selected_name,fancy_tree[item].active_name);

        }

    }
    form_data=Models.get_form_data(form_element_name);

    // extra data followed by object = {name:"xxxx",age:"xxx",other:"xxxx"}
    for(var item in extra_data){
        var field_name= item;
        var value=extra_data[item];
        form_data.append(field_name,value);
    }
    //csrf token for python security
    // form_data.append("csrfmiddlewaretoken",Models.csrftoken);
    // for(x of form_data.values()){
    //     console.log(x);
    // }


    //data list as form data
    for (let item of data_list){
        let name = item.name;
        let value = item.value;
        let file = item.file;
        if (file === undefined){
            form_data.append(name,value)
        }
        else{
            form_data.append(name,value,file)
        }

    }

    if (form_data_objects.length){
        for (let o_form_data of form_data_objects){
            for (var pair of o_form_data.entries()) {
                form_data.append(pair[0], pair[1]);
            }
        }

    }

    return form_data;

};

//// angular js support
Models.active_button = function (){
    return $("button[active='true']").attr('data-button-name');
};

Models.add_action = function(response,$location=null,url=""){
     let status = response.status;
    if (status){
        ///First notify a message top bar
        let message = response.messages;
            message = Models.notify_message(message);
        let active_button = Models.active_button();
        if(active_button === 'save_and_new'){
            Models.clean("form");
            Models.update_inputs();
        }
        // If button name save, page redirect to profile page
        else{
            if (url !== ""){
                $location.path(url);
            }
            else{
                if(active_button === 'save_and_new'){
                    // Models.clean("form");
                    $("[type='reset']").click();
                    // console.log($("[type='reset']"));
                    Models.update_inputs();
                }
            }

        }
    }
};
Models.server_success_response = function(response){
     let status = response.status;
    if (status){
        ///First notify a message top bar
        let message = response.messages;
            message = Models.notify_message(message);
    }
};

Models.information_filter = function(data){
    let messages = Models.unique_array(data.messages);
    let errors = Models.unique_array(data.errors);
    let m_length = messages.length;
    let e_length = errors.length;
    let info_html = "";
    // If message available
    if(!data.status){
        if (m_length) {
            let message_html = "<h3>Message</h3>";
            for (let message in messages) {
                message_html += "<p>" + messages[message] + "</p>";
            }
            info_html += message_html;
        }
    }
    // If error available
    if (e_length) {
        let error_html = "<h3>Error</h3>";
        for (let error in errors) {
            error_html += "<p>" + errors[error] + "</p>";
        }
        info_html += error_html;
    }
    return info_html;
};
Models.informer = function(data){
    if(data.status !== undefined) {
        // if (!data.status) {
        let messages = data.messages;
        let errors = data.errors;
        let m_length = messages.length;
        let e_length = errors.length;
        let info_html = Models.information_filter(data);
        if (e_length) {
            console.log(data)
        }
        if(info_html){
            Models.smart_informer(1,info_html);
        }

    }
};
Models.server_response = function(data){
    let html = "<h3>Server response</h3>";
    html += data;
    Models.smart_informer(1,html);
};

Models.is_number = function(str){
    let result = false;
    let check = str.toString().search(/^[+-]?(?=.)(?:\d+,)*\d*(?:\.\d+)?$/);
    if (check === 0){
        result = true;
    }
    return result;
};
Models.is_multiple_form_key = function(str){
    let result = false;
    let check = str.toString().search(/^.+[\[][\]]$/);
    if (check === 0){
        result = true;
    }
    return result;
};

Models.get_selected_branch_id = function(){
    let result = '';
    if ($(".sidebar_main_header .sidebar_actions .branch-selectize").length){
        result = $(".sidebar_main_header .sidebar_actions .branch-selectize").val();
    }
    return result;
};


Models.$http = function($http,data,call_back,loading = true,request_url="request",validation = true,$scope=null,method="POST"){
    if(loading){
        Models.loading_on();
        /// disable sub button of form
        $("form button").addClass("disabled");
    }
    //// if bangla language support all bangla number convert into english
    let bangla_switch = Models.bangla_switch();
    if (bangla_switch){
        let entries = data.entries();
        let multiple_entries = [];
        for (let entry of entries){
            let key = entry[0];
            let value = entry[1];
            let b2e = Models.number_conversion(value,"b2e");
            if (Models.is_number(b2e)){
                if (Models.is_multiple_form_key(key)){
                    multiple_entries.push({
                        key: key,
                        value: b2e
                    });
                }
                else{
                    data.set(key,b2e);
                }

            }
            else{
                if (Models.is_multiple_form_key(key)){
                    multiple_entries.push({
                        key: key,
                        value: value
                    });
                }
            }

        }
        if (multiple_entries.length){
            let unique_multiple_entries = Models.unique_array(multiple_entries);
            for (let entry of unique_multiple_entries){
                data.delete(entry.key);
            }
            for (let entry of multiple_entries){
                data.append(entry.key,entry.value);
            }

        }
    }

    data.set("ui_branch_id",Models.get_selected_branch_id());

    if (!loading) {
        $(".uk-progress-bar").css({
            width:"0%"
        });

        $(".uk-progress-bar").text("0%");
        // $(".uk-progress").removeClass("uk-hidden");


    }

    if (Models.connection){
        // When connection is on
        $http({
            method : method,
            url : request_url,
            data : data,
            headers: { 'Content-Type': undefined},
            uploadEventHandlers: {
                progress: function(e) {
                    if (e.lengthComputable && !loading) {
                        $(".uk-progress-bar").css({
                            width:Math.round((e.loaded / e.total) * 100)+"%"
                        });

                        $(".uk-progress-bar").text(Math.round((e.loaded / e.total) * 100)+"%");


                    }
                }
            }

        }).then(
            function (response) {
                $("form button").removeClass("disabled");
                let data = response.data;
                let status = response.status;
                if (loading){
                    Models.loading_off();
                }

                if (validation){
                    Models.informer(data);
                    if (typeof data !== "object"){
                        Models.server_response(data);
                    }
                }
                call_back(data,status);

            },
            function(response) {
                $("form button").removeClass("disabled");
                let data = response.data;
                if (data === undefined){
                    data = response;
                }
                if (loading){
                    Models.loading_off();
                }
                if (validation){
                    if (typeof data !== "object"){
                        Models.server_response(data);
                    }
                }

            })
    }
    else{
        Models.offline_request_response(data,function (response) {
            $http({
                method : "POST",
                url : request_url,
                data : data,
                headers: { 'Content-Type': undefined},
            }).then(
                function () {
                    if (loading){
                        Models.loading_off();
                        $("form button").removeClass("disabled");
                    }
                    call_back(response);
                    if (validation){
                        Models.informer(response);
                        if (typeof data !== "object"){
                            Models.server_response(response);
                        }
                    }

                },
                function(response) {


                })
        },$scope);



    }
};

Models.notify_message = function(messages){
    let m_length = messages.length;
    let info_html = "";
    // If message available
    if(m_length){
        let message_html = '';
        for (let message in messages) {
            message_html += "<p>"+messages[message]+"</p>";
        }
        info_html += message_html;
        Models.notify(info_html,"top-center",5000)
    }
};
Models.update_inputs = function(){
    $("input,.md-input").each(function () {
        altair_md.update_input($(this));
    });

};

Models.init_requirement = function(){
    altair_md.inputs();
    altair_forms.switches();
    altair_md.checkbox_radio();
    altair_md.fab_toolbar();
    Models.update_inputs();
    // Models.dropify();
};

Models.dropify = function(options={},elem='.dropify'){
    let default_options = {
        imgFileExtensions:['png', 'jpg', 'jpeg', 'gif', 'bmp','webp']
    };
    Object.assign(default_options,options);
  return $(elem).dropify(default_options);
};

Models.demo_countries_init = function(element = ".countries"){
    let country_selectize = Models.custom_selectize(element)
};

Models.drug_drop_upload = function(params,call_back,options={}) {
    var progressbar = $("#file_upload-progressbar"),
        bar         = progressbar.find('.uk-progress-bar'),
        settings    = {
            action: 'request', // Target url for the upload
            allow : '*.(json)', // File filter  format like jpg|jpeg|gif|png
            params : params,
            loadstart: function() {
                bar.css("width", "0%").text("0%");
                progressbar.removeClass("uk-hidden");

            },
            progress: function(percent) {
                percent = Math.ceil(percent);
                bar.css("width", percent+"%").text(percent+"%");
            },
            allcomplete: function(response,xhr) {

                bar.css("width", "100%").text("100%");
                setTimeout(function(){
                    progressbar.addClass("uk-hidden");
                }, 250);
                setTimeout(function() {
                    UIkit.notify({
                        message: "Upload Completed",
                        pos: 'top-right'
                    });
                },280);
                try {
                    let data = JSON.parse(response);
                    Models.informer(data);
                    call_back(data,status);
                }catch (e) {
                    Models.server_response(response);
                }


            }
        };
        $.extend(settings,options);

    var select = UIkit.uploadSelect($("#file_upload-select"), settings),
        drop   = UIkit.uploadDrop($("#file_upload-drop"), settings);
};

Models.find_index = function (docs,key,value) {
  let index_number=docs.findIndex(x => x[key] === value);
  return index_number;
};

Models.search_in_array = function(array,keyword){
    let result = array.filter(item => item.indexOf(keyword) > -1);
    return result;
};
Models.menu_maker = function (parent_id,main_menus,include=false){
    let menu_list = [];
    let menus = Models.custom_filter(main_menus,"parent_id",parent_id,true);
    for (let x in menus){
        let item = menus[x];
        let menu_id = item.id;
        let exist = true;
        if (include){
            let possible = include.indexOf(menu_id);

            if (possible !== -1 || item.menu_type === 'multiple'){
                exist = true;
            }
            else{
                exist = false;
            }
        }
        if (exist){
            item['menus'] = Models.menu_maker(menu_id,main_menus,include);
            menu_list.push(item);
        }

    }
    return menu_list;
};
Models.tree_maker_processor = function (parent_id,list_of_data){
    let tree = [];
    let tree_by_parent = Models.filter_in_array(list_of_data,{parent_id:parent_id},true);
    for (let item of tree_by_parent){
        let menu_id = item.id;
        item['tree'] = Models.tree_maker_processor(menu_id,list_of_data);
        tree.push(item);
    }
    return tree;
};

Models.tree_maker = function (list_of_data){
    let tree = [];
    let tree_by_parent = Models.filter_in_array(list_of_data,{parent_id:0},true);
    for (let item of tree_by_parent){
        let menu_id = item.id;
        item['tree'] = Models.tree_maker_processor(menu_id,list_of_data);
        tree.push(item);
    }
    return tree;
};

Models.get_main_menus = function($http,$rootScope,call_back){
    if ($rootScope.main_menus !== undefined){
        call_back($rootScope.main_menus);
    } else{
        Models.retrieve_data($http,"main_menus",{},function (data,status) {
            if (data.find_data !== undefined){
                $rootScope.main_menus = data.find_data;
                call_back(data.find_data);

            }
            else{
                console.info('data not found');
            }
        },{},true);
    }
};
Models.user_menu_init = function($http,$rootScope,call_back){
    Models.get_basic_info($http,$rootScope,function () {
        Models.get_main_menus($http,$rootScope,function (data) {
            data = Models.filter_in_array(data,{side_bar_view:1},true);
            let controller_type = Models.logged_user_type($rootScope);
            if (controller_type === 'auditor'){
                controller_type = "admin";
            }

            let include = false;
            if (controller_type === "admin"){
                let access_menus = Models.user_access_menus($rootScope);
                let access_keys = [];
                for (access_menu of access_menus){
                    access_keys.push(Number(access_menu.value));
                }
                include = access_keys;
            }

            let main_menus = Models.filter_in_array(data,{[controller_type]:1,active:1},true);

            if (main_menus.length && Models.logged_user_id($rootScope)){
                let parent_menus = Models.custom_filter(main_menus,"parent_id",0,true);
                let menu_list = [];
                for (let x in parent_menus){
                    let item = parent_menus[x];
                    let menu_id = item.id;
                    let new_menus = Models.menu_maker(menu_id,main_menus,include);
                    if(new_menus.length || item.menu_type === 'single'){
                        item['menus'] = new_menus;
                        if (Models.logged_user_type($rootScope) === "admin"){
                            if (item.menu_type === 'single' && Models.main_menu_right(menu_id,$rootScope)){
                                menu_list.push(item);
                            }
                            else if (item.menu_type !== 'single') {
                                menu_list.push(item);
                            }
                        }
                        else{
                            menu_list.push(item);
                        }


                    }
                }
                call_back(menu_list);
            }
            else{
                call_back([]);
            }

        });
    });

};

Models.tags_maker = function(element,options = {}){
    $(element).not("input.selectized,.multi.tags,.plugin-remove_button,.selectize-dropdown,.selectize-control").each(function () {
        let default_options = {
            delimiter: ',',
            persist: true,
            valueField: 'value',
            labelField: 'label',
            plugins:{
                'remove_button': {
                    label: ''
                }
            },
            searchField: ['label','value','mobile'],
            create: function(input) {
                return {
                    value: input,
                    label: input
                }
            },
            onDropdownOpen: function($dropdown) {
                $dropdown
                    .hide()
                    .velocity('slideDown', {
                        begin: function() {
                            $dropdown.css({'margin-top':'0'})
                        },
                        duration: 200,
                        easing: easing_swiftOut
                    });

            },
            onDropdownClose: function($dropdown) {
                $dropdown
                    .show()
                    .velocity('slideUp', {
                        complete: function() {
                            $dropdown.css({'margin-top':''})
                        },
                        duration: 200,
                        easing: easing_swiftOut
                    })
            },
            heightAdjust:function (instance) {
                setTimeout(function () {
                    let height_of_items = $(instance.$control).outerHeight();
                    $(instance.$wrapper).height(height_of_items - 4);

                    $(window).resize(function () {
                        let height_of_items = (instance.$control).height();
                        $(instance.$wrapper).height(height_of_items - 4);
                    })
                });

            }
        };
        $.extend(default_options,options);
        $(this).selectize(default_options);
    });
};


Models.custom_selectize = function(element,options = {},element_type=false /* just name or html object*/){


    if(element_type){
        var available=Models.have(element,true);
    }
    else{
        var available=Models.have(element);
    }
    if(available){
        if(element_type){
            var this_elem=element;
        }
        else{
            var this_elem=$(element);
        }

        this_elem.not("select.selectized,.plugin-remove_button,.selectize-dropdown,.selectize-control").each(function () {
            let default_options = {
                plugins:{
                    'remove_button': {
                        label: ''
                    }
                },
                valueField: 'value',
                labelField: 'label',
                searchField: ['label'],
                defaultSearchField: ['label'],
                advanceSearchOption:false,
                dropDownAnimation:true,
                hideSelected: true,
                selectOnTab:false,
                sortField: [
                    {
                        field: 'label',
                        direction: 'asc'
                    },
                ],

                heightAdjust:function (instance) {
                    setTimeout(function () {
                        let height_of_items = $(instance.$control).outerHeight();
                        $(instance.$wrapper).height(height_of_items - 4);

                        $(window).resize(function () {
                            let height_of_items = (instance.$control).height();
                            $(instance.$wrapper).height(height_of_items - 4);
                        })
                    });

                }

            };
            let dropdownevents = {
                onDropdownOpen: function($dropdown) {
                    $dropdown
                        .hide()
                        .velocity('slideDown', {
                            begin: function() {
                                $dropdown.css({'margin-top':'0'})
                            },
                            duration: 200,
                            easing: easing_swiftOut
                        });

                },
                onDropdownClose: function($dropdown) {
                    $dropdown
                        .show()
                        .velocity('slideUp', {
                            complete: function() {
                                $dropdown.css({'margin-top':''})
                            },
                            duration: 200,
                            easing: easing_swiftOut
                        })
                },
            };

            if (options.plugins !== undefined){
                Object.assign(options.plugins,default_options.plugins);
            }

            $.extend(default_options,options);

            if (default_options.dropDownAnimation){
                $.extend(default_options,dropdownevents);
            }

            let estimate_elem = $(this);
            let default_search_keys = default_options.searchField;

            if(default_options.searchField.length > 1 && default_options.advanceSearchOption){
                estimate_elem.wrap('<div class="uk-input-group selectize-advance-option"></div>');
                estimate_elem.after('<span class="uk-input-group-addon">' +
                    '<div class="uk-button-dropdown" data-uk-dropdown="{mode:\'click\',pos:\'left-top\'}">' +
                    '            <i class="material-icons md-icon">more_vert</i>' +
                    '            <div class="uk-dropdown">' +
                    '            <labe>Search options</labe>' +
                    '                <input type="text" class="search-keys">' +
                    '            </div>' +
                    '        </div>' +
                    '</span>');
            }

            estimate_elem.selectize(default_options);
            if(default_options.searchField.length > 1 && default_options.advanceSearchOption){
                let wrap = estimate_elem.closest(".selectize-advance-option");
                let key_selector = wrap.find(".search-keys");
                Models.tags_maker(key_selector, {
                    placeholder: "Search options",
                    create: false,
                    plugins: {
                        'remove_button': {
                            label: ''
                        }
                    },
                    onChange: function (search_fields) {
                        if (search_fields === "") {
                            search_fields = [];
                        }
                        else {
                            search_fields = search_fields.split(",");
                        }
                        let parent_selectize = $(this.$input).closest(".selectize-advance-option").find("select").get(0).selectize;
                        if (!search_fields.length) {
                            search_fields.push("label");
                        }
                        parent_selectize.settings.searchField = search_fields;

                        Models.selectize_height_reinitialized(this);
                    },
                    onInitialize: function () {
                        let instance = this;
                        let defaultSearchField = default_options.defaultSearchField;
                        for (let item of default_search_keys) {
                            instance.addOption({value: item, label: Models.readable_text(item)});
                        }
                        for(let item of defaultSearchField){
                            instance.addItem(item);
                        }
                        key_selector.next(".selectize-control.search-keys").css("min-height","30px");

                        $(instance.$input).closest(".uk-button-dropdown").on("show.uk.dropdown",function (e) {
                            Models.selectize_height_reinitialized(instance);

                        });

                    }
                });

                $(key_selector).next(".selectize-control").find(".items").on("click", "a", function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                });
            }
        });
    }
    else{
        console.log("Not exist select element!");
    }
};





Models.get_countries = function ($http,call_back) {
    if(Models.countries.length){
        let categories = Models.countries;
        call_back(categories);
    }
    else{
        let function_name = "countries()";
        let extra_data = Models.retrive_request_object(function_name);
        let form_data = Models.form_data_maker("",extra_data);

        Models.$http($http,form_data,function (response) {
            call_back(response.find_data);
        })
    }
};

Models.countries_init = function ($http,call_back=function () {}) {
    Models.get_countries($http,function (countries) {
        Models.countries = countries;
        Models.custom_selectize(".country-code-selector",{
            onInitialize:function () {
                for (let x in countries){
                    let item = countries[x];
                    let country_code = item.callingCodes[0];
                    let label = item.alpha2Code+" ("+country_code+")";
                    let value = country_code;
                    let opt_ob = {label: label, value: value};
                    this.addOption(opt_ob);
                    countries[x].calling_code = country_code;
                }
                call_back(this);
            },
            onChange: function (item) {
                let country = Models.custom_filter(countries,'calling_code',item);
                let country_name_field = $(".own-country-name");
                let nationality = {
                    country_name: country.name,
                    calling_code: country.calling_code,
                    region: country.region,
                    flag: country.flag
                };
                Models.selected_country = nationality;
                country_name_field.val(country.name);
                altair_md.update_input(country_name_field);
            }

        });
    });

};


Models.sp_selectize_init = function(list=[],service){
    $(".tags").each(function () {
        Models.tags_maker(this,{
            create:false
        });
    });
    Models.custom_selectize(".specification_selectize",{
        placeholder:"Select specification",
        onInitialize: function () {
            for (let x in list){
                this.addOption(list[x]);
            }
        },
        onChange: function (item) {
            let categories = Models.categories;
            let elem = $(this)[0].$input;
            let cat_id = $(".category-selector").val();
            let specifications = Models.custom_filter(categories,"category_id",cat_id).specifications;
            let values = specifications[item];
            let tag = elem.closest("#d_form_row").find("input.tags");
            let new_instance = tag.get(0).selectize;
                new_instance.clearOptions();
            let tag_list = values.split(",");

            for(let x in tag_list){
                let ob = {
                    text:tag_list[x],
                    value:tag_list[x]
                };
                new_instance.addOption(ob);
            }
        }
    });
};


Models.get_specifications = function(category_id){
    let categories = Models.categories;
    let specifications = Models.custom_filter(categories,"category_id",category_id).specifications;
    let list = [];
    for (let sp in specifications){
        let ob = {
            label:sp,
            value:sp
        };
        list.push(ob);

    }
    Models.sp_list = list;
    return list;
};
//this for barcode generator
Models.bar_code_selectize_init = function (barcodes,$scope) {
    Models.custom_selectize(".bar-code-selectize",{
        onInitialize: function () {
            for (let x in barcodes){
                let item = barcodes[x];
                let label = item.name;
                let value = item.label;
                let opt_ob = {label: label, value: value};
                this.addOption(opt_ob)
            }
        },
        onChange: function (item) {
            let info = Models.custom_filter(barcodes,"label",item);
            let details = info.comment;
                details += "\n Support:"+info.support;
                details += "\n Length:"+info.length;
                $scope.$apply(function () {
                    $scope.details = details;
                });

        }
    });
    Models.bar_codes = barcodes;
};

Models.data_load = function ($http, $scope, $rootScope, $timeout,call_back) {
    ///function and query from parent controller
    let collection_name = $scope.collection_name;
    let query = $scope.data_query;
    let option = $scope.query_option;
        query = JSON.stringify(query);
        option = JSON.stringify(option);
        $rootScope.rows = [];

    let skip = ($scope.page-1)*$scope.limit;
    // console.log($scope.page);
    if(skip>=0 && skip<$scope.total) {
        $scope.prev_switch = 1;
        let method = "";
            if ($scope.custom_function !== undefined){
                method = $scope.custom_function.function_name;
                let params = $scope.custom_function.parameteres;
                let params_join = params.join();
                if (params.length){
                    params_join += ",";
                }
                method +=  "("+params_join+"'"+$scope.limit+"','"+skip+"')";
            }
            else{
                method = "request_collection_data('" + collection_name + "'," + query + "," + option + ",'" + $scope.limit + "','" + skip + "')";
            }

        let extra_data = Models.retrive_request_object(method);
            extra_data['query'] = query;
        let form_data = Models.form_data_maker("", extra_data);
        Models.$http($http, form_data, function (response, status) {
            // console.log(response);
            let finds = response.find_data || [];
            $rootScope.rows = finds;
            $timeout(function () {
                if (finds.length) {
                    $scope.filtered = $scope.limit * $scope.page;
                    $scope.start_row = $scope.filtered - $scope.limit;
                    altair_md.checkbox_radio();
                    $rootScope.require();
                    if (!$("#ts_pager_filter[role]").length) {
                        altair_tablesorter.pager_filter_example();
                        Models.custom_selectize(".ts_gotoPage",{
                            create: function(input) {
                                return {
                                    value: input,
                                    label: input
                                }
                            },
                        });
                        Models.custom_selectize(".pagesize");
                    }
                    $("#ts_pager_filter").trigger("update");

                    let page_instance = $(".ts_gotoPage").get(0).selectize;
                    page_instance.setValue($scope.page);
                    page_instance.on("change", function (value) {
                        $scope.$apply(function () {
                            $scope.page = value;
                            // $scope.change();
                        })
                    });
                    let limit_instance = $(".pagesize").get(0).selectize;
                    limit_instance.setValue($scope.limit);
                    limit_instance.on("change", function (value) {
                        $scope.$apply(function () {
                            $scope.limit = value;
                            // $scope.change();
                        })
                    });
                }

            });
            call_back(response, status);
        });
    }
    else if(skip <= 0){
        $scope.prev_switch = 0;
        Models.custom_selectize(".ts_gotoPage");
        Models.custom_selectize(".pagesize");
    }
    else if(skip >= $scope.total){
        $scope.next_switch = 0;
        Models.custom_selectize(".ts_gotoPage");
        Models.custom_selectize(".pagesize");
    }

};

Models.export_data_from_data_table = function ($http,options={}, call_back=function () {}) {
    let default_options = {
        "columns": "*",
        "sql":"",
        "sql_data": {},
        "table_name":"",
        "limit":0,
        "skip":0,
        "data":{}
    };
    Object.assign(default_options,options);
    ///function and query from parent controller
    let default_data = {
        query_data:JSON.stringify({
            sql:default_options.sql,
            sql_data:default_options.sql_data,
            columns:default_options.columns
        }),
        export:true
    };
    Object.assign(default_data,default_options.data);
    let other = {
            data: default_data
        }
    ;
    Models.request_sender($http,"get","request_data_list",function (response) {
        if (response.status){
            let download_info = response;
            Models.file_downloader($http,download_info,function () {
                call_back(response);
            })
        }
    },["'"+default_options.table_name+"'",default_options.limit,default_options.skip],other);
};

Models.file_downloader = function($http, download_info, call_back, with_date = false) {
    let pathoffile = download_info.file_path;
    let filename = download_info.file_name;

    let link = document.createElement("a");
    link.setAttribute('target', "_blank");

    if (with_date) {
        let split_link = pathoffile.split("/");
        if (split_link.length) {
            let split_file_name = split_link[split_link.length - 1];

            if (split_file_name !== undefined && split_file_name !== "") {
                let dotIndex = split_file_name.indexOf(".");
                if (dotIndex !== -1) {
                    let base_name = split_file_name.substring(0, dotIndex);
                    let extension = split_file_name.substring(dotIndex); // Includes all extensions like .sql.gz
                    let timestamp = moment().format("DD-MM-YYYY HH-mm A");
                    filename = `${base_name}_${timestamp}${extension}`;
                } else {
                    // No extension found, just append date
                    let timestamp = moment().format("DD-MM-YYYY HH-mm A");
                    filename = `${split_file_name}_${timestamp}`;
                }
            }
        }
    }

    link.setAttribute('download', filename);
    link.href = pathoffile;
    document.body.appendChild(link);
    link.click();
    link.remove();
};


Models.total_counter = function($http, $scope,call_back){
    ///function and query from parent controller
    let data = {
        "columns": "*",
        "sql":"",
        "sql_data": {}
    };
    Object.assign(data,$scope.query_data);
    let collection_name = $scope.collection_name;
    let method = "request_data_list('" + collection_name + "',0,0,true)";
    let extra_data = Models.retrive_request_object(method);
    extra_data['query_data'] = JSON.stringify(data);
    if ($scope.more_data !== undefined) {
        Object.assign(extra_data,$scope.more_data);
    }
    let form_data = Models.form_data_maker("",extra_data);
    Models.$http($http,form_data,function (response,status) {
        // console.log(response);
        call_back(response,status);
    });
};
Models.request_data_load = function ($http, $scope, $rootScope, $timeout,call_back,not_more_call_back=function () {},loading=true) {
    let data = {
        "columns": "*",
        "sql":"",
        "sql_data": {}
    };
    Object.assign(data,$scope.query_data);
    let collection_name = $scope.collection_name;
    let skip = $scope.skip;
    if ($scope.next_load){
        let method = "request_data_list('" + collection_name + "','" + $scope.limit + "','" + skip + "')";

        let extra_data = Models.retrive_request_object(method);
        extra_data['query_data'] = JSON.stringify(data);
        let form_data = Models.form_data_maker("", extra_data);
        Models.$http($http, form_data, function (response, status) {
            let finds = response.data || [];
            if (finds.length) {
                for (let item of finds) {
                    /// check duplicate has been exist , but check first data length maximum 5000
                    if ($scope.rows.length <= 5000){
                        if (Models.unique_checker($scope.rows,item)){
                            $scope.rows.push(item);
                            $scope.skip += 1;
                        }
                    }
                    else{
                        $scope.rows.push(item);
                        $scope.skip += 1;
                    }
                }
            }
            else if($scope.rows){
                not_more_call_back();
                $scope.next_load = 0;
            }

            $timeout(function () {
                call_back(response, status);
            });

        },loading);
    }

};

Models.activate = function ($http,$rootScope,activate_id,call_back = function () {}) {
    let function_name = "activate(request,'"+activate_id+"')";
    let extra_data = Models.common_request_object(function_name);
    let form_data = Models.form_data_maker("",extra_data);

    Models.$http($http,form_data,function (response,status) {
        call_back(response,status);
    });
};

Models.get_basic_info = function ($http,$rootScope,call_back) {
    if ($rootScope.basic_info !== undefined){
        call_back($rootScope.basic_info);
    } else{
        Models.retrieve_data($http,"basic_info",{},function (data,status) {
            if (data.status){
                $rootScope.basic_info = data.basic_info;
                call_back(data.basic_info);
            }
        },{},true);
    }
};

Models.retrieve_data = function ($http, collection_name, query,call_back,option={},function_name=false,parameteres = []) {
    query = JSON.stringify(query);
    option = JSON.stringify(option);
    let method = "";
    if (function_name) {
        method = collection_name;
        let params = parameteres;
        let params_join = params.join();
        method += "(" + params_join + ")";
    }
    else{
        method = "request_collection_data('" + collection_name + "'," + query + "," + option + ")";
    }
    // console.log(method);
    let extra_data = Models.retrive_request_object(method);
        extra_data['query'] = query;
    let form_data = Models.form_data_maker("", extra_data);
    Models.$http($http,form_data,function (response,status) {
        call_back(response,status);
    })
};

Models.request_sender = function ($http,type,function_name,call_back,parameteres = [],other_feature={},$scope=null,loading=true) {
    // let query = JSON.stringify(hidden_data);
    let options = {
        form_name:"",
        form_data_objects:[],
        data:{},
        images: [],
        fancy_tree:[],
        data_list: [],
        method:"POST"
    };
    Object.assign(options,other_feature);
    let method = function_name;
    let params = parameteres;
    let params_join = params.join();
    method += "(" + params_join + ")";
    let extra_data = {};
    if (type === "get"){
        extra_data = Models.retrive_request_object(method);
    }
    else if (type === "post"){
        extra_data = Models.passed_request_object(method);
    }
    else if (type === "update"){
        extra_data = Models.modify_request_object(method);
    }
    else if (type === "other"){
        extra_data = Models.other_request_object(method);
    }

    // extra_data['hidden_data'] = query;
    Object.assign(extra_data,options.data);
    let form_data = Models.form_data_maker(options.form_name, extra_data,options.images,options.fancy_tree,options.data_list,options.form_data_objects);
    if ($(".multiple-file-uploader[name='image[]']").length){
        let file_input = $(".multiple-file-uploader[name='image[]']")[0];
        let total_files = file_input.totalFiles;
        if (total_files !== undefined){
            if (total_files.length){
                form_data.delete('image[]');
                // Add all files get from saving
                for (var i = 0; i < total_files.length; i++) {
                    form_data.append('image[]', total_files[i].file);
                }
            }

        }
    }

    let start_time = moment().format("YYYY-MM-DD hh:mm:ss");
    Models.$http($http,form_data,function (response,status) {
        let end_time = moment().format("YYYY-MM-DD hh:mm:ss");
        let execution_time = Models.get_time_diff(start_time,end_time);
        // console.log(execution_time);

        call_back(response,status);
    },loading,"request",true,$scope,options.method);
};



Models.merge = function (target_object, new_object) {
    return Object.assign(target_object, new_object);
};
Models.index_number = function(obj,key_name,value){
    return obj.map(function(e) { return e[key_name]; }).indexOf(value);
};


Models.altair_init = function () {
    // page onload functions
        altair_page_onload.init();

        // main header
        altair_main_header.init();

        // main sidebar
        // altair_main_sidebar.init(true);
        // secondary sidebar
        altair_secondary_sidebar.init();

        // top bar
        altair_top_bar.init();

        // page heading
        altair_page_heading.init();

        // material design
        altair_md.init();

        // forms
        altair_forms.init();

        // truncate text helper
        altair_helpers.truncate_text($('.truncate-text'));

        // full screen
        altair_helpers.full_screen();

        // table check
        altair_helpers.table_check();

        // print page
        altair_helpers.print_page();
};
Models.id_info = function (user_id, info_name) {
    if (user_id !== undefined){
        let type = user_id.substr(0,3);
        let serial = user_id.substr(3,10);
        let user_row_id = user_id.substr(13,10);
        let device_row_id = user_id.substr(23,10);
        let option = user_id.substr(33,33);
        let self = type+serial+user_row_id+device_row_id;
        let arr = {"type": type, "serial": serial,user_row_id:user_row_id,device_row_id:device_row_id, "option": option,self:self};
        let result = arr[info_name];
        if (result === undefined){
            return false;
        }
        return result;
    }
    else{
        Models.notify("undefined user id for get id info");
        return false;
    }
};

Models.id_type_name = function (user_id,$rootScope) {
    let id_type = Models.id_info(user_id, 'type');
    let reverse_id_types = Models.object_reverse($rootScope.basic_info.id_types);
    let type_name = reverse_id_types[id_type];
    return type_name;
};
Models.id_type = function (type,$rootScope) {
    return $rootScope.basic_info.id_types[type] || null;
};
Models.id_type_option = function (type,$rootScope) {
    return $rootScope.basic_info.id_type_option[type] || null;
};
Models.member_id_prefix = function (type,$rootScope) {
    return $rootScope.basic_info.member_id_prefix[type] || null;
};



Models.object_reverse = function (object) {
    let reverse_object = {};
    for( let x in object){
        let key = x;
        let value = object[x];
        reverse_object[value] = key;
    }
    return reverse_object;
};


Models.modal = function ($interpolate,$scope,element,call_back) {
    let content = $(element).html();
        let result = $interpolate(content)($scope);
        Models.response(result);
        call_back();
};
Models.form_submit = function (form_name,call_back) {
  $(document).on("submit",form_name,function (e) {
      e.preventDefault();
      e.stopImmediatePropagation();
      call_back(this,e);
  });
};


Models.vendor_id = function ($rootScope) {
    let vendor_id = 0;
    let logged_user_id = $rootScope.basic_info.logged_user_id;
    if (logged_user_id !== undefined){
        let id_type = Models.id_type_name(logged_user_id);
        if (id_type === "admin" || id_type === "employee"){
            let active_vendor_id = $rootScope.basic_info.vendor_id;
            if(active_vendor_id !== undefined){
                vendor_id = active_vendor_id;
            }
        }
        else if(id_type === "vendor"){
            vendor_id = logged_user_id;
        }

    }
    return vendor_id;
};
Models.logged_user_type = function ($rootScope) {
    let user_type = null;
    if ($rootScope.basic_info !== undefined){
        let logged_user_id = $rootScope.basic_info.logged_user_id;
        if (logged_user_id !== undefined && logged_user_id){
            let id_type = Models.id_type_name(logged_user_id,$rootScope);
            user_type = id_type;
        }
    }

    return user_type;
};
Models.logged_user_id = function ($rootScope) {
    let user_id = null;
    if ($rootScope.basic_info !== undefined) {
        let logged_user_id = $rootScope.basic_info.logged_user_id;
        if (logged_user_id !== undefined && logged_user_id) {
            user_id = logged_user_id;
        }
    }
    return user_id;
};
Models.logged_branch_id = function ($rootScope) {
    let user_id = null;
    let logged_branch_id = $rootScope.basic_info.logged_branch_id;
    if (logged_branch_id !== undefined && logged_branch_id){
        user_id = logged_branch_id;
    }
    return user_id;
};

Models.logged_user = function ($rootScope) {
    let user = null;
    if ($rootScope.basic_info !== undefined){
        if ($rootScope.basic_info.logged_user !== undefined){
            user = $rootScope.basic_info.logged_user;
        }
    }
    return user;
};

Models.logged_branch = function ($rootScope) {
    let user = null;
    if ($rootScope.basic_info !== undefined){
        if ($rootScope.basic_info.logged_branch !== undefined){
            user = $rootScope.basic_info.logged_branch;
        }
    }
    return user;
};

Models.software_info = function ($rootScope) {
    let software_info = null;
    if ($rootScope.basic_info !== undefined){
        if ($rootScope.basic_info.software_info !== undefined){
            software_info = $rootScope.basic_info.software_info;
        }
    }
    return software_info;
};
Models.software_setting_by_key = function(key,$rootScope){
    let setting = null;
    let software_info = Models.software_info($rootScope);
    if (software_info){
        let setting_by_key = software_info[key];
        if (setting_by_key !== undefined){
            setting = setting_by_key;
        }
    }
    return setting;
};

Models.basic_info_by_key = function(key,$rootScope){
    let basic_info = $rootScope.basic_info || {};
    return basic_info[key] || null;
};

Models.is_manufacture_switch_on = function($rootScope){
    let result = false;
    let software_setting = Models.software_setting_by_key('required_documents',$rootScope);
    if (software_setting){
        let manufacture = software_setting.manufacture || {};
        for(let key in manufacture){
            if (manufacture[key]){
                result = true;
                break;
            }
        }
    }

    return result;
};


Models.stock_additional_filed_switch = function($rootScope){
    let result = false;
    let item_additional_fields = Models.software_setting_by_key('item_additional_fields',$rootScope);

    Models.basic_info_by_key('stock_types',$rootScope).forEach(function (item,index) {
        if (item_additional_fields[item['additional_field_key']]['active']) {
            result = true;
        }
    });
    return result;


};

Models.is_all_additional_stock_active = function($rootScope){
    let result = false;
    let total_active = 0;
    let item_additional_fields = Models.software_setting_by_key('item_additional_fields',$rootScope);
    let stock_types = Models.basic_info_by_key('stock_types',$rootScope);

    stock_types.forEach(function (item,index) {
        if (item_additional_fields[item['additional_field_key']]['active']) {
            total_active++;
        }
    });

    if (total_active === stock_types.length){
        result = true;
    }
    return result;


};


Models.user_setting_by_key = function(key,$rootScope){
    let setting = null;
    if ($rootScope.basic_info !== undefined){
        let user_settings = $rootScope.basic_info.user_settings;

        if (user_settings !== undefined){
            let estimate_setting = user_settings[key];
            if (estimate_setting !== undefined){
                setting = estimate_setting;
            }
        }
    }

    return setting;
};

Models.cron_types = function ($rootScope) {
    let cron_types = null;
    if ($rootScope.basic_info !== undefined){
        if ($rootScope.basic_info.cron_types !== undefined){
            cron_types = $rootScope.basic_info.cron_types;
        }
    }
    return cron_types;
};



Models.user_access_menus = function ($rootScope) {
    if ($rootScope.basic_info.logged_user !== undefined){
        return $rootScope.basic_info.logged_user.access_menus;
    }

};
Models.main_menu_right = function(menu_id,$rootScope){
    let permission = false;
    if (Models.logged_user_type($rootScope) === "system_designer"){
        permission = true;
        return permission;
    }
    let user_access_menus = Models.user_access_menus($rootScope);
    let get_access_keys = [];
    if ($rootScope.basic_info !== undefined && user_access_menus !== undefined) {
        for (let x of user_access_menus) {
            get_access_keys.push(Number(x.value));
        }
        let exist = get_access_keys.indexOf(menu_id);
        if (exist === -1){
            permission = false;
        }
        else{
            permission = true;
        }
    }
    return permission;
};
Models.menu_permission = function(link,$rootScope){
    let permission = false;
    let logged_user_type = Models.logged_user_type($rootScope);
    if (logged_user_type === "system_designer"){
        permission = true;
    }
    else{
        let user_access_menus = Models.user_access_menus($rootScope);
        let main_menus = $rootScope.main_menus;
        if (main_menus !== undefined){
            let menu_info = Models.filter_in_array(main_menus,{link:link});
            if (menu_info){
                if(logged_user_type !== 'admin'){
                    permission = true;
                }
                else{
                    let menu_id = menu_info.id;
                    let get_access_keys = [];
                    if ($rootScope.basic_info !== undefined && user_access_menus !== undefined) {
                        for (let x of user_access_menus) {
                            get_access_keys.push(Number(x.value));
                        }
                        let exist = get_access_keys.indexOf(menu_id);
                        if (exist === -1){
                            permission = false;
                        }
                        else{
                            permission = true;
                        }
                    }
                }
            }
        }
        else{
            Models.notify("Main menus not defined");
        }

    }

    return permission;
};

Models.page_name = function ($location,part = [],url=null) {
    let path = $location.path();
    if(url){
        path = url;
    }
    let path_part = path.split('/');
    let parts = [];
    parts.push(path_part[1]);
    if (part.length){
        for (let x of part){
            let r = path_part[x];
            if (r !== undefined){
                parts.push(r);
            }
        }
    }
    let result = parts.join("/");
    return result;
};

Models.smart_informer = function (switch_type=1,information="",content_hide=true) {
    // let default_options = {
    //     "element":".message-box",
    //     "close_icon":'<i class=\"material-icons \">close</i>',
    //     "width": "350px",
    //     "top": "0px",
    //     "information": ""
    // };
    // $.extend(default_options,options);
    // console.log(default_options);
    let element = $(".message-box");
    function box_max_height() {
        let body_height = $(window).height();
        let box_height = body_height-100+"px";
        element.children("div").css({
            "max-height": box_height
        });
    }
    box_max_height();
    $(window).resize(function () {
        box_max_height();
    });

    let body_width = $(window).width() + "px";
    let content_element = $("#page_content");

    if (switch_type){
        /*
        "expected expression, got '<'" error for script tag exist in php request return ;
        *
        * */
        element.children("div").html(information);
        element.addClass("active");
        if (content_hide){
            content_element.addClass('overlay')
        }
    }
    else{
        element.removeClass("active");
        if (content_hide){
            content_element.removeClass('overlay')
        }
    }
    $(".message-box-close").click(function (e) {
        e.stopImmediatePropagation();
        Models.smart_informer(0);
    });
};

Models.main_header_status = function (switch_type=1,information="") {
    let status_bar = $(".footer-informer");
    let content_element = status_bar.find(".content");
    if (switch_type){
        status_bar.removeClass("uk-hidden");
        if (status_bar.hasClass("show")){
            content_element.html(information);
        }
        else{
            status_bar.addClass("show");
            content_element.html(information);
        }
    }
    else{
        status_bar.removeClass("show").addClass("uk-hidden");
    }

    $(".footer-informer").on("click",".close-button",function () {
        status_bar.removeClass("show").addClass("uk-hidden");
    });
};
Models.footer_informer = function (switch_type=1,information="") {
    Models.main_header_status(switch_type,information);
};


Models.estimate_storage = function (call_back) {
    navigator.storage.estimate().then(estimate => {
        // estimate.quota is the estimated quota
        // estimate.usage is the estimated number of bytes used
        let quota = estimate.quota;
        let usage = estimate.usage;
        let net_quota = quota - usage;
        let mb_quota = (net_quota/1000000)/2;
        call_back(mb_quota);
    });
};
Models.data_size = function (obj) {
    function size_of(data) {
        let l = encodeURI(data);
        // console.log(l);
        return encodeURI(data).length;
    }
    return size_of(obj);
};

Models.get_profile_content = function($http,$rootScope,$routeParams,call_back,member_id=false){
    let user_id = "";
    if (member_id){
        user_id = $routeParams.member_id;
    }
    else{
        user_id = $routeParams.user_id;
    }
    let logged_user_id = "";
    if ($rootScope.basic_info.logged_user_id !== undefined){
        if (member_id){
            logged_user_id = $rootScope.basic_info.logged_user.member_id;
        }
        else{
            logged_user_id = $rootScope.basic_info.logged_user.user_id;
        }

    }
    if (user_id === logged_user_id){
        let logged_user = $rootScope.basic_info.logged_user;
        call_back(logged_user);
    }
    else{
        Models.request_sender($http,"get","controller_info",function (data) {
            call_back(data);
        },["'"+user_id+"'",member_id]);
    }
};
Models.scroll_finish = function (dependency_or_element=window,call_back,window_scroll = true) {
    if (window_scroll){
        $(window).on("scroll",function(e){
            if ($(dependency_or_element).length){
                if($(window).scrollTop() + $(window).height() + 2 >= $(document).height()) {
                    call_back();
                }

            }

        });
    }
    else{
        altair_helpers.custom_scrollbar($(dependency_or_element),function () {
            call_back();
        })
    }

};

Models.deleter = function ($http,$rootScope,table_name,id,call_back) {
    let controller_type = Models.logged_user_type($rootScope);
    if (controller_type !== "system_designer"){
        Models.delete_confirm(function () {
            let form_content = $(".modal-with-delete-reason");
            let password = form_content.find("[name='password']").val();
            let reason = form_content.find("[name='reason']").val();
            let password_confirm_data = {
                data:{
                    password:password,
                    reason:reason,
                }
            };
            Models.request_sender($http,"get","password_checker",function (response) {
                if (response.status){
                    Models.request_sender($http,"other","deleter",function (data) {
                        call_back(data);
                        if (data.status){
                            let delete_type = "";
                            if (table_name === "show_rooms"){
                                delete_type = "show_room_delete";
                            }
                            else if (table_name === "branches"){
                                delete_type = "branch_delete";
                            }
                            else if (table_name === "controllers"){
                                delete_type = "admin_delete";
                            }
                            else{
                                delete_type = table_name+"_delete";
                            }


                            password_confirm_data.data.table_name = table_name;
                            password_confirm_data.data.affected_id = id;
                            password_confirm_data.data.delete_type = delete_type;
                            password_confirm_data.data.description = data.description;
                            Models.request_sender($http,"post","add_delete_reason",function (reason_response) {
                                if(reason_response.status){

                                }
                            },[],password_confirm_data);
                        }
                    },["'"+table_name+"'","'"+id+"'"]);
                }
            },[],password_confirm_data);

        },function () {

        },{onModalShow:function (modal) {
                $(".modal-with-delete-reason").css({"font-size":"14px"});
                Models.init_requirement();
                altair_uikit.reinitialize_grid_margin();
            }});
    }
    else{
        Models.confirm(function () {
            Models.request_sender($http,"other","deleter",function (data) {
                call_back(data);
            },["'"+table_name+"'","'"+id+"'"]);
        })

    }

};

Models.get_tags = function ($http,$rootScope,call_back,tag_type) {
    if ($rootScope.tags === undefined){
        $rootScope.tags = [];
    }

    let filter = Models.filter_in_array($rootScope.tags,{
        type:tag_type
    },true);

    if (filter.length){
        call_back(filter);
    }
    else{
        Models.request_sender($http,"get","tags",function (data) {
            if (data.status){

                data.data.forEach(function (item) {
                    $rootScope.tags.push(item);
                });
                call_back(data.data);
            }
        },["'"+tag_type+"'"])

    }

    return true;

};


Models.tag_chooser = function ($http,$scope,call_back,options,$rootScope=null) {

    let default_options = {
        class_name:".tag-chooser",
        data_list:[],
        editable:true,
        selectize_options:{},
        default_value:0,
        type:null,
        multiple:false,
        onAdd:function () {},
        onDelete:function () {},
        onChange:function () {}
    };
    Object.assign(default_options,options);
    let multiple = default_options.multiple;
    $(default_options.class_name).not(".active").each(function () {
        let tag_chooser = $(this);
        tag_chooser.addClass("active");
        let action = {};
        action.show_add_button = function() {
            tag_chooser.find(".add").removeClass("uk-hidden");
            tag_chooser.find(".delete").addClass("uk-hidden");
        };
        action.show_delete_button = function () {
            tag_chooser.find(".add").addClass("uk-hidden");
            tag_chooser.find(".delete").removeClass("uk-hidden");
        };
        action.hide_buttons = function () {
            tag_chooser.find(".add").addClass("uk-hidden");
            tag_chooser.find(".delete").addClass("uk-hidden");
        };
        let close_plugin = {};
        if (default_options.multiple){
            close_plugin.remove_button = {
                label: ''
            }
        }

        let selectize_options = {
            multiple:default_options.multiple,
            plugins:close_plugin,
            onInitialize:function () {
                if (default_options.default_value){
                    if (multiple){
                        for (let item of default_options.default_value){
                            this.addItem(item);
                        }
                    }
                    else{
                        this.setValue(default_options.default_value,"silent");
                    }



                }
                call_back(this);
                action.selectize = this;
            },
            onChange:function (value) {
                default_options.onChange(value,this);
                if (default_options.editable){
                    if (value){
                        let items = this.items;
                        let total_selected = items.length;
                        let total_have = 0;
                        for (let item of items){
                            let search = Models.index_number(list,"value",item);
                            if (search !== -1){
                                total_have++;
                            }
                        }
                        if (total_selected === total_have){
                            action.show_delete_button();
                        }
                        else{
                            action.show_add_button();
                        }
                    }
                    else {
                        action.hide_buttons();
                    }
                }

            },


        };
        selectize_options.create = false;
        if (default_options.editable){
            selectize_options.create = function(input) {
                return {
                    value: input,
                    label: input,
                    new: true
                }
            };
        }
        Object.assign(selectize_options,default_options.selectize_options);
        let list = [];
        let element = tag_chooser.find("select");

        if (default_options.type){
            if ($rootScope) {
                Models.get_tags($http,$rootScope,function (data_list) {
                    for (let item of data_list){
                        let obj = {
                            value:item.id,
                            label:item.tag
                        };
                        list.push(obj);
                    }
                    selectize_options.options = list;
                    Models.custom_selectize(element,selectize_options);

                },default_options.type)
            }
            else{
                Models.request_sender($http,"get","tags",function (data) {
                    if (data.status){
                        let data_list = data.data;
                        for (let item of data_list){
                            let obj = {
                                value:item.id,
                                label:item.tag
                            };
                            list.push(obj);
                        }
                        selectize_options.options = list;
                        Models.custom_selectize(element,selectize_options);

                    }
                },["'"+default_options.type+"'"])
            }

        }
        else{
            list = default_options.data_list;
            selectize_options.options = list;
            Models.custom_selectize(element,selectize_options);
        }
        let parent = element;
        action.delete_tag = function () {
            let value = parent.val();
            if (value){
                let instance = action.selectize;
                let selected_items = instance.items;
                Models.confirm(function () {
                    let other = {
                        data: {
                            tags:selected_items
                        }
                    };
                    Models.request_sender($http,"other","tags_deleter",function (data) {
                        // console.log(data);
                        if (data.status){
                            let selectize = parent.get(0).selectize;
                            selectize.setValue("");
                            for ( let item of selected_items){
                                selectize.removeItem(item,"silent");
                                selectize.removeOption(item);
                            }
                            action.hide_buttons();
                            default_options.onDelete(parent);
                        }
                    },[],other,$scope);
                });

            }
        };
        action.add_tag = function () {
            let instance = action.selectize;
            let selected_items = instance.items;
            if (!default_options.type) {
                console.log("Type not found");
                return false;
            }
            let value = parent.val();
            if (value){
                // remove saved item in selected items
                let get_option_list = Models.get_list_from_selectize(instance);
                let unregister_tags = [];
                for (let item of selected_items){
                    let option_info = Models.custom_filter(get_option_list,"value",item);
                    if (option_info !== undefined){
                        let is_new = option_info.new;
                        if (is_new !== undefined){
                            unregister_tags.push(item);
                        }

                    }
                }
                let other = {
                    data:{
                        tags:unregister_tags
                    }
                };

                Models.request_sender($http,"post","add_tag",function (data) {
                    if (data.status){
                        let selectize = parent.get(0).selectize;
                        let update_data = data.data;

                        for (let info of update_data){
                            let update_tag = info.tag;
                            let update_id = info.id;
                            info.label = update_tag;
                            info.value = update_id;
                            info.type = default_options.type;

                            selectize.updateOption(update_tag,info);
                            list.push(info);
                            if ($rootScope){
                                $rootScope.tags.push(info);
                            }
                        }

                        selectize.refreshItems();
                        action.show_delete_button();
                        default_options.onAdd(parent);
                    }
                },["'"+default_options.type+"'"],other,$scope);
            }

        };
        tag_chooser.on("click",".add",function () {
            action.add_tag();
        });
        tag_chooser.on("click",".delete",function () {
            action.delete_tag();
        });
    });
};

Models.permission_part_id = function (part_name,$rootScope) {
    let permission_part_id = 0;
    let permission_parts = $rootScope.basic_info.access_page_components;
    if (permission_parts === undefined){
        Models.notify("Permission part not found");
    }
    else{
        let part_info = Models.filter_in_array(permission_parts,{label:part_name});
        if (part_info) {
            permission_part_id = part_info.id;
        }

    }
    return permission_part_id;
};
Models.edit_item_permission = function (part_name,$rootScope) {
    let permission = true;
    // let controller_type = Models.logged_user_type($rootScope);
    // if (controller_type === "system_designer"){
    //     permission = true;
    // }
    // else if (controller_type === "admin") {
    //     let user_permission_parts = $rootScope.basic_info.logged_user.permission_parts;
    //     if (user_permission_parts !== undefined){
    //         let part_id = Models.permission_part_id(part_name,$rootScope);
    //         if (part_id){
    //             let filter = Models.custom_filter(user_permission_parts,"value",part_id.toString());
    //             if (filter !== undefined){
    //                 permission = true;
    //             }
    //         }
    //         else{
    //             Models.notify("Part id not found");
    //         }
    //     }
    //     else{
    //         Models.notify("User permission not defined");
    //     }
    // }
    return permission;
};
Models.permission_of_part = function(part_name,$rootScope){
    let permission = false;
    let controller_type = Models.logged_user_type($rootScope);
    if (controller_type === "system_designer"){
        permission = true;
    }
    else if (controller_type === "admin") {
        let user_permission_parts = $rootScope.basic_info.logged_user.access_page_components;
        if (user_permission_parts !== undefined){
            let part_id = Models.permission_part_id(part_name,$rootScope);
            if (part_id){
                let filter = Models.filter_in_array(user_permission_parts,{value:part_id.toString()});
                if (filter){
                    permission = true;
                }
            }
        }
        else{
            Models.notify("User permission not defined");
        }
    }
    return permission;
};
Models.timeConverter = function (UNIX_timestamp){
    let a = new Date(UNIX_timestamp * 1000);
    let months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    let year = a.getFullYear();
    let month = months[a.getMonth()];
    let date = a.getDate();
    let hour = a.getHours();
    let min = a.getMinutes();
    let sec = a.getSeconds();
    let time = date + ' ' + month + ' ' + year + ' ' + hour + ':' + min + ':' + sec ;
    return time;
};
Models.readable_text = function(programing_text = "mahadi_hasan"){
    let clean = programing_text.replace(/([-]+|[_]+)/g, " ");
    let first_char = clean.substr(0,1).toUpperCase();
    let next_all_char = clean.substr(1,clean.length);
    let total = first_char+next_all_char;
    return total;

};
Models.readable_number = function(number,fraction_digit=0){
    if (fraction_digit){
        fraction_digit = 2;
    }
    else{
        fraction_digit = 0;
    }
    return Number(number).toLocaleString("hi-IN",{ minimumFractionDigits: fraction_digit });
};

Models.page_title_generator = function ($location,$scope,$rootScope) {
    let page_name = Models.page_name($location,[2]);
    let basic_info = $rootScope.basic_info;
    let software_info = {};
    if (basic_info !== undefined){
        software_info = basic_info.software_info;
    }
    let title = software_info.title;
    if (page_name !== ""){
        if (page_name !== "home" && page_name !== "index" ){
            let splits = page_name.split("/");
            let refine_parts = [];
            for (let part of splits){
                let clean = part.replace(/([-]+|[_]+)/g, " ");
                let first_char = clean.substr(0,1).toUpperCase();
                let next_all_char = clean.substr(1,clean.length);
                let total = first_char+next_all_char;
                refine_parts.push(total);
            }

            title = refine_parts.join(" | ");
        }
    }


    $("title").html(title);
};

Models.tree = function (element,options={}) {
    let defaults = {
        'exchange_option': false,
        'add_option': true,
        'edit_option': false,
        'delete_option': true,
        'confirm_before_delete': false,
        'animate_option': false,
        'fullwidth_option': false,
        'align_option': 'center',
        'drag_disabled': false,
    };
    $.extend(defaults,options);
    return $(element).tree_structure(defaults);
};


Models.user_tree = function (user_id,$http,call_back) {
    let demo_user = {
        "user_id":"000000000000",
        "image":"static/app/assets/img/default/profile.png",
        "name":"Company"
    };
    let tree = [];
    if (user_id === undefined){
        Models.get_root_workers($http,"ZSM",function (data) {
            demo_user['stalk'] = data;
            tree.push(demo_user);
            call_back(tree);

        });
    }

};
Models.round = function(amount){
        amount = Number(amount);
    let round = Math.floor(amount);
    let round_amount = Models.amount(amount-round);
    let obj = {
        amount: Models.amount(round),
        round_amount:round_amount
    };
    return obj;
};
Models.amount = function(amount){
    let number = Number(amount);
        number = number.toFixed(2);
        number = Number(number);
    return number;
};
Models.flat_rate_in_form = function () {
    let return_object = {};
    return_object.calculation = function() {
        let trade_price = Number($("[name='trade_price']").val());
        /// get discount
        let discount = Number($("[name='discount']").val());
        let discount_type = "flat";
        let discount_attr = $(".discount-type button.uk-active").attr("data-type");
        if (discount_attr){
            discount_type = discount_attr;
        }
        if(discount_type === "percent"){
            discount = (trade_price*discount)/100;
        }

        // get vat
        let vat = Number($("[name='vat']").val());
        let vat_type = "flat";
        let vat_attr = $(".vat-type button.uk-active").attr("data-type");
        if (vat_attr){
            vat_type = vat_attr;
        }
        if (vat_type === "percent"){
            vat = (trade_price*vat)/100;
        }
        let flat_rate = (trade_price-discount)+vat;
        flat_rate = Models.amount(flat_rate);
        $("[name='flat_rate']").val(flat_rate);
        return flat_rate;
    };
    $("#page_content").on("keyup paste click ","[name='trade_price'],[name='discount'],[name='vat'],.vat-type button,.discount-type button",function () {
        // console.log("this");
        let flat_rate = return_object.calculation();
    });
    return return_object;

};

Models.get_items = function ($http,$rootScope,call_back) {
    if ($rootScope.items !== undefined){
        call_back($rootScope.items);
    }
    else{
        Models.request_sender($http,"get","items",function (data) {
            if (data.find_data !== undefined){
                call_back(data.find_data);
                $rootScope.items = data.find_data;
            }
        })
    }

};




Models.get_date_in_timestamp = function (time_date) {
    let split = time_date.split(" ");
    let date = split[0];
    return date;
};

Models.get_item_batches = function ($http,item_id,$rootScope,call_back) {
    Models.get_items($http,$rootScope,function (data) {
        let item = Models.custom_filter(data,"item_id",item_id);
        if (item !== undefined){
            let batches = item.batches;
            if (batches !== undefined){
                call_back(batches);
            }
            else{
                Models.notify("Batches not found!");
            }
        }
    });
};






Models.is_divisional = function(divisional_amount, division_by){
    let result = false;
    if (Number(division_by)){
        result = true;
    }
    return result;
};

Models.flat_price = function(quantity,price,flat_quantity){
    let result = 0;
    let total_price = quantity * price;
    if (Models.is_divisional(total_price,flat_quantity)){
        result = total_price / flat_quantity;
    }
    else{
        result = total_price;
    }

    return result;
};

Models.flat_quantity = function(){

};



Models.is_divisional = function(divisional_amount,division_by){
    let result = false;
    if (division_by > 0){
        result = true;
    }
    return result;
};



Models.convertNumberToWords = function(amount) {
    let words = new Array();
    words[0] = '';
    words[1] = 'One';
    words[2] = 'Two';
    words[3] = 'Three';
    words[4] = 'Four';
    words[5] = 'Five';
    words[6] = 'Six';
    words[7] = 'Seven';
    words[8] = 'Eight';
    words[9] = 'Nine';
    words[10] = 'Ten';
    words[11] = 'Eleven';
    words[12] = 'Twelve';
    words[13] = 'Thirteen';
    words[14] = 'Fourteen';
    words[15] = 'Fifteen';
    words[16] = 'Sixteen';
    words[17] = 'Seventeen';
    words[18] = 'Eighteen';
    words[19] = 'Nineteen';
    words[20] = 'Twenty';
    words[30] = 'Thirty';
    words[40] = 'Forty';
    words[50] = 'Fifty';
    words[60] = 'Sixty';
    words[70] = 'Seventy';
    words[80] = 'Eighty';
    words[90] = 'Ninety';
    amount = amount.toString();
    let atemp = amount.split(".");
    let number = atemp[0].split(",").join("");
    let n_length = number.length;
    let words_string = "";
    if (n_length <= 9) {
        let n_array = new Array(0, 0, 0, 0, 0, 0, 0, 0, 0);
        let received_n_array = new Array();
        for (let i = 0; i < n_length; i++) {
            received_n_array[i] = number.substr(i, 1);
        }
        for (let i = 9 - n_length, j = 0; i < 9; i++, j++) {
            n_array[i] = received_n_array[j];
        }
        for (let i = 0, j = 1; i < 9; i++, j++) {
            if (i == 0 || i == 2 || i == 4 || i == 7) {
                if (n_array[i] == 1) {
                    n_array[j] = 10 + parseInt(n_array[j]);
                    n_array[i] = 0;
                }
            }
        }
        value = "";
        for (let i = 0; i < 9; i++) {
            if (i == 0 || i == 2 || i == 4 || i == 7) {
                value = n_array[i] * 10;
            } else {
                value = n_array[i];
            }
            if (value != 0) {
                words_string += words[value] + " ";
            }
            if ((i == 1 && value != 0) || (i == 0 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Crores ";
            }
            if ((i == 3 && value != 0) || (i == 2 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Lakhs ";
            }
            if ((i == 5 && value != 0) || (i == 4 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Thousand ";
            }
            if (i == 6 && value != 0 && (n_array[i + 1] != 0 && n_array[i + 2] != 0)) {
                words_string += "Hundred and ";
            } else if (i == 6 && value != 0) {
                words_string += "Hundred ";
            }
        }
        words_string = words_string.split("  ").join(" ");
    }
    return words_string;
};


Models.get_list_from_selectize = function (instance) {
    let list = [];
    // refine options as list
    let options = instance.options;
    if (options !== undefined){
        for (let x in options){
            let item = options[x];
            list.push(item);
        }
    }
    return list;

};

Models.get_selected_items_from_selectize = function (instance) {
    let list = [];
    // refine items as list
    let options = instance.items;
    if (options !== undefined){
        for (let x in options){
            let item = options[x];
            list.push(item);
        }
    }
    return list;

};

Models.get_documents = function (document_type,type_option) {

};
Models.get_number = function (str) {
    let patt1 = /[0-9]/g;
    let matched = str.match(patt1);
    let result = 0;
    if (matched){
        result = Number(matched.join(""));
    }
    return result;
};
Models.get_string = function (str) {
    let patt1 = /[^0-9]/g;
    let matched = str.match(patt1);
    let result = "";
    if (matched){
        result = matched.join("");
    }
    return result;
};



Models.get_type_of_activities = function ($http,$rootScope,call_back) {
    if ($rootScope.type_of_activities !== undefined){
        call_back($rootScope.type_of_activities);
    }
    else{
        Models.request_sender($http,"get","type_of_activities",function (data) {
            $rootScope.type_of_activities = data;
            call_back(data);
        });
    }
};

Models.activity_template = function (data,$rootScope) {
    let input = data;
    let type_of_activities = $rootScope.type_of_activities;
    let action = input.action;
    if (type_of_activities !== undefined){
        let filter = Models.custom_filter(type_of_activities,"label",action);
        if(filter !== undefined){
            let action_name = filter.name;
            let template = $(".activity-template").html();

            let context = input;
            context.action_name = action_name;
            let compile = Handlebars.compile(template)(context);
            return compile;
        }
    }
};
Models.compiler = function (html,data) {
    return Handlebars.compile(html)(data);
};

Models.unique_array = function (a) {
    for(let i=0; i<a.length; ++i) {
        for(let j=i+1; j<a.length; ++j) {
            if(a[i] === a[j])
                a.splice(j--, 1);
        }
    }

    if (typeof a === 'object'){
        let na = [];
        for (let [key,value] of Object.entries(a)){
            na.push(value);
        }
        a = na;
    }
    return a;
};


Models.document_helper_suggester = function (type,input_field,$scope,$http,document_type=false,document_sub_type=false) {
    // $(input_field).suggest([],{
    //
    // });
};


Models.active_menu = function ($location,just_active=false) {
    let $sidebar_main = $('#sidebar_main');
    let page_name = Models.page_name($location,[2]);
    let root_page_name = Models.page_name($location);
    let elem = $(".menu_section li").children("a[href='"+page_name+"']");
    if (!elem.length){
        let elem_by_root = $(".menu_section li").children("a[href='"+root_page_name+"']");
        if (elem_by_root.length){
            elem = elem_by_root;
        }
    }
    if (root_page_name !== ""){
        elem.parent("li").addClass("act_item");
    }

    if (just_active){
        let parent = elem.parent(".submenu_trigger");
        if (!parent.length){
            $sidebar_main.find(".current_section").removeClass("current_section");
            $sidebar_main.find(".act_item").removeClass("act_item");
            elem.closest("li").addClass("act_item");
            altair_main_sidebar.active_menu();
        }

        if (parent.length === 0){
            $sidebar_main.find(".act_item").removeClass("act_item");
            elem.parent("li").addClass("act_item");
        }

        return;
    }

    $sidebar_main.find("a").click(function () {
        let parent = $(this).parent(".submenu_trigger");
        if (!parent.length){
            $sidebar_main.find(".current_section").removeClass("current_section");
            $sidebar_main.find(".act_item").removeClass("act_item");
            $(this).closest("li").addClass("act_item");
            altair_main_sidebar.active_menu();
        }

        if (parent.length === 0){
            $sidebar_main.find(".act_item").removeClass("act_item");
            $(this).parent("li").addClass("act_item");
        }

    });

};

Models.get_bank_cash_types = function ($http,$rootScope,call_bank){
    Models.get_basic_info($http,$rootScope,function (basic_info) {
        let bank_cash_types = basic_info.bank_cash_types;
        if (bank_cash_types !== undefined){
            call_bank(bank_cash_types);
        }
    })
};

Models.get_payment_modes = function ($http,$rootScope,call_bank){
    Models.get_basic_info($http,$rootScope,function (basic_info) {
        let payment_modes = basic_info.payment_modes;
        if (payment_modes !== undefined){
            //// remove auto payment mode option
            let auto_payment_index = Models.index_number(payment_modes,"label","auto_payment");
            if (auto_payment_index !== -1){
                payment_modes.splice(auto_payment_index,1);
            }
            call_bank(payment_modes);
        }
    })
};



Models.get_bank_cashes = function ($http,$rootScope,call_back,branch_id=null,customer_payments=false,self_account = false) {
    if (customer_payments){
        let other = {
            data:{
                customer_payments:true
            }
        };
        Models.request_sender($http,"get","bank_cashes",function (data) {
            if (data.data !== undefined){
                let bank_cashes = data.data;
                if (!self_account){
                    let new_bank_cashes = [];
                    for (let item of bank_cashes){
                        if (item.type !== "self"){
                            new_bank_cashes.push(item);
                        }
                    }
                    bank_cashes = new_bank_cashes;
                }
                call_back(bank_cashes);
            }

        },["'"+branch_id+"'"],other);
    }
    else{
        if ($rootScope.bank_cashes !== undefined){
            call_back($rootScope.bank_cashes);
        }
        else{
            Models.request_sender($http,"get","bank_cashes",function (data) {
                if (data.data !== undefined){
                    let bank_cashes = data.data;
                    if (!self_account){
                        let new_bank_cashes = [];
                        for (let item of bank_cashes){
                            if (item.type !== "self"){
                                new_bank_cashes.push(item);
                            }
                        }
                        bank_cashes = new_bank_cashes;
                    }

                    call_back(bank_cashes);
                    $rootScope.bank_cashes = bank_cashes;
                }

            });
        }
    }

};
Models.get_bank_cashes_by_mode = function ($http,$rootScope,mode,call_back) {
    Models.get_bank_cashes($http,$rootScope,function (data) {
        let list = [];
        if (mode === "cash_on_delivery"){
            let cash_filter = Models.custom_filter(data,"type","cash",true);
            if (cash_filter !== undefined){
                list = list.concat(cash_filter);
            }
            mode = "bank";
        }

        let filter = Models.custom_filter(data,"type",mode,true);
        if (filter !== undefined){
            list = list.concat(filter);
        }

        call_back(list);
    })
};

Models.get_branches = function ($http,$rootScope,call_back) {
    if ($rootScope.branches !== undefined){
        call_back($rootScope.branches);
    }
    else{
        Models.request_sender($http,"get","branches",function (data) {
            if (data.find_data !== undefined){
                let branches = data.find_data;
                call_back(branches);
                $rootScope.branches = branches;
            }

        });
    }
};


Models.css_load = function (url,call_back) {
    ResouceInitializer.css_load(url,call_back);

};

Models.script_load = function (url,call_back) {
    ResouceInitializer.script_load(url,call_back);

};


Models.multiple_script_loader = function(script_list,call_back){
    return ResouceInitializer.multiple_script_loader(script_list,call_back);
};

Models.working_schedule_calendar_init = function () {
    let schedule_calender = {
        script_load:function (call_back) {
            Models.css_load("static/app/assets/js/plugins/Dynamic-Weekly-Scheduler-jQuery-Schedule/dist/jquery.schedule.css",function () {
                Models.script_load("static/app/assets/js/plugins/Dynamic-Weekly-Scheduler-jQuery-Schedule/dist/jquery.schedule.js",function () {
                    call_back();
                });
            });
        },
        init:function (element,options) {
            let default_options = {
                days: [
                    "Sun",
                    "Mon",
                    "Tue",
                    "Wed",
                    "Thu",
                    "Fri",
                    "Sat",

                ],
                periodDuration: 30,
                hour:12,
                onInit:function () {
                    let heading_offset_maintain = {
                        init:function () {
                            let fixed = false;

                            let this_element = $(element);
                            let heading = this_element.find(".jqs-grid-head");
                            heading.wrap("<div class='jqs-head-wrap' />")
                        }
                    };
                    heading_offset_maintain.init();

                }
            };
            this.script_load(function () {
                Object.assign(default_options,options);
                // assign weekly calendar
                $(element).jqs(default_options);

            });
            return default_options;

        }

    };
    return schedule_calender;
};
Models.clipboard_init = function () {
    let clipboard = {
        script_load:function (call_back) {
            Models.script_load("static/app/assets/js/plugins/clipboard.js-master/dist/clipboard.min.js",function () {
                call_back();
            });
        },
        init:function (options) {
            let default_options = {};
            this.script_load(function () {
                Object.assign(default_options,options);
                // assign weekly calendar
                new ClipboardJS('.copy-btn');

            });
            return default_options;

        }

    };
    return clipboard;
};

Models.search_field_init = function (element) {
    let search_field = {
        script_load:function (call_back) {
            Models.script_load("static/app/assets/js/plugins/Live-Searching-Filtering-For-Large-Data-Sets-With-jQuery-Quick-Search-Plugin/src/jquery.quicksearch.js",function () {
                call_back();
            });
        },
        init:function (options) {
            let default_options = {
                delay:300
            };
            this.script_load(function () {
                Object.assign(default_options,options);
                // assign search field
                $(element).quicksearch('',default_options);

            });
            return default_options;

        }

    };
    return search_field;
};

Models.ck_editor_init = function (size = "small") {

    let ck_editor = {
        script_load:function (call_back) {
            if (size === 'big'){
                Models.script_load("static/app/bower_components/ckeditor/ckeditor.js",function () {
                    call_back();
                });
            }
            else{
                Models.script_load("static/app/assets/js/plugins/ckeditor/ckeditor.js",function () {
                    call_back();
                });
            }

        },
        init:function (options) {
            let default_options = {
                element:"ckeditor",
                referral_link: null,
                referral_option: false,
                template_params_option: false,
                template_params: [],
                anchor:true,
                onInit:function () {

                },
                onChange:function () {

                },
            };
            this.script_load(function () {
                Object.assign(default_options,options);

                let i = 0;
                let sr_interval = setInterval(function () {
                    if (CKEDITOR !== undefined){
                        clearInterval(sr_interval);
                        // assign editor
                        CKEDITOR.referral_link = default_options.referral_link;
                        CKEDITOR.anchor = default_options.anchor;
                        CKEDITOR.referral_option = default_options.referral_option;
                        CKEDITOR.template_params_option = default_options.template_params_option;
                        CKEDITOR.template_params = default_options.template_params;
                        let instance = CKEDITOR.replace( default_options.element );
                        default_options.onInit(instance);
                        instance.on("change",function () {
                            default_options.onChange(instance);
                        });


                    }
                    i++;


                    if (i > 15){
                        clearInterval(sr_interval);
                    }
                },500);

                Models.intervals.push({
                    key:"ckeditor",
                    id:sr_interval
                });


            });
            return default_options;

        }

    };
    return ck_editor;
};
Models.word_count = function(data){
    let cont = data;
    cont = cont.replace(/<[^>]*>/g," ");
    cont = cont.replace(/\s+/g, ' ');
    cont = cont.trim();
    let n = cont.split(" ").length;
    return n;

};
Models.number_conversion = function(number,type="e2b"){
    if (!Models.bangla_switch()){
        type = "b2e";
    }
    let e2b={'0':'০','1':'১','2':'২','3':'৩','4':'৪','5':'৫','6':'৬','7':'৭','8':'৮','9':'৯','%':'%'};
    let b2e={};
    for(let x in e2b){
        b2e[e2b[x]]=x;
    }

    number=String(number);
    let exchange_type;
    if(type==="e2b"){
        exchange_type=e2b;
    }
    else if(type==="b2e"){
        exchange_type=b2e;
    }


     function getexchange(number) {
        let retStr = number;
        for (let x in exchange_type) {
            retStr = retStr.replace(new RegExp(x, 'g'), exchange_type[x]);
        }
        return retStr;
    }

    let converted_number=getexchange(number);
    if(type==="b2e"){
        if (Models.is_number(converted_number)){
            converted_number = Number(converted_number);
        }
    }
    return converted_number
};

Models.bangla_switch = function () {
    return 0;
};
Models.get_document_types_data = function ($http,$rootScope,call_back,business_type_id=null) {
    Models.request_sender($http,"other","document_types",function (response) {
        if (response.data !== undefined){
            call_back(response.data);
        }
        else{
            call_back([]);
        }
    },[],{
        data:{
            business_type_id
        }
    });
};

Models.get_document_types = function ($http,$rootScope,call_back,business_type_id=null,from_live=false) {
    if (from_live){
        Models.get_document_types_data($http,$rootScope,function (response) {
            call_back(response);
        },business_type_id);
    }
    else{
        if ($rootScope.document_types !== undefined){
            call_back($rootScope.document_types);
        }
        else{
            Models.get_document_types_data($http,$rootScope,function (response) {
                $rootScope.document_types = response.data;
                call_back(response);
            },business_type_id)

        }
    }

};



Models.document_type_option_name = function (doc_type,doc_type_option,$rootScope) {
    let result = "";
    let basic_info = $rootScope.basic_info;
    if (basic_info !== undefined){
        let document_types = basic_info.document_types;
        if (document_types !== undefined){
            let doc_type_info = Models.custom_filter(document_types,"label",doc_type);
            if (doc_type_info !== undefined){
                let doc_type_options = doc_type_info.options;
                if (doc_type_options !== undefined){
                    let i = 0;
                    for (let x of doc_type_options){

                        let select_object = {
                            label:x.name,
                            value:x.label
                        };
                        if (x.label === doc_type_option){
                            result = x.name;
                        }
                        i++;
                    }
                }
                else{
                    Models.notify("DocumentType type options undefined");
                }
            }
            else{
                Models.notify("DocumentType type undefined");
            }
        }
    }
    return result;
};

Models.get_document_save_users = function ($rootScope,call_back) {
    if ($rootScope.document_save_users !== undefined){
        call_back($rootScope.document_save_users);
    }
    else{
        $rootScope.document_save_users = [];
        call_back([]);
    }
};


Models.get_document_save_items = function ($rootScope,call_back) {
    if ($rootScope.document_save_items !== undefined){
        call_back($rootScope.document_save_items);
    }
    else{
        $rootScope.document_save_items = [];
        call_back([]);
    }
};

Models.get_stock_required_branch_items = function ($rootScope,call_back) {
    if ($rootScope['branch_item'] === undefined){
        $rootScope['branch_item'] = {
            items:[],
            skip:[]
        };
    }

    let key_data = $rootScope['branch_item'];
    call_back(key_data.items);
};

Models.get_save_items = function ($rootScope,call_back) {
    if ($rootScope.save_items !== undefined){
        call_back($rootScope.save_items);
    }
    else{
        $rootScope.save_items = [];
        call_back([]);
    }
};

Models.get_save_admins = function ($rootScope,call_back) {
    if ($rootScope.save_admins !== undefined){
        call_back($rootScope.save_admins);
    }
    else{
        $rootScope.save_admins = [];
        call_back([]);
    }
};


Models.get_document_save_warehouse_items = function ($rootScope,call_back) {
    if ($rootScope.document_save_warehouse_items !== undefined){
        call_back($rootScope.document_save_warehouse_items);
    }
    else{
        $rootScope.document_save_warehouse_items = [];
        call_back([]);
    }
};

Models.get_document_save_warehouses = function ($rootScope,call_back) {
    if ($rootScope.document_save_warehouses !== undefined){
        call_back($rootScope.document_save_warehouses);
    }
    else{
        $rootScope.document_save_warehouses = [];
        call_back([]);
    }
};


Models.get_document_save_receipt_items = function ($http,$rootScope,call_back) {
    if ($rootScope.document_save_receipt_items !== undefined){
        call_back($rootScope.document_save_receipt_items);
    }
    else{
        Models.request_sender($http,"get","accounts_types_data",function (response) {
            if (response.find_data !== undefined){
                let list = response.find_data;
                $rootScope.document_save_receipt_items = list;
                call_back(list);
            }
            else{
                call_back([]);
            }
        });

    }
};


Models.get_save_accounts_maps= function ($rootScope,call_back) {
    if ($rootScope.save_accounts_maps !== undefined){
        call_back($rootScope.save_accounts_maps);
    }
    else{
        $rootScope.save_accounts_maps = [];
        call_back([]);
    }
};

Models.get_document_save_special_items = function ($rootScope,call_back) {
    if ($rootScope.document_save_special_items !== undefined){
        call_back($rootScope.document_save_special_items);
    }
    else{
        $rootScope.document_save_special_items = [];
        call_back([]);
    }
};

Models.get_document_save_transports = function ($rootScope,call_back) {
    if ($rootScope.document_save_transports !== undefined){
        call_back($rootScope.document_save_transports);
    }
    else{
        $rootScope.document_save_transports = [];
        call_back([]);
    }
};

Models.get_document_save_customers = function ($rootScope,call_back) {
    if ($rootScope.document_save_customers !== undefined){
        call_back($rootScope.document_save_customers);
    }
    else{
        $rootScope.document_save_customers = [];
        call_back([]);
    }
};
Models.get_document_save_vendors = function ($rootScope,call_back) {
    if ($rootScope.document_save_vendors !== undefined){
        call_back($rootScope.document_save_vendors);
    }
    else{
        $rootScope.document_save_vendors = [];
        call_back([]);
    }
};
Models.get_document_save_admins = function ($rootScope,call_back) {
    if ($rootScope.document_save_admins !== undefined){
        call_back($rootScope.document_save_admins);
    }
    else{
        $rootScope.document_save_admins = [];
        call_back([]);
    }
};
Models.get_document_save_workers = function ($rootScope,call_back) {
    if ($rootScope.document_save_workers !== undefined){
        call_back($rootScope.document_save_workers);
    }
    else{
        $rootScope.document_save_workers = [];
        call_back([]);
    }
};
Models.get_save_sub_domains = function ($rootScope,call_back) {
    if ($rootScope.save_sub_domains !== undefined){
        call_back($rootScope.save_sub_domains);
    }
    else{
        $rootScope.save_sub_domains = [];
        call_back([]);
    }
};



Models.get_specification_save_items = function ($rootScope,call_back) {
    if ($rootScope.specification_save_items !== undefined){
        call_back($rootScope.specification_save_items);
    }
    else{
        $rootScope.specification_save_items = [];
        call_back([]);
    }
};


Models.distribution_branch_manager = function ($http,$rootScope) {
    let before_branch = "";
    Models.custom_selectize(".distribution-branch-selectize",{
        onInitialize:function () {
            let that = this;
            let excludes = [];
            $(".service-item").each(function () {
                let this_service = $(this);
                let selectize = this_service.find("select.distribution-branch-selectize").get(0).selectize;
                let branch_id = selectize.getValue();
                if (branch_id !== ""){
                    excludes.push(branch_id);
                }

            });
            Models.get_branches($http,$rootScope,function (data) {
                let logged_branch_id = Models.logged_branch_id($rootScope);
                for (let branch of data){
                    if (branch.branch_id !== logged_branch_id){
                        let index = excludes.indexOf(branch.branch_id);
                        if (index === -1){
                            that.addOption({
                                label: branch.name,
                                value:branch.branch_id
                            });
                        }
                    }
                }
            })
        },
        onChange:function (value) {
            let that = this;
            let this_input = $(this.$input);
            if (value !== ""){
                $(".service-item select.distribution-branch-selectize").not(this_input).each(function () {
                    let selectize = $(this).get(0).selectize;
                    let branch_id = selectize.removeOption(value);

                });
            }
            else{
                if (before_branch !== ""){
                    let options = Models.get_list_from_selectize(that);
                    let filter = Models.filter_in_array(options,{value:before_branch});
                    if (filter){
                        $(".service-item select.distribution-branch-selectize").not(this_input).each(function () {
                            let selectize = $(this).get(0).selectize;
                            let branch_id = selectize.addOption(filter);

                        });
                    }
                    else{
                        Models.notify("Before branch option not found");
                    }
                }
            }

        },
        onFocus:function () {
            before_branch = this.getValue();
        }
    })
};

Models.distribution_validation = function () {
    $("#document_form").on("keyup",".distribution-quantity",function () {
        let this_input = $(this);
        let this_service = this_input.closest(".service-item");
        let item_id = this_input.attr("data-id");
        let max_amount = this_input.attr("data-max-amount");
        let unit_name = this_input.attr("data-unit-name");
        let item_name = this_input.attr("data-item-name");
        max_amount = Models.number_conversion(max_amount,"b2e");
        let this_amount = this_input.val();
        this_amount = Models.number_conversion(this_amount,"b2e");
        let total_quantity = 0;
        $(".service-item").not(this_service).each(function () {
            let service_item = $(this);
            let this_item_quantity_field = service_item.find(".distribution-quantity[data-id='"+item_id+"']");
            let this_item_quantity = this_item_quantity_field.val();
            this_item_quantity = Models.number_conversion(this_item_quantity,"b2e");
            total_quantity += this_item_quantity;
        });
        let current_total_quantity = total_quantity + this_amount;
        if (current_total_quantity > max_amount){
            let net_amount = Models.amount(max_amount - total_quantity);

            Models.notify("Not more than " + net_amount + " " + unit_name);
            net_amount = Models.number_conversion(net_amount);
            this_input.val(net_amount);
        }
    });
};


Models.negative_number = function(number){
    number = Number(number);
    return number - (number + number);
};


Models.is_main_domain = function ($rootScope) {
    let result = false;
    if ($rootScope.basic_info !== undefined){
        if ($rootScope.basic_info.is_main_domain !== undefined) {
            result = $rootScope.basic_info.is_main_domain;
        }
        else{
            Models.notify("Is main domain undefined");
        }
    }
    else{
        Models.notify("Basic info undefined");
    }


    return result;
};
Models.is_online_host = function ($rootScope) {
    let result = false;
    if ($rootScope.basic_info !== undefined){
        if ($rootScope.basic_info.is_online_host !== undefined) {
            result = $rootScope.basic_info.is_online_host;
        }
        else{
            Models.notify("Is main domain undefined");
        }
    }
    else{
        Models.notify("Basic info undefined");
    }


    return result;
};

Models.main_domain = function ($rootScope) {
    let result = null;
    if ($rootScope.basic_info !== undefined){
        if ($rootScope.basic_info.main_domain !== undefined) {
            result = $rootScope.basic_info.main_domain;
        }
        else{
            Models.notify("Main domain undefined");
        }
    }
    else{
        Models.notify("Basic info undefined");
    }


    return result;
};
Models.site_protocol = function ($rootScope) {
    let result = null;
    if ($rootScope.basic_info !== undefined){
        if ($rootScope.basic_info.site_protocol !== undefined) {
            result = $rootScope.basic_info.site_protocol;
        }
        else{
            Models.notify("Protocol undefined");
        }
    }
    else{
        Models.notify("Basic info undefined");
    }


    return result;
};


Models.sub_domain_exist = function ($http,sub_domain,call_back) {
    let error_element = $(".domain-error");
    Models.request_sender($http,"get","sub_domain_exist",function (response) {
        let result = true;
        if (!response.status){
            result = false;
            let error_message = "Available";
            error_element.html(error_message);
        }
        else{
            let error_message = "Not available!";
            error_element.html(error_message);
        }
        call_back(result);
    },["'"+sub_domain+"'"]);
};

Models.domain_validation = function (value) {
    let result = false;
    let patt = /^[a-z0-9-_]+$/;
    let validation = patt.test(value);
    let error_element = $(".domain-error");
    let error_message = "Invalid format. example: xxxx, xxx09, xx-yy, xx_yy";
    if (value === ""){
        error_element.empty();
    }
    else{
        if (validation){
            error_element.empty();
            result = true;
        }
        else{
            error_element.html(error_message);
        }
    }
    return result;
};

Models.mailbox_init = function () {
    let mailbox = {
        script_load:function (call_back) {
            Models.script_load("static/app/assets/js/pages/page_mailbox.js",function () {
                call_back();
            });
        },
        init:function (options) {
            let default_options = {
                mailbox_2:true,
                expandDependency:"",
            };
            this.script_load(function () {
                    $mailbox = $('#mailbox'),
                    $split_view_btn = $('#mailbox_list_split'),
                    $combined_view_btn = $('#mailbox_list_combined'),
                    $msg_list = $mailbox.find('.md-card-list'),
                    anim_duration = 140;

                Object.assign(default_options,options);
                // altair_helpers.hierarchical_slide();
                Models.init_requirement();
                altair_mailbox.init(default_options);

                $body = $('body'),
                $window = $(window),
                $pageHeading = $('#page_heading'),
                $pageAside = $('#page_aside'),
                $pageOverflow = $('#page_overflow');
                if (default_options.mailbox_2){
                    // page heading
                    altair_page._heading();
                    // page aside
                    altair_page._aside();
                    // page aside
                    altair_page._overflow();
                }

            });
        }

    };
    return mailbox;
};

Models.side_bar_list_init = function () {
    let side_bar_list = {
        script_load:function (call_back) {
            Models.script_load("static/app/assets/js/pages/side-bar-list.js",function () {
                call_back();
            });
        },
        init:function (options) {
            let default_options = {
                expandDependency:"",
            };
            this.script_load(function () {
                Object.assign(default_options,options);
                altair_side_bar_list.init(default_options);

            });
        }

    };
    return side_bar_list;
};



Models.add_self_payment_method = function () {


};

Models.remove_self_payment_method = function () {
};


Models.settings_format = function () {
    let format_data = {
        sms:{
            format: "json",
            fields:{
                rate:"input",
                handler:"switch",
                invoice:"switch",
                invoice_minimum_amount:"input",
                service:"switch",
                service_minimum_amount:"input"
            }
        },
        // share_description:{
        //     format:"input",
        //     fields:null
        // },
        recurring_service:{
            format:"switch",
            fields:null
        },service_notification:{
            format:"switch",
            fields:null
        },
        due_notification:{
            format:"switch",
            fields:null
        },
        multiple_branch:{
            format:"switch",
            fields:null
        },
        pos:{
            format:"switch",
            fields:null
        },
        invoice_bill_options:{
            format: "json",
            fields:{
                vat:"switch",
                commission:"switch",
                labor_cost:"switch",
                special_item:"switch",
                transport:"switch",
            }
        },
        required_documents:{
            format: "json",
            fields:{
                cash_sale:"switch",
                sale_return:"switch",
                cash_bill:"switch",
                bill_return:"switch",
                distribution_bill:"switch",
                transfer_bill:"switch",
                receipt:"switch",
                service:"switch",
            }
        },
        document_authorization:{
            format: "json",
            fields:{
                cash_sale:"switch",
                sale_return:"switch",
                cash_bill:"switch",
                bill_return:"switch",
                distribution_bill:"switch",
                transfer_bill:"switch",
                collection:"switch",
                payment:"switch",
                service:"switch",
            }
        },
        // pos_print_width:{
        //     format: "json",
        //     fields:{
        //         radios:{
        //             fields:["regular","custom"],
        //             active:"regular"
        //         },
        //         regular:"input",
        //         custom:"input",
        //
        //     }
        // },
    };
    return format_data;
};


Models.trim = function (str, chr) {
    let rgxtrim = (!chr) ? new RegExp('^\\s+|\\s+$', 'g') : new RegExp('^'+chr+'+|'+chr+'+$', 'g');
    if (str === undefined){
        return str;
    }
    return str.replace(rgxtrim, '');
};
Models.rtrim = function (str, chr) {
    let rgxtrim = (!chr) ? new RegExp('\\s+$') : new RegExp(chr+'+$');
    if (str === undefined){
        return str;
    }
    return str.replace(rgxtrim, '');
};
Models.ltrim = function (str, chr) {
    let rgxtrim = (!chr) ? new RegExp('^\\s+') : new RegExp('^'+chr+'+');
    if (str === undefined){
        return str;
    }
    return str.replace(rgxtrim, '');
};


Models.MD5 = function(value){
    let MD5 = function(d){result = M(V(Y(X(d),8*d.length)));return result.toLowerCase()};function M(d){for(var _,m="0123456789ABCDEF",f="",r=0;r<d.length;r++)_=d.charCodeAt(r),f+=m.charAt(_>>>4&15)+m.charAt(15&_);return f}function X(d){for(var _=Array(d.length>>2),m=0;m<_.length;m++)_[m]=0;for(m=0;m<8*d.length;m+=8)_[m>>5]|=(255&d.charCodeAt(m/8))<<m%32;return _}function V(d){for(var _="",m=0;m<32*d.length;m+=8)_+=String.fromCharCode(d[m>>5]>>>m%32&255);return _}function Y(d,_){d[_>>5]|=128<<_%32,d[14+(_+64>>>9<<4)]=_;for(var m=1732584193,f=-271733879,r=-1732584194,i=271733878,n=0;n<d.length;n+=16){var h=m,t=f,g=r,e=i;f=md5_ii(f=md5_ii(f=md5_ii(f=md5_ii(f=md5_hh(f=md5_hh(f=md5_hh(f=md5_hh(f=md5_gg(f=md5_gg(f=md5_gg(f=md5_gg(f=md5_ff(f=md5_ff(f=md5_ff(f=md5_ff(f,r=md5_ff(r,i=md5_ff(i,m=md5_ff(m,f,r,i,d[n+0],7,-680876936),f,r,d[n+1],12,-389564586),m,f,d[n+2],17,606105819),i,m,d[n+3],22,-1044525330),r=md5_ff(r,i=md5_ff(i,m=md5_ff(m,f,r,i,d[n+4],7,-176418897),f,r,d[n+5],12,1200080426),m,f,d[n+6],17,-1473231341),i,m,d[n+7],22,-45705983),r=md5_ff(r,i=md5_ff(i,m=md5_ff(m,f,r,i,d[n+8],7,1770035416),f,r,d[n+9],12,-1958414417),m,f,d[n+10],17,-42063),i,m,d[n+11],22,-1990404162),r=md5_ff(r,i=md5_ff(i,m=md5_ff(m,f,r,i,d[n+12],7,1804603682),f,r,d[n+13],12,-40341101),m,f,d[n+14],17,-1502002290),i,m,d[n+15],22,1236535329),r=md5_gg(r,i=md5_gg(i,m=md5_gg(m,f,r,i,d[n+1],5,-165796510),f,r,d[n+6],9,-1069501632),m,f,d[n+11],14,643717713),i,m,d[n+0],20,-373897302),r=md5_gg(r,i=md5_gg(i,m=md5_gg(m,f,r,i,d[n+5],5,-701558691),f,r,d[n+10],9,38016083),m,f,d[n+15],14,-660478335),i,m,d[n+4],20,-405537848),r=md5_gg(r,i=md5_gg(i,m=md5_gg(m,f,r,i,d[n+9],5,568446438),f,r,d[n+14],9,-1019803690),m,f,d[n+3],14,-187363961),i,m,d[n+8],20,1163531501),r=md5_gg(r,i=md5_gg(i,m=md5_gg(m,f,r,i,d[n+13],5,-1444681467),f,r,d[n+2],9,-51403784),m,f,d[n+7],14,1735328473),i,m,d[n+12],20,-1926607734),r=md5_hh(r,i=md5_hh(i,m=md5_hh(m,f,r,i,d[n+5],4,-378558),f,r,d[n+8],11,-2022574463),m,f,d[n+11],16,1839030562),i,m,d[n+14],23,-35309556),r=md5_hh(r,i=md5_hh(i,m=md5_hh(m,f,r,i,d[n+1],4,-1530992060),f,r,d[n+4],11,1272893353),m,f,d[n+7],16,-155497632),i,m,d[n+10],23,-1094730640),r=md5_hh(r,i=md5_hh(i,m=md5_hh(m,f,r,i,d[n+13],4,681279174),f,r,d[n+0],11,-358537222),m,f,d[n+3],16,-722521979),i,m,d[n+6],23,76029189),r=md5_hh(r,i=md5_hh(i,m=md5_hh(m,f,r,i,d[n+9],4,-640364487),f,r,d[n+12],11,-421815835),m,f,d[n+15],16,530742520),i,m,d[n+2],23,-995338651),r=md5_ii(r,i=md5_ii(i,m=md5_ii(m,f,r,i,d[n+0],6,-198630844),f,r,d[n+7],10,1126891415),m,f,d[n+14],15,-1416354905),i,m,d[n+5],21,-57434055),r=md5_ii(r,i=md5_ii(i,m=md5_ii(m,f,r,i,d[n+12],6,1700485571),f,r,d[n+3],10,-1894986606),m,f,d[n+10],15,-1051523),i,m,d[n+1],21,-2054922799),r=md5_ii(r,i=md5_ii(i,m=md5_ii(m,f,r,i,d[n+8],6,1873313359),f,r,d[n+15],10,-30611744),m,f,d[n+6],15,-1560198380),i,m,d[n+13],21,1309151649),r=md5_ii(r,i=md5_ii(i,m=md5_ii(m,f,r,i,d[n+4],6,-145523070),f,r,d[n+11],10,-1120210379),m,f,d[n+2],15,718787259),i,m,d[n+9],21,-343485551),m=safe_add(m,h),f=safe_add(f,t),r=safe_add(r,g),i=safe_add(i,e)}return Array(m,f,r,i)}function md5_cmn(d,_,m,f,r,i){return safe_add(bit_rol(safe_add(safe_add(_,d),safe_add(f,i)),r),m)}function md5_ff(d,_,m,f,r,i,n){return md5_cmn(_&m|~_&f,d,_,r,i,n)}function md5_gg(d,_,m,f,r,i,n){return md5_cmn(_&f|m&~f,d,_,r,i,n)}function md5_hh(d,_,m,f,r,i,n){return md5_cmn(_^m^f,d,_,r,i,n)}function md5_ii(d,_,m,f,r,i,n){return md5_cmn(m^(_|~f),d,_,r,i,n)}function safe_add(d,_){var m=(65535&d)+(65535&_);return(d>>16)+(_>>16)+(m>>16)<<16|65535&m}function bit_rol(d,_){return d<<_|d>>>32-_}
    return MD5(value);
};

Models.data_sync_loading_on = (function () {
    $("a,button,.md-icon").addClass("sync-disabled");
    data_sync_from_offline_running = 1;
});
Models.data_sync_loading_off = (function () {
    $("a,button,.md-icon").removeClass("sync-disabled");
    data_sync_from_offline_running = 0;
});

Models.ng_page_nivigation_on = (function () {
    $(".menu_section .current_section a").each(function () {
        if ($(this).attr('href') !== ''){
            $(this).addClass("disabled")
        }
    });
});

Models.ng_page_nivigation_off = (function () {
    $(".menu_section a").each(function () {
        if ($(this).attr('href') !== ''){
            $(this).removeClass("disabled")
        }
    });
});



Models.is_offline_permission = function ($rootScope) {
    let result = false;
    let offline_settings = Models.user_setting_by_key("offline",$rootScope);
    if (Number(offline_settings.active)){
        result = true;
    }
    return result;
};



Models.date_shortcut_of_report = function(call_back=function () {},options = {}){
    let default_options = {
        default_value:null,
        start_date:moment().format("YYYY-MM-DD"),
        end_date:this.start_date,
        year:1,
    };



    Object.assign(default_options,options);
    let start_year = Number(moment(default_options.start_date).format("YYYY"));

    let end_year = Number(moment().format("YYYY"));
    let current_date = moment().format("YYYY-MM-DD");
    let date_options = [];
    if (default_options.year){
        for (let i = start_year; i <= end_year; i++){
            let start_date_of_year = i+"-01-01";
            let end_date_of_year = moment(i+"-12-01").endOf('month').format("YYYY-MM-DD");
            if (Number(moment(start_date_of_year).format('x')) < Number(moment(default_options.start_date).format('x')) ){
                start_date_of_year = default_options.start_date;
            }

            if (Number(moment(end_date_of_year).format('x')) > Number(moment(default_options.end_date).format('x')) ){
                end_date_of_year = default_options.end_date;
            }


            date_options.push({
                label:i,
                value:i,
                start_date:start_date_of_year,
                end_date:end_date_of_year,
            });
        }
    }



    let start_date_of_month = moment().startOf('month').format("YYYY-MM-DD");
    let end_date_of_month = moment().endOf('month').format("YYYY-MM-DD");
    
    if (Number(moment(start_date_of_month).format('x')) < Number(moment(default_options.start_date).format('x')) ){
        start_date_of_month = default_options.start_date;
    }

    if (Number(moment(end_date_of_month).format('x')) > Number(moment(default_options.end_date).format('x')) ){
        end_date_of_month = default_options.end_date;
    }

    /// this month shortcut
    date_options.push({
        label:'This month',
        value:'This month',
        start_date:start_date_of_month,
        end_date:end_date_of_month,
    });


    /// previous month shortcut
    date_options.push({
        label:'Previous month',
        value:'Previous month',
        start_date:moment().subtract(1, 'months').startOf('month').format("YYYY-MM-DD"),
        end_date:moment().subtract(1, 'months').endOf('month').format("YYYY-MM-DD"),
    });

    for (let i = 2; i <= 5; i++){
        /// previous -1 month shortcut
        date_options.push({
            label:moment().subtract(i, 'months').format("MMMM"),
            value:moment().subtract(i, 'months').format("MMMM"),
            start_date:moment().subtract(i, 'months').startOf('month').format("YYYY-MM-DD"),
            end_date:moment().subtract(i, 'months').endOf('month').format("YYYY-MM-DD"),
        });
    }





    /// today shortcut
    date_options.push({
        label:'Last data',
        value:'Today',
        start_date:Number(moment(default_options.end_date).format('x')) > Number(moment(current_date).format('x')) ? current_date :default_options.end_date ,
        end_date:Number(moment(default_options.end_date).format('x')) > Number(moment(current_date).format('x')) ? current_date :default_options.end_date ,

    });

    /// custom shortcut
    date_options.push({
        label:'Custom',
        value:'Custom',
        start_date:default_options.start_date ,
        end_date:default_options.end_date ,
    });

    Models.custom_selectize(".date-shortcut-selectize",{
        options:date_options,
        sortField:null,
        onChange:function (value) {
            let start_field = $("[name='start_date']");
            let end_field = $("[name='end_date']");
            start_field.val('');
            end_field.val('');
            if (value !== ""){
                let filter = Models.filter_in_array(Models.get_list_from_selectize(this),{value:value});

                if (filter){
                    start_field.val(filter.start_date);
                    end_field.val(filter.end_date);
                }
            }
            Models.update_inputs();
        },
        onInitialize:function () {
            if (default_options.default_value){
                this.setValue(default_options.default_value);
            }
            // else{
            //     this.setValue("Today");
            // }

            call_back(this);
        }
    });
};
Models.transaction_methods = function () {

    return [
        {
            label:"Accural",
            value:"accural"
        },
        {
            label:"Cash equivalent",
            value:"cash_equivalent"
        },
        {
            label:"Cash",
            value:"cash"
        },
    ];
};

Models.selectize_height_reinitialized = function(instance){
    instance.settings.heightAdjust(instance);
};

Models.dropdown_size_adjustment = function(){
    $(".uk-button-dropdown.uk-open[data-uk-dropdown]").each(function () {
        UIkit.dropdown(this).show();
    });
};

Models.rangeSlider = function(options) {
    let option = {
        min: 1,
        max: 100,
        from: 20,
    };
    Object.assign(option,options);
    $('.ion-slider').each(function() {
        let elem = $(this);
        let min = elem.attr("data-min");
        let max = elem.attr("data-max");
        let from = elem.attr("data-from");
        Object.assign(option,{
            min:min,
            max:max,
            from:from
        });
        $(this).val('').ionRangeSlider(option);
    });
    return true;


    // $("#ionslider_date").ionRangeSlider({
    //     min: +moment().subtract(1, "years").format("X"),
    //     max: +moment().format("X"),
    //     from: +moment().subtract(6, "months").format("X"),
    //     force_edges: true,
    //     prettify: function (num) {
    //         return moment(num, "X").format("LL");
    //     }
    // });
};

Models.video_player =  function () {
    var $video_player = $('#video_player'),
        $video_playlist = $('#video_player_playlist'),
        active_class = 'md-list-item-active';
    if ($video_player.length) {

        $video_playlist.on('click', 'li' ,function(e) {
            e.stopPropagation();
            var $this = $(this);
            if(!$this.hasClass(active_class)) {
                var this_src = $this.attr('data-video-src'),
                    iframe_embed = 'https://www.youtube.com/embed/' + this_src + '?rel=0';

                $video_playlist.children('li').removeClass(active_class);
                $this.addClass(active_class);

                $video_player.velocity({
                        translateZ: 0,
                        scale: 0,
                        opacity: 0
                    },
                    {
                        duration: 280,
                        easing: easing_swiftOut,
                        complete: function() {
                            $video_player.children('iframe').attr('src',iframe_embed);
                            setTimeout(function() {
                                $video_player.velocity('reverse');
                            },280)
                        }
                    }
                );

            }
        });

        // activate first video
        $video_playlist.children('li:first').trigger('click');

    }
};
Models.peity_charts_init = function () {
    let peity_chart = {
        script_load:function (call_back) {
            Models.script_load("static/app/bower_components/peity/jquery.peity.min.js",function () {
                Models.script_load("static/app/bower_components/countUp.js/dist/countUp.min.js",function () {
                    call_back();
                });
            });
        },
        load:function(){
            $(".peity_orders").peity("donut", {
                height: 24,
                width: 24,
                fill: ["#8bc34a", "#eee"]
            });

            $(".peity_visitors").peity("bar", {
                height: 28,
                width: 48,
                fill: ["#d84315"],
                padding: 0.2
            });
            if (typeof CountUp === 'function'){
                $('.countUpMe').each(function () {
                    var target = this,
                        countTo = $(target).text();
                    theAnimation = new CountUp(target, 0, countTo, 0, 2);
                    theAnimation.start();
                });
            }


        },
        init:function (options) {
            let instance = this;
            let default_options = {
                element:"#gantt_chart",

            };
            this.script_load(function () {
                Object.assign(default_options,options);
                instance.load();


            });
            return default_options;

        }

    };
    return peity_chart;
};
Models.chartist_init = function () {
    let chartist = {
        script_load:function (call_back) {
            Models.css_load("static/app/bower_components/chartist/dist/chartist.min.css",function () {
                Models.css_load("static/app/bower_components/c3js-chart/c3.min.css",function () {
                    Models.script_load("static/app/bower_components/c3js-chart/c3.js",function () {
                        Models.script_load("static/app/bower_components/d3/d3.min.js",function () {
                            Models.script_load("static/app/bower_components/chartist/dist/chartist.min.js",function () {
                                call_back();
                            });
                        });
                    });
                });
            });

        },
        init:function (options,call_back = function () {}) {
            let default_options = {
                element:"#c3_chart_donut",
                columns: [
                    ['Absent', 30],
                    ['Present', 100],
                    ['Training', 10],
                    ['Leave', 30],
                ],

            };
            this.script_load(function () {
                Object.assign(default_options,options);
                // donut chart
                var c3chart_donut_id = default_options.element;

                if ( $(c3chart_donut_id).length ) {

                    var c3chart_donut = c3.generate({
                        bindto: c3chart_donut_id,
                        data: {
                            columns: default_options.columns,
                            type : 'donut',
                            onclick: function (d, i) {  },
                            onmouseover: function (d, i) { },
                            onmouseout: function (d, i) {  }
                        },
                        donut: {
                            title: "Attendance",
                            width: 40
                        },
                        color: {
                            pattern: ['#1f77b4', '#ff7f0e', '#2ca02c', '#d62728', '#9467bd', '#8c564b', '#e377c2', '#7f7f7f', '#bcbd22', '#17becf']
                        }
                    });
                    call_back(c3chart_donut);


                }

            });
            return default_options;

        }

    };
    return chartist;
};
Models.getTwentyFourHourTime = function (amPmString) {
    let current_date = moment().format("MM/DD/YYYY");
    var d = new Date(current_date + " " + amPmString);
    return d.getHours().toString().padStart(2,'0') + ':' + d.getMinutes().toString().padStart(2,'0');
};

Models.get_time_diff = function(start_time,end_time) {

    let datetime = new Date( start_time ).getTime();
    let now = new Date(end_time).getTime();

    if( isNaN(datetime) )
    {
        return "";
    }
    let milisec_diff;

    if (datetime < now) {
        milisec_diff = now - datetime;
    }else{
        milisec_diff = datetime - now;
    }

    let days = Math.floor(milisec_diff / 1000 / 60 / (60 * 24));

    let date_diff = new Date( milisec_diff );

    return days + " Days "+ date_diff.getHours() + " Hours " + date_diff.getMinutes() + " Minutes " + date_diff.getSeconds() + " Seconds";
};

Models.copy_content_by_element_id = function(el) {
    $("#report_content .uk-button-dropdown").addClass("hidden-copy");

    var urlField = document.getElementById(el)
    var range = document.createRange()
    range.selectNode(urlField)
    window.getSelection().addRange(range)
    document.execCommand('copy');
    function clearSelection()
    {
        if (window.getSelection) {
            window.getSelection().removeAllRanges();
            $("#report_content .uk-button-dropdown").removeClass("hidden-copy");
        }
        else if (document.selection) {
            document.selection.empty();
            $("#report_content .uk-button-dropdown").removeClass("hidden-copy");
        }
    }
    clearSelection();
    Models.notify("Copied");
    $("body").click();
};

Models.multiple_image_uploader = function () {
    let multiple_image_uploader = {
        script_load:function (call_back) {
            Models.css_load("static/app/assets/js/plugins/Drag-And-Drop-File-Uploader-With-Preview-Imageuploadify/dist/imageuploadify.min.css",function () {
                Models.script_load("static/app/assets/js/plugins/Drag-And-Drop-File-Uploader-With-Preview-Imageuploadify/imageuploadify.js",function () {
                    call_back();
                });
            });

        },
        init:function (options={},call_back = function () {}) {
            let default_options = {
                element:".multiple-file-uploader",
                message:"Add support document",
            };
            Object.assign(default_options,options);
            this.script_load(function () {
                $(default_options.element).imageuploadify();
                $(default_options.element).next("div").find(".imageuploadify-message").html(default_options.message);
                call_back();
            });
            return default_options;

        }

    };
    return multiple_image_uploader;
};


Models.update_stocks = function($rootScope,stock_updates,selected_items=null){
    /// update stock by last stock updates from response data
    let key_data = $rootScope['branch_item'] || { items:[] };

    let items = selected_items ? selected_items : (key_data.items || []);

    if (stock_updates === undefined){
        Models.notify("Stock updates data undefined");
    }
    if (items !== undefined){
        if (stock_updates !== undefined){
            for (let stock of stock_updates){
                let branch_item_id = stock.branch_item_id;
                let update_amount = stock.stock;
                let item_index = Models.find_index(items,"branch_item_id",branch_item_id);

                if (item_index !== -1){
                    if (Number(update_amount)){
                        items[item_index].stock = update_amount;
                        if (Models.software_setting_by_key('invoice_optional_inputs',$rootScope).last_purchase_cost){
                            items[item_index].last_purchase_rate = stock.last_purchase_rate;
                            items[item_index].last_purchase_extra_cost = stock.last_purchase_extra_cost;
                        }

                        items[item_index].sizes = stock.sizes || [];
                        items[item_index].combined_stocks = stock.combined_stocks || [];
                        items[item_index].inventory_types = stock.inventory_types || [];

                    }
                    else{
                        items.splice(item_index,1);
                    }
                }
                else{
                    // Models.notify("Item  not found of ");
                }
            }
        }


    }


};
Models.update_item = function($rootScope,item_updates){
    /// update item by last item updates from response data
    let key_data = $rootScope['branch_item'];
    if (key_data !== undefined){
        let items = key_data.items;
        if (item_updates === undefined){
            Models.notify("item updates data undefined");
        }
        if (items !== undefined){
            if (item_updates !== undefined){
                for (let item of item_updates){
                    let branch_item_id = item.branch_item_id;
                    let item_index = Models.find_index(items,"branch_item_id",branch_item_id);
                    if (item_index !== -1){
                        items[item_index].selling_price = item.selling_price;
                        items[item_index].sale_unit_id = item.sale_unit_id;
                        items[item_index].model_number = item.model_number;
                    }
                    else{
                        // Models.notify("Item  not found of ");
                    }
                }
            }


        }
    }

};
Models.update_customer = function($rootScope,update){
    /// update item by last item updates from response data
    let key_data = $rootScope['customer'];
    if (key_data !== undefined){
        let items = key_data.items;
        if (update === undefined){
            Models.notify("customer updates data undefined");
            return ;
        }
        if (items !== undefined){
            let user_id = update.customer_id;
            let item_index = Models.find_index(items,"user_id",user_id);
            if (item_index !== -1){
                items[item_index].sale_person_id = update.sale_person_id;
            }
            else{
                // Models.notify("user  not found of ");
            }


        }
    }

};

Models.date_type_selectize = function(){
    Models.custom_selectize(".date-type-selectize",{
        options:[
            {
                label:"Issue",
                value:"issue_date"
            },
            {
                label:"Date",
                value:"document_date"
            },

        ],
        onInitialize:function () {
            this.setValue("issue_date");
        }
    });
};
Models.report_content_copier = function(){
    $("#page_content").on("click",".copy-report-content",function () {
        Models.copy_content_by_element_id("report_content");
    });
};
Models.array_range = function(data,start, limit,$rootScope) {
    let list = [];
    let end = start + limit;
    for (let i = start; i < end; i++) {
        if (data[i] !== undefined){
            data[i]['currency'] = $rootScope.currency;
            list.push(data[i]);
        }

    }
    return list;
};
Models.make_random_id = function(length) {
    let result           = '';
    let characters       = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    let charactersLength = characters.length;
    for ( let i = 0; i < length; i++ ) {
        result += characters.charAt(Math.floor(Math.random() * charactersLength));
    }
    return result;
};

Models.current_load_scroll_id = "";
Models.load_data_by_scroll = function(rows,$rootScope,load_finish=function () {},extra_item_values={},on_render=function () {},max_per_load=1000){
    let current_load_scroll_id = Models.make_random_id(10);
    Models.current_load_scroll_id = current_load_scroll_id;


    $("tbody .data-row").remove();
    let limit = max_per_load;
    let skip = 0;
    let total = rows.length;
    let loaded = 0;
    let load_finish_status = 0;
    let template = $(".row-template").html();
    let item_additional_fields = Models.software_setting_by_key('item_additional_fields',$rootScope);
    if (template !== undefined){
        let renderer = function () {

            let loadable_rows = Models.array_range(rows,skip,limit,$rootScope);
            loaded = loaded + loadable_rows.length;
            let i = 1;
            for (let item of loadable_rows){
                item.item_additional_fields = item_additional_fields;
                item.sl = skip + i;
                Object.assign(item,extra_item_values);
                i++;
            }
            let output = Models.compiler(template,loadable_rows);

            let table_body = $(".uk-overflow-container table tbody");
            table_body.find(".total-row").before(output);
            skip = limit + skip;
            if (total === loaded && !load_finish_status){
                load_finish();
                load_finish_status = 1;
            }

            on_render();
        };
        renderer();

        Models.scroll_finish(window,function () {
            if (current_load_scroll_id === Models.current_load_scroll_id){
                if (skip <= total){
                    renderer();
                }
            }


        })

    }
    return 1;
};
Models.get_selectize_instance = function(element){
    let result = null;
    element = $(element);
    if (element.length && element.get(0) !== undefined){
        if (element.get(0).selectize !== undefined){
            result = element.get(0).selectize;
        }
    }
    return result;

};


Models.controller_finder = function ($http,$rootScope,options = {}) {
    let default_options = {
        key_name:null,
        parent_ids:[],
        element:".controller-finder",
        controller_type:null,
        designation:null,
        tag:null,
        set_first:false,
        multiple:false,
        image:false,
        sale_reference:false,
        onChange:function () {

        },
        onInitialize:function () {

        },
        setDefaultValue:function (instance) {
            let default_value_string = $(instance.$input).attr("data-default-value") || '';
            let default_values = default_value_string.split(',').filter(function (item) {
                return item.length;
            });

            if (default_values.length > 1){
                for(let df_value of default_values){
                    instance.addItem(df_value);
                }
            }
            else{
                instance.setValue(default_value_string);
            }
        },
        add_options:function (instance,options) {
            if (default_options.designation){
                options = Models.filter_in_array(options,{
                    designation:default_options.designation
                },true,false,true);
            }
            if (default_options.controller_type){
                options = Models.filter_in_array(options,{
                    user_type:default_options.controller_type
                },true,false,true);
            }
            
            if (default_options.tag){
                options = options.filter(function (item) {
                    let tags = item.tag.split(", ");
                    if (tags.indexOf(default_options.tag) !== -1) {
                        return true;
                    }
                });
            }

            let groups = [];
            for (let item of options){
                item.label = item.name;
                item.value = item.user_id;
                instance.addOption(item);
                groups.push(item.tag);
            }
            groups = Models.unique_array(groups);
            for (let group_name of groups){
                instance.addOptionGroup(group_name,{
                    value:group_name,
                    label:Models.readable_text(group_name),
                });
            }
        }
    };

    Object.assign(default_options,options);
    if (!default_options.key_name){
        default_options.key_name = default_options.controller_type;
        if (default_options.designation){
            default_options.key_name += default_options.designation;
        }
        if (default_options.tag){
            default_options.key_name += default_options.tag;
        }

    }

    if ($rootScope[default_options.key_name] === undefined){
        $rootScope[default_options.key_name] = {
            items:[],
            skip:[]
        };
    }

    function search(that,keyword,call_back=function () {},default_controller_id=null){
        let skip = 0;
        let key_data = $rootScope[default_options.key_name];
        let skip_data = key_data.skip;
        let keyword_index = Models.index_number(key_data.skip,"keyword",keyword);
        if (keyword_index !== -1){
            skip = skip_data[keyword_index].amount;
        }

        let other = {
            data:{}
        };
        if (default_controller_id){
            other.data.controller_ids = default_controller_id;
        }
        if (default_options.designation){
            other.data.designation = default_options.designation;
        }
        if (default_options.image){
            other.data.image = default_options.image;
        }

        if (default_options.tag){
            other.data.tag = default_options.tag;
        }
        if (default_options.controller_type){
            other.data.profile_type = default_options.controller_type;
        }
        if (default_options.sale_reference){
            other.data.sale_reference = default_options.sale_reference;
        }






        Models.request_sender($http,"get","estimate_controllers",function (response) {

            if (response.data !== undefined){
                let key_data = $rootScope[default_options.key_name];
                if (response.limit_action){
                    let skip_data = key_data.skip;
                    let keyword_index = Models.index_number(key_data.skip,"keyword",keyword);
                    if (keyword_index !== -1){
                        skip_data[keyword_index].amount += response.data.length;
                    }
                    else{
                        skip_data.push({keyword:keyword,amount:response.data.length});
                    }
                }


                key_data.items = key_data.items.concat(response.data);

                default_options.add_options(that,response.data);

                if (response.limit_action && keyword.length){
                    that.refreshOptions();
                }

                call_back(response.data);

            }
        },["'"+keyword+"'",skip],other);
    }
    let create = false;
    let plugins = {};
    if (default_options.multiple){
        plugins = {
            'remove_button': {
                label: ''
            }
        };
    }

    Models.custom_selectize(default_options.element,{

        plugins,
        optgroupField:"tag",
        searchField:["label","name",'designation','member_id'],
        onChange:function(value){
            default_options.onChange(value,this);
            Models.selectize_height_reinitialized(this);
        },
        onInitialize:function () {
            let that = this;
            let default_value = $(that.$input).attr("data-default-value");

            let items  = $rootScope[default_options.key_name].items;
            if (!items.length){
                if (default_value !== undefined){
                    search(that,"",function () {
                        default_options.setDefaultValue(that);

                        default_options.onInitialize(that);
                    },default_value);
                }
                else{
                    search(that,"",function (items) {
                        if (default_options.set_first){
                            that.setValue(items[0].user_id);
                        }
                        default_options.onInitialize(that);
                    });
                }

            }
            else{
                let user_ids = [];
                let default_values = (default_value || '').split(',').filter(function (item) {
                    return item.length;
                });

                for (let item of items){
                    user_ids.push(item.user_id);
                }

                default_options.add_options(that,items);

                let default_item_available = user_ids.filter(function (value) {
                    let status = false;
                    if (default_values.indexOf(value) !== -1){
                        status = true;
                    }
                    return status;
                });

                if (default_item_available.length === default_values.length){
                    default_options.setDefaultValue(that);
                }
                else{
                    search(that,"",function () {
                        default_options.setDefaultValue(that);
                        default_options.onInitialize(that);
                    },default_value);
                }


                if (default_options.set_first){
                    that.setValue(items[0].user_id);
                }
                default_options.onInitialize(that);
            }

            $(that.$wrapper).on("keyup","input",function (e) {
                let keyCode = e.keyCode || e.which;
                if ($(this).val() !== ''){
                    if (e.ctrlKey && keyCode === 32) {
                        e.preventDefault();
                        search(that,$(this).val());
                        // Ctrl+Space pressed
                        return false;
                    }
                }

            });
        },
        onType:function (value) {
            let that = this;
            if (!that.currentResults.total){
                search(that,value);
            }

        },
        render: {
            option: function(data, escape) {
                data.image = data.image || null;

                let template = '<div class="option">';

                if (data.image){
                    template += '<img class="md-user-image md-list-addon-avatar" style="vertical-align: top" src="'+data.image+'" alt="">' ;
                    template += '<div class="uk-display-inline-block">' + escape(data.name)+"<br>" ;
                    if (data.designation){
                        template += '<span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.designation)+ ' - ' + escape(data.member_id) ;
                        template += '</span>';
                    }
                    template += '</div>';
                }
                else{
                    template += escape(data.name);
                    if (data.designation){
                        template += '<span class="uk-display-block uk-text-small uk-text-muted" >' + escape(data.designation)+ ' - ' + escape(data.member_id) ;
                    }
                    template += '</span>';
                }

                template += '</div>';
                return template;

            },
            item: function(data, escape) {
                data.image = data.image || null;
                let template = '<div class="item">';
                if (data.image){
                    template += '<img class="md-user-image md-list-addon-avatar" style="vertical-align: top" src="'+data.image+'" alt="">' ;
                    template += '<div class="uk-display-inline-block">' + escape(data.name)+"<br>" ;
                    if (data.designation){
                        template += '<span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.designation)+ ' - ' + escape(data.member_id) ;
                        template += '</span>';
                    }
                    template += '</div>';
                }
                else{
                    template += escape(data.name);
                    if (data.designation){
                        template += '<span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.designation)+ ' - ' + escape(data.member_id) ;
                    }
                    template += '</span>';
                }
                template += '</div>';
                return template;
            }
        },

    });
};

Models.end_user_finder = function ($http,$rootScope,options = {}) {
    let default_options = {
        element:".end-user-finder",
        onInitialize:function () {

        },
        addOptions:function (instance,options,refresh=false) {
            let groups = [];
            for(item of options){

                item.label = item.name;
                item.value = item.user_id;
                instance.addOption(item);
                groups.push(item.user_type);
            }

            groups = Models.unique_array(groups);
            for (let group_name of groups){
                instance.addOptionGroup(group_name,{
                    value:group_name,
                    label:Models.readable_text(group_name),
                });
            }
            if (options.length && refresh){
                instance.refreshOptions();

            }
        }

    };

    Object.assign(default_options,options);

    $(default_options.element).after("<select class='vendor-finder uk-hidden'><option value=''>Vendor</option></select>");

    let vendor_options = Models.customer_vendor_finder($http,$rootScope,{
        key_name:"vendor",
        user_type:"vendor",
        element:'.vendor-finder',
        group_option_field:'user_type',
        onInitialize:function (vendor_instance) {
            let interval;
            interval = setInterval(function () {
                let customer_instance = Models.get_selectize_instance(default_options.element);
                if (customer_instance){
                    default_options.addOptions(customer_instance,Models.get_list_from_selectize(vendor_instance));

                    clearInterval(interval);
                }

            },500);


        },


    });

    Models.customer_vendor_finder($http,$rootScope,{
        key_name:"customer",
        user_type:"customer",
        element:default_options.element,
        group_option_field:'user_type',
        onInitialize:function(instance){
            default_options.onInitialize(instance);
        },
        onSearch:function (keyword,default_user_id) {
            let customer_instance = this.get_instance();

            let vendor_instance = vendor_options.get_instance();
            vendor_options.search(vendor_instance,keyword,function (a,b,data) {
                default_options.addOptions(customer_instance,data,true);


            },default_user_id);
        }

    });




};

Models.customer_vendor_finder = function ($http,$rootScope,options = {}) {
    let current_instance;
    let default_options = {
        key_name:"customer",
        element:".customer-finder",
        user_type:"customer",
        vendor_type:null,
        group_option_field:null,
        create:false,
        onChange:function () {

        },
        onInitialize:function () {

        },
        search:function(that,keyword,call_back=function () {},default_user_id=null) {
            search(that,keyword,call_back,default_user_id)
        },
        onSearch:function () {

        },
        get_instance:function () {
            return current_instance;
        },
        addOptions:function (instance,options) {
            let groups = [];
            for (let item of options){
                item.user_type = item.user_type === 'vendor' ? 'supplier' : item.user_type;
                item.label = item.name;
                item.value = item.user_id;
                instance.addOption(item);
                if (default_options.group_option_field){
                    groups.push(item.user_type);
                }

            }

            if (default_options.group_option_field){
                groups = Models.unique_array(groups);
                for (let group_name of groups){
                    instance.addOptionGroup(group_name,{
                        value:group_name,
                        label:Models.readable_text(group_name),
                    });
                }
            }
        }
    };
    Object.assign(default_options,options);
    if ($rootScope[default_options.key_name] === undefined){
        $rootScope[default_options.key_name] = {
            items:[],
            skip:[]
        };
    }

    function search(that,keyword,call_back=function () {},default_user_id=null){
        let skip = 0;
        let key_data = $rootScope[default_options.key_name];
        let skip_data = key_data.skip;
        let keyword_index = Models.index_number(key_data.skip,"keyword",keyword);
        if (keyword_index !== -1){
            skip = skip_data[keyword_index].amount;
        }

        let other = {
            data:{}
        };
        if (default_user_id){
            other.data.user_ids = default_user_id;
        }

        Models.request_sender($http,"get","estimate_customer_vendors",function (response) {
            if (response.data !== undefined){
                let key_data = $rootScope[default_options.key_name];
                if (response.limit_action){
                    let skip_data = key_data.skip;
                    let keyword_index = Models.index_number(key_data.skip,"keyword",keyword);
                    if (keyword_index !== -1){
                        skip_data[keyword_index].amount += response.data.length;
                    }
                    else{
                        skip_data.push({keyword:keyword,amount:response.data.length});
                    }
                }


                key_data.items = key_data.items.concat(response.data);

                default_options.addOptions(that,response.data);


                if (response.limit_action && keyword.length){
                    that.refreshOptions();
                }


                call_back(keyword,default_user_id,response.data);

            }
        },["'"+keyword+"'",skip,"'"+default_options.user_type+"'"],other);
    }

    let create = false;
    if (default_options.create){
        create = function(input) {
            return {
                value: input,
                label: input,
                name: input,
                company_name: input,
                mobile: "",
            }
        }
    }

    Models.custom_selectize(default_options.element,{
        create: create,
        optgroupField:default_options.group_option_field,
        searchField:["label","name",'company_name','mobile','member_id','user_type','contact_person'],
        onChange:function(value){
            default_options.onChange(value,this);
            Models.selectize_height_reinitialized(this);
        },
        onInitialize:function () {
            let that = this;
            current_instance = that;
            let default_value = $(that.$input).attr("data-default-value");
            let items  = $rootScope[default_options.key_name].items;
            items = Models.filter_in_array(items,{
                user_type: default_options.user_type === 'vendor' ? 'supplier' : default_options.user_type
            },true);

            if (!items.length){
                if (default_value !== undefined){
                    search(that,"",function () {
                        that.setValue(default_value);
                        default_options.onInitialize(that,default_options);
                    },default_value);
                }
                else{
                    search(that,"",function () {
                        default_options.onInitialize(that,default_options);
                    });
                }

            }
            else{
                default_options.addOptions(that,items);

                that.setValue(default_value);
                default_options.onInitialize(that,default_options);
            }

            $(that.$wrapper).on("keyup","input",function (e) {
                let keyCode = e.keyCode || e.which;
                if ($(this).val() !== ''){
                    if (e.ctrlKey && keyCode === 32) {
                        e.preventDefault();
                        search(that,$(this).val());
                        // Ctrl+Space pressed
                        return false;
                    }
                }

            });

        },
        onType:function (value) {
            let that = this;
            if (!that.currentResults.total){
                search(that,value,function (keyword,default_user_id) {
                    default_options.onSearch(keyword,default_user_id);
                });

            }

        },
        render: {
            option: function(data, escape) {
                let template = '<div class="option">';

                if (default_options.user_type === "vendor"){
                    template += escape(data.name);

                    if (Models.software_setting_by_key("invoice_optional_inputs",$rootScope).customer_id_show){
                        template += ' <span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.member_id) +" - "  + escape(data.mobile) ;

                        template += '</span>';

                    }
                    else{

                        template += '<span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.mobile) ;

                        template += '</span>';
                    }



                }
                else{
                    template += escape(data.label);

                    if (Models.software_setting_by_key("invoice_optional_inputs",$rootScope).customer_id_show){
                        template += ' <span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.member_id) +" - "  + escape(data.mobile) ;

                        template += '</span>';

                    }
                    else{

                        template += '<span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.mobile) ;

                        template += '</span>';
                    }
                }
                template += '</div>';
                return template;

            },
            item: function(data, escape) {
                let template = '<div class="item">';
                if (default_options.user_type === "vendor"){
                    template += escape(data.name);
                    if (Models.software_setting_by_key("invoice_optional_inputs",$rootScope).customer_id_show){
                        template += ' <span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.member_id) +" - "  + escape(data.mobile) ;

                        template += '</span>';

                    }
                    else{

                        template += '<span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.mobile) ;

                        template += '</span>';
                    }
                }
                else{
                    template += escape(data.label);
                    if (Models.software_setting_by_key("invoice_optional_inputs",$rootScope).customer_id_show){
                        template += ' <span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.member_id) +" - "  + escape(data.mobile) ;

                        template += '</span>';

                    }
                    else{

                        template += '<span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.mobile) ;

                        template += '</span>';
                    }
                }
                template += '</div>';
                return template;
            }
        },
    });
    return default_options;
};

Models.profile_finder = function ($http,$rootScope,options = {}) {
    let current_instance;
    let default_options = {
        key_name:"profile",
        element:".profile-finder",
        user_type:"",
        group_option_field:null,
        create:false,
        onChange:function () {

        },
        onInitialize:function () {

        },
        search:function(that,keyword,call_back=function () {},default_user_id=null) {
            search(that,keyword,call_back,default_user_id)
        },
        onSearch:function () {

        },
        get_instance:function () {
            return current_instance;
        },
        addOptions:function (instance,options) {
            let groups = [];
            for (let item of options){
                item.user_type = item.user_type === 'vendor' ? 'supplier' : item.user_type;
                item.label = item.name;
                item.value = item.user_id;
                instance.addOption(item);
                if (default_options.group_option_field){
                    groups.push(item.user_type);
                }

            }

            if (default_options.group_option_field){
                groups = Models.unique_array(groups);
                for (let group_name of groups){
                    instance.addOptionGroup(group_name,{
                        value:group_name,
                        label:Models.readable_text(group_name),
                    });
                }
            }
        }
    };
    Object.assign(default_options,options);
    if ($rootScope[default_options.key_name] === undefined){
        $rootScope[default_options.key_name] = {
            items:[],
            skip:[]
        };
    }

    function search(that,keyword,call_back=function () {},default_user_id=null){
        let skip = 0;
        let key_data = $rootScope[default_options.key_name];
        let skip_data = key_data.skip;
        let keyword_index = Models.index_number(key_data.skip,"keyword",keyword);
        if (keyword_index !== -1){
            skip = skip_data[keyword_index].amount;
        }

        let other = {
            data:{}
        };
        if (default_user_id){
            other.data.user_ids = default_user_id;
        }

        Models.request_sender($http,"get","estimate_profiles",function (response) {

            if (response.data !== undefined){
                let key_data = $rootScope[default_options.key_name];
                if (response.limit_action){
                    let skip_data = key_data.skip;
                    let keyword_index = Models.index_number(key_data.skip,"keyword",keyword);
                    if (keyword_index !== -1){
                        skip_data[keyword_index].amount += response.data.length;
                    }
                    else{
                        skip_data.push({keyword:keyword,amount:response.data.length});
                    }
                }


                key_data.items = key_data.items.concat(response.data);

                default_options.addOptions(that,response.data);


                if (response.limit_action && keyword.length){
                    that.refreshOptions();
                }


                call_back(keyword,default_user_id,response.data);

            }
        },["'"+keyword+"'",skip,"'"+default_options.user_type+"'"],other);
    }

    let create = false;
    if (default_options.create){
        create = function(input) {
            return {
                value: input,
                label: input,
                mobile: "",
            }
        }
    }

    Models.custom_selectize(default_options.element,{
        create: create,
        optgroupField:default_options.group_option_field,
        searchField:["label","name",'mobile','member_id','user_type',"designation"],
        onChange:function(value){
            default_options.onChange(value,this);
            Models.selectize_height_reinitialized(this);
        },
        onInitialize:function () {
            let that = this;
            current_instance = that;
            let default_value = $(that.$input).attr("data-default-value");
            let items  = $rootScope[default_options.key_name].items;
            items = Models.filter_in_array(items,{
                user_type:default_options.user_type
            },true);

            if (!items.length){
                if (default_value !== undefined){
                    search(that,"",function () {
                        that.setValue(default_value);
                        default_options.onInitialize(that,default_options);
                    },default_value);
                }
                else{
                    search(that,"",function () {
                        default_options.onInitialize(that,default_options);
                    });
                }

            }
            else{
                default_options.addOptions(that,items);

                that.setValue(default_value);
                default_options.onInitialize(that,default_options);
            }

            $(that.$wrapper).on("keyup","input",function (e) {
                let keyCode = e.keyCode || e.which;
                if ($(this).val() !== ''){
                    if (e.ctrlKey && keyCode === 32) {
                        e.preventDefault();
                        search(that,$(this).val());
                        // Ctrl+Space pressed
                        return false;
                    }
                }

            });

        },
        onType:function (value) {
            let that = this;
            if (!that.currentResults.total){
                search(that,value,function (keyword,default_user_id) {
                    default_options.onSearch(keyword,default_user_id);
                });

            }

        },
        render: {
            option: function(data, escape) {
                let template = '<div class="option">';

                template += escape(data.label);
                template += '<span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.designation || data.mobile) + ''+'</span>';
                template += '</div>';
                return template;

            },
            item: function(data, escape) {
                let template = '<div class="item">';
                template += escape(data.label);
                template += '<span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.designation || data.mobile) + ''+'</span>';
                template += '</div>';
                return template;
            }
        },
    });
    return default_options;
};



Models.branch_finder = function ($http,$rootScope,options = {}) {
    let default_options = {
        key_name:"branch_"+this.type,
        element:".branch-finder",
        type:"",
        create:false,
        branch_ids:null,
        set_first:false,
        multiple:false,
        initial_load:true,
        address_view:true,
        onChange:function () {

        },
        onInitialize:function () {

        },
        setDefaultValue:function (instance) {
            let default_value_string = $(instance.$input).attr("data-default-value") || '';
            let default_values = default_value_string.split(',').filter(function (item) {
                return item.length;
            });

            if (default_values.length > 1){
                for(let df_value of default_values){
                    instance.addItem(df_value);
                }
            }
            else{
                instance.setValue(default_value_string);
            }
        },
        add_options:function (instance,options) {
            let groups = [];
            for (let item of options){
                item.label = item.name;
                item.value = item.branch_id;
                instance.addOption(item);
                item.group_name = item.type;

                if (item.district_name !== undefined && item.district_name){
                    item.group_name += " , "+item.district_name;
                }

                if (item.division_name !== undefined && item.division_name){
                    item.group_name += " , "+item.division_name;
                }


                groups.push(item.group_name);

            }
            groups = Models.unique_array(groups);
            for (let group_name of groups){
                instance.addOptionGroup(group_name,{
                    value:group_name,
                    label:Models.readable_text(group_name),
                });
            }
        }
    };
    Object.assign(default_options,options);
    if ($rootScope[default_options.key_name] === undefined){
        $rootScope[default_options.key_name] = {
            items:[],
            skip:[]
        };
    }
    function search(that,keyword,call_back=function () {},default_branch_id=null){
        let skip = 0;
        let key_data = $rootScope[default_options.key_name];
        let skip_data = key_data.skip;
        let keyword_index = Models.index_number(key_data.skip,"keyword",keyword);
        if (keyword_index !== -1){
            skip = skip_data[keyword_index].amount;
        }

        let other = {
            data:{}
        };
        if (default_branch_id){
            other.data.branch_ids = default_branch_id;
        }
        if (default_options.branch_ids){
            other.data.branch_ids = default_options.branch_ids;
        }


        Models.request_sender($http,"get","estimate_branches",function (response) {
            if (response.data !== undefined){
                let key_data = $rootScope[default_options.key_name];

                if (response.limit_action){
                    let skip_data = key_data.skip;
                    let keyword_index = Models.index_number(key_data.skip,"keyword",keyword);
                    if (keyword_index !== -1){
                        skip_data[keyword_index].amount += response.data.length;
                    }
                    else{
                        skip_data.push({keyword:keyword,amount:response.data.length});
                    }
                }

                key_data.items = key_data.items.concat(response.data);

                default_options.add_options(that,response.data);

                if (response.limit_action && keyword.length){
                    that.refreshOptions();
                }

                call_back();

            }
        },["'"+keyword+"'",skip,"'"+default_options.type+"'"],other);
    }

    let create = false;
    let plugins = {};
    if (default_options.multiple){
        plugins = {
            'remove_button': {
                label: ''
            }
        };
    }


    Models.custom_selectize(default_options.element,{
        create: create,
        plugins,
        searchField:["label",'name','type','group_name','code','address'],
        optgroupField:"group_name",
        onChange:function(value){
            default_options.onChange(value,this);
            Models.selectize_height_reinitialized(this);
        },
        onInitialize:function () {
            this.custom_options = default_options;
            let that = this;
            if (default_options.initial_load){
                let default_value = $(that.$input).attr("data-default-value");
                let items  = $rootScope[default_options.key_name].items;
                if (!items.length){

                    if (default_value !== undefined){
                        search(that,"",function () {
                            default_options.setDefaultValue(that);

                            default_options.onInitialize(that);
                        },default_value);
                    }
                    else{
                        search(that,"",function (items) {
                            if (default_options.set_first){
                                that.setValue(items[0].branch_id);
                            }
                            default_options.onInitialize(that);
                        });
                    }


                }
                else{
                    let branch_ids = [];
                    let default_values = (default_value || '').split(',').filter(function (item) {
                        return item.length;
                    });

                    let groups = [];

                    default_options.add_options(that,items);

                    for (let item of items){
                        branch_ids.push(item.branch_id);
                    }


                    let default_item_available = branch_ids.filter(function (value) {
                        let status = false;
                        if (default_values.indexOf(value) !== -1){
                            status = true;
                        }
                        return status;
                    });

                    if (default_item_available.length === default_values.length){
                        default_options.setDefaultValue(that);
                    }
                    else{
                        search(that,"",function () {
                            default_options.setDefaultValue(that);
                            default_options.onInitialize(that);
                        },default_value);
                    }


                    if (default_options.set_first){
                        that.setValue(items[0].branch_id);
                    }
                    default_options.onInitialize(that);
                }
            }
            else{
                default_options.onInitialize(that);
            }
            Models.selectize_height_reinitialized(this);


            $(that.$wrapper).on("keyup","input",function (e) {
                let keyCode = e.keyCode || e.which;
                if ($(this).val() !== ''){
                    if (e.ctrlKey && keyCode === 32) {
                        e.preventDefault();
                        search(that,$(this).val());
                        // Ctrl+Space pressed
                        return false;
                    }
                }

            });

        },
        onType:function (value) {
            let that = this;
            if (!that.currentResults.total){
                search(that,value);
            }

        },
        render: {
            option: function(data, escape) {
                data.code = data.code || '';
                let template = '<div class="option">';
                template += escape(data.name);
                if (default_options.address_view){
                    template += '<span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.address) ;
                }

                if (data.code !== ""){
                    template += " - "+data.code+" ";
                }


                template += '</span>';
                template += '</div>';
                return template;

            },
            item: function(data, escape) {
                data.code = data.code || '';
                let template = '<div class="item">';
                template += escape(data.name);
                if (default_options.address_view){
                    template += '<span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.address) ;
                }
                if (data.code !== ""){
                    template += " - "+data.code+" ";
                }

                template += '</span>';
                template += '</div>';
                return template;
            }
        },
    });
};

Models.store_finder = function ($http,$rootScope,options = {}) {
    let default_options = {
        key_name:"store_"+this.type,
        element:".store-finder",
        type:"",
        create:false,
        set_first:false,
        sale_representative_id:0,
        multiple:false,
        initial_load:true,
        address_view:true,
        map_radius:null,
        onChange:function () {

        },
        onInitialize:function () {

        },
        setDefaultValue:function (instance) {
            let default_value_string = $(instance.$input).attr("data-default-value") || '';
            let default_values = default_value_string.split(',').filter(function (item) {
                return item.length;
            });

            if (default_values.length > 1){
                for(let df_value of default_values){
                    instance.addItem(df_value);
                }
            }
            else{
                instance.setValue(default_value_string);
            }
        },
        add_options:function (instance,options) {

            for (let item of options){
                item.label = item.name;
                item.value = item.store_id;
                instance.addOption(item);
            }
            
        },
        search:function (instance,keyword,call_back=function () {}) {
            search(instance,keyword,call_back)
        }
    };
    Object.assign(default_options,options);
    if ($rootScope[default_options.key_name] === undefined){
        $rootScope[default_options.key_name] = {
            items:[],
            skip:[]
        };
    }

    function search(that,keyword,call_back=function () {},default_store_id=null){
        let skip = 0;
        let key_data = $rootScope[default_options.key_name];
        let skip_data = key_data.skip;
        let keyword_index = Models.index_number(key_data.skip,"keyword",keyword);
        if (keyword_index !== -1){
            skip = skip_data[keyword_index].amount;
        }

        let other = {
            data:{}
        };
        if (default_store_id){
            other.data.store_ids = default_store_id;
        }


        if (default_options.sale_representative_id){
            other.data.sale_representative_id = default_options.sale_representative_id;
        }
        if (default_options.map_radius){
            other.data.map_radius_view = true;
            other.data.latitude = default_options.map_radius.latitude;
            other.data.longitude = default_options.map_radius.longitude;
        }



        Models.request_sender($http,"get","estimate_stores",function (response) {
            if (response.data !== undefined){
                let key_data = $rootScope[default_options.key_name];

                if (response.limit_action){
                    let skip_data = key_data.skip;
                    let keyword_index = Models.index_number(key_data.skip,"keyword",keyword);
                    if (keyword_index !== -1){
                        skip_data[keyword_index].amount += response.data.length;
                    }
                    else{
                        skip_data.push({keyword:keyword,amount:response.data.length});
                    }
                }

                key_data.items = key_data.items.concat(response.data);

                default_options.add_options(that,response.data);

                if (response.limit_action && keyword.length){
                    that.refreshOptions();
                }

                call_back(response.data);

            }
        },["'"+keyword+"'",skip],other);
    }

    let create = false;

    if (default_options.create){
        create = function(input) {
            return {
                value: input,
                label: input,
                name: input,
                address: "",
            }
        }
    }

    let plugins = {};
    if (default_options.multiple){
        plugins = {
            'remove_button': {
                label: ''
            }
        };
    }


    Models.custom_selectize(default_options.element,{
        create: create,
        plugins,
        searchField:["label",'name'],
        onChange:function(value){
            default_options.onChange(value,this);
            Models.selectize_height_reinitialized(this);
        },
        onInitialize:function () {
            this.custom_options = default_options;
            let that = this;
            if (default_options.initial_load){
                let default_value = $(that.$input).attr("data-default-value");
                let items  = $rootScope[default_options.key_name].items;
                if (!items.length){

                    if (default_value !== undefined){
                        search(that,"",function () {
                            default_options.setDefaultValue(that);

                            default_options.onInitialize(that);
                        },default_value);
                    }
                    else{
                        search(that,"",function (items) {
                            if (default_options.set_first){
                                that.setValue(items[0].store_id);
                            }
                            default_options.onInitialize(that);
                        });
                    }


                }
                else{
                    let store_ids = [];
                    let default_values = (default_value || '').split(',').filter(function (item) {
                        return item.length;
                    });

                    default_options.add_options(that,items);

                    let default_item_available = store_ids.filter(function (value) {
                        let status = false;
                        if (default_values.indexOf(value) !== -1){
                            status = true;
                        }
                        return status;
                    });

                    if (default_item_available.length === default_values.length){
                        default_options.setDefaultValue(that);
                    }
                    else{
                        search(that,"",function () {
                            default_options.setDefaultValue(that);
                            default_options.onInitialize(that);
                        },default_value);
                    }


                    if (default_options.set_first){
                        that.setValue(items[0].store_id);
                    }
                    default_options.onInitialize(that);
                }
            }
            else{
                default_options.onInitialize(that);
            }
            Models.selectize_height_reinitialized(this);


            $(that.$wrapper).on("keyup","input",function (e) {
                let keyCode = e.keyCode || e.which;
                if ($(this).val() !== ''){
                    if (e.ctrlKey && keyCode === 32) {
                        e.preventDefault();
                        search(that,$(this).val());
                        // Ctrl+Space pressed
                        return false;
                    }
                }

            });

        },
        onType:function (value) {
            let that = this;
            if (!that.currentResults.total){
                search(that,value);
            }

        },
        render: {
            option: function(data, escape) {
                let template = '<div class="option">';
                template += escape(data.name);
                if (default_options.address_view){
                    template += '<span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.address) ;
                }


                template += '</span>';
                template += '</div>';
                return template;

            },
            item: function(data, escape) {
                let template = '<div class="item">';
                template += escape(data.name);
                if (default_options.address_view){
                    template += '<span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.address) ;
                }


                template += '</span>';
                template += '</div>';
                return template;
            }
        },
    });

};

Models.tag_finder = function ($http,$rootScope,options = {}) {
    let default_options = {
        key_name:this.type+"_tag",
        element:".tag-finder",
        type:null,
        onChange:function () {

        }
    };
    Object.assign(default_options,options);
    if ($rootScope[default_options.key_name] === undefined){
        $rootScope[default_options.key_name] = {
            items:[],
            skip:[]
        };
    }

    function search(that,keyword,call_back=function () {},default_tag_id=null){
        let skip = 0;
        let key_data = $rootScope[default_options.key_name];
        let skip_data = key_data.skip;
        let keyword_index = Models.index_number(key_data.skip,"keyword",keyword);
        if (keyword_index !== -1){
            skip = skip_data[keyword_index].amount;
        }

        let other = {
            data:{}
        };
        if (default_tag_id){
            other.data.tag_ids = default_tag_id;
        }

        Models.request_sender($http,"get","estimate_tags",function (response) {
            if (response.data !== undefined){
                let key_data = $rootScope[default_options.key_name];
                let skip_data = key_data.skip;
                let keyword_index = Models.index_number(key_data.skip,"keyword",keyword);
                if (keyword_index !== -1){
                    skip_data[keyword_index].amount += response.data.length;
                }
                else{
                    skip_data.push({keyword:keyword,amount:response.data.length});
                }

                key_data.items = key_data.items.concat(response.data);

                for (let item of response.data){
                    item.label = item.tag;
                    item.value = item.id;
                    that.addOption(item);
                }
                call_back();

            }
        },["'"+keyword+"'",skip,"'"+default_options.type+"'"],other);
    }

    Models.custom_selectize(default_options.element,{
        create: function(input) {
            return {
                value: 'new',
                label: input,
                name: input,
            }
        },
        onChange:function(value){
            default_options.onChange(value,this);
            Models.selectize_height_reinitialized(this);
        },
        onInitialize:function () {
            let that = this;
            let default_value = $(that.$input).attr("data-default-value");
            let items  = $rootScope[default_options.key_name].items;
            if (!items.length){
                if (default_value !== undefined){
                    search(that,"",function () {
                        that.setValue(default_value);
                    },default_value);
                }
                else{
                    search(that,"");
                }

            }
            else{
                for (let item of items){
                    item.label = item.name;
                    item.value = item.user_id;
                    that.addOption(item);
                    if (item.user_id === default_value){
                        that.setValue(item.user_id);

                    }
                }
            }

            $(that.$wrapper).on("keyup","input",function (e) {
                let keyCode = e.keyCode || e.which;
                if ($(this).val() !== ''){
                    if (e.altKey && e.ctrlKey && keyCode === 78) {
                        e.preventDefault();
                        search(that,$(this).val());
                        // Ctrl+Alt+n pressed
                        return false;
                    }
                }

            });
        },
        onType:function (value) {
            let that = this;
            if (!that.currentResults.total){
                search(that,value);
            }

        },
    });
};

Models.accounts_selectize = function(options){
    let default_options = {
        element:".account-head-selectize",
        data:[],
        secondary_accounts:[],
        multiple:false,
        dropDownAnimation:true,
        onChange:function () {

        },
        addOptions:function (options,secondary_accounts,instance,accounts_selection_type) {
            let that = instance;

            let groups = [];
            let option_list = options;
            if (accounts_selection_type === 'secondary_account'){
                option_list = secondary_accounts;
            }

            for (let item_info of option_list){
                let group_name =  "";
                if (accounts_selection_type === 'accounts_head'){
                    group_name += item_info.grand_parent_name+" -> ";
                    group_name +=  item_info.parent_name;
                }
                else{
                    group_name = item_info.parent_name;
                }

                let new_option = {
                    label:item_info.name,
                    name:item_info.name,
                    value:item_info.id,
                    grand_parent_name:group_name,

                };
                that.addOption(new_option);
                groups.push(group_name);

            }



            groups = Models.unique_array(groups);
            for (let group_name of groups){
                that.addOptionGroup(group_name,{
                    value:group_name,
                    label:group_name,
                });
            }
        }
    };
    Object.assign(default_options,options);
    let plugins = {};
    if (default_options.multiple){
        plugins = {
            'remove_button': {
                label: ''
            }
        };
    }

    Models.custom_selectize(default_options.element,{
        optgroupField:"grand_parent_name",
        searchField:["label","grand_parent_name"],
        dropDownAnimation:default_options.dropDownAnimation,
        options:[

        ],
        plugins,
        onInitialize:function () {
            this.custom_options = default_options;
            let that = this;
            let default_account_id = $(that.$input).attr("data-default-value");
            let accounts_selection_type = $(that.$input).attr('data-selection-type');

            default_options.addOptions(default_options.data,default_options.secondary_accounts,that,accounts_selection_type);

            if (default_account_id !== undefined){
                for(let account_id of default_account_id.split(",")){
                    that.addItem(account_id);
                }
            }
        },
        onChange:function(value){
            Models.selectize_height_reinitialized(this);
            default_options.onChange(value,this);
        },
        render: {
            option: function(data, escape) {
                let template = '<div class="option">';
                template += escape(data.name);
                template += '</div>';
                return template;

            },
            item: function(data, escape) {
                let template = '<div class="item">';
                template += "<span class='uk-display-block uk-text-small uk-text-muted'>"+escape(data.grand_parent_name)+"</span>";

                template += escape(data.name);

                template += '</div>';
                return template;
            }
        },
    });
};
Models.get_page_videos = function ($http,$rootScope,call_back) {
    if ($rootScope.page_videos !== undefined){
        call_back($rootScope.page_videos);
    }
    else{
        Models.request_sender($http,"other","get_page_videos",function (data) {
            if (data.data !== undefined){
                call_back(data.data);
                $rootScope.page_videos = data.data;
            }
        })
    }

};
Models.admin_tag_recommend = function($rootScope){
    let profile_tag_types = [];
    for(let key in $rootScope.basic_info.profile_tag_types){
        profile_tag_types.push($rootScope.basic_info.profile_tag_types[key]);
    }

    return profile_tag_types.join(", ");
};

Models.designation_tag_recommend = function($rootScope){
    let profile_tag_types = ["Auditor"];
    for(let key in $rootScope.basic_info.monitoring_positions){
        profile_tag_types.push(key);
    }

    return profile_tag_types.join(", ");
};

Models.inventory_type_tag_recommend = function($rootScope){
    let inventory_types = [];
    for(let key in $rootScope.basic_info.inventory_types){
        inventory_types.push($rootScope.basic_info.inventory_types[key]);
    }

    return inventory_types.join(", ");
};

Models.default_branch_names = function($rootScope){
    return $rootScope.basic_info.default_branch_names || [];
};

Models.template_params = function(){
    return [
        {
            label:"Company name",
            value:"{{company_name}}",
        },
        {
            label:"User name",
            value:"{{user_name}}",
        },
        {
            label:"User type",
            value:"{{user_type}}",
        },
        {
            label:"Mobile",
            value:"{{mobile}}",
        },
        {
            label:"Password",
            value:"{{password}}",
        },

        {
            label:"Total amount",
            value:"{{total_amount}}",
        },
        {
            label:"Amount",
            value:"{{amount}}",
        },

        {
            label:"Due amount",
            value:"{{due_amount}}",
        },
        {
            label:"Issue date",
            value:"{{issue_date}}",
        },




        {
            label:"Status",
            value:"{{status}}",
        },
        {
            label:"Document preview link",
            value:"<a href='{{document_preview_link}}'>Preview</a>",
        },
        {
            label:"Document id",
            value:"{{document_member_id}}",
        },
        {
            label:"Item name",
            value:"{{item_name}}",
        },
        {
            label:"Batch",
            value:"{{batch}}",
        },
        {
            label:"Expire date",
            value:"{{expire_date}}",
        },





    ];
};


Models.get_categories = function ($http,$rootScope,call_back) {
    if($rootScope.categories !== undefined){
        call_back($rootScope.categories);
    }
    else{
        Models.request_sender($http,"get","tags",function (data) {
            if (data.status){
                $rootScope.categories = [
                    {
                        id:"All",
                        tag:"All"
                    }
                ].concat(data.data);

                call_back($rootScope.categories);
            }
        },["'item_category'"])
    }
};

Models.popupWindowCenter = function(url, title,win, w, h) {
    var left = (screen.width/2)-(w/2);
    var top = (screen.height/2)-(h/2);
    return win.open(url, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width='+w+', height='+h+', top='+top+', left='+left);
}

Models.popupWindow = function(url, windowName, win, w, h) {
    // const y = win.top.outerHeight / 2 + win.top.screenY - ( h / 2);
    const x = win.top.outerWidth / 2 + win.top.screenX - ( w / 2);
    // return win.open(url, windowName, `toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=${w}, height=${h}, top=${y}, left=${x}`);
    return win.open(url, windowName, `toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=${w}, left=${x}`);
}

Models.fancy_tree_resource = function(call_back){
    Models.multiple_script_loader([
        "static/app/bower_components/jquery.fancytree/dist/jquery.fancytree-all.min.js",
        "static/app/assets/js/pages/plugins_tree.js",
    ],function () {
        Models.css_load("static/app/assets/skins/jquery-fancytree/ui.fancytree.min.css",function () {
            call_back();
        });
    });
};

Models.dropify_resource = function(call_back){
    Models.multiple_script_loader([
        "static/app/bower_components/dropify/dist/js/dropify.js",
    ],function () {
        Models.css_load("static/app/assets/skins/dropify/css/dropify.css",function () {
            call_back();
        });
    });
};
Models.handlebars_resource = function(call_back){
    Models.multiple_script_loader([
        "static/app/bower_components/handlebars/handlebars.min.js",
        "static/app/assets/js/custom/handlebars_helpers.min.js",
    ],function () {
        call_back();
    });
};

Models.pos_resource = function(call_back){
    Models.css_load('static/app/assets/css/pages/pos.css',function () {
        Models.multiple_script_loader([
            "static/app/assets/js/plugins/js-cookie-master/src/js.cookie.js",
            "static/app/assets/js/plugins/jquery-pos-master/jquery.pos.js",
            "static/app/assets/js/ng-functions/sale-calculation.js",
            "static/app/assets/js/ng-functions/pos.js",
        ],function () {
            Models.handlebars_resource(function () {
                call_back();
            });

        });
    });

};

Models.shopping_cart_resource = function(call_back){
    Models.pos_resource(function () {
        Models.script_load("static/app/assets/js/ng-functions/sale-order.js",function () {
            call_back();
        });
    });
};

Models.sale_order_resource = function(call_back){
    Models.pos_resource(function () {
        Models.script_load("static/app/assets/js/ng-functions/document.js",function () {
            Models.handlebars_resource(function () {
                call_back();
            });
        });
    });
};


Models.document_resource = function(call_back){
    Models.multiple_script_loader([
        "static/app/assets/js/pages/page_documents.js",
    ],function () {
        call_back();
    });
};
Models.auto_suggest_resource = function(call_back){
    Models.multiple_script_loader([
        "static/app/assets/js/plugins/Simple-Inline-Autocomplete-Autosuggest-Plugin-suggest-js/src/jquery.suggest.js",
    ],function () {
        call_back();
    });
};

Models.read_more_resource = function(call_back){
    Models.multiple_script_loader([
        "static/app/assets/js/plugins/Lightweight-jQuery-Read-More-Link-Plugin-Readmore-js/readmore.js",
    ],function () {
        call_back();
    });
};
Models.item_resource = function(call_back){
    Models.script_load("static/app/assets/js/ng-functions/item.js",function () {
        call_back();
    });
};
function initMap(){};
Models.google_map_resource = function(call_back){
    Models.multiple_script_loader([
        "https://maps.googleapis.com/maps/api/js?key=AIzaSyDJGk-cEqo7XnoxCd89S4wsY81LgCzYFEQ&callback=initMap",
        "static/app/assets/js/plugins/map-icons-master/dist/js/map-icons.js",
        "static/app/assets/js/ng-functions/google_map.js",
    ],function () {
        Models.css_load("static/app/assets/js/plugins/map-icons-master/dist/css/map-icons.css",function () {
            Models.css_load("static/app/assets/css/pages/google-map.css",function () {
                call_back();
            });
        });


    });
};

Models.offline_db_init = function($scope,$http,call_back){
    if (Models.offline_connection){
        call_back();
    }
    else{
        Models.script_load("static/app/assets/js/offline.js",function () {
            Models.script_load("static/app/assets/js/ng-functions/offline.js",function () {
                Models.offline_instance.init($scope,$http,function () {
                    call_back();
                })

            });
        });

    }

};

Models.clip_board_resource = function(call_back){
    Models.multiple_script_loader([
        "static/app/assets/js/plugins/clipboard.js-master/dist/clipboard.min.js",
    ],function () {
        call_back();
    });
};

Models.cookie_saver_resource = function(call_back){
    Models.multiple_script_loader([
        "static/app/assets/js/plugins/js-cookie-master/src/js.cookie.js",
        "static/app/assets/js/plugins/jquery-pos-master/jquery.pos.js",
    ],function () {
        call_back();
    });
};



Models.data_table_resource = function(call_back){
    Models.multiple_script_loader([
        "static/app/bower_components/datatables/media/js/jquery.dataTables.min.js",
        "static/app/bower_components/datatables-buttons/js/dataTables.buttons.js",
        "static/app/assets/js/custom/datatables/buttons.uikit.js",
        "static/app/bower_components/datatables-buttons/js/buttons.colVis.js",
        "static/app/bower_components/datatables-buttons/js/buttons.html5.js",
        "static/app/bower_components/datatables-buttons/js/buttons.print.js",
        "static/app/assets/js/custom/datatables/datatables.uikit.min.js",
        "static/app/assets/js/pages/plugins_datatables.js",
    ],function () {
        call_back();

    });


};





/******* if you are avoid offline feature comment out bellow two line*************/
Models.offline_switch = 0;
Models.connection = 1;

/******* if you want to offline feature comment out bellow two line*************/
//
// Models.offline_switch = 1;
// Models.connection = 0;

/******************************************************/