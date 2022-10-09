// Home page
app.register.controller("customer_home",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    $rootScope.document_switch = true;
    $scope.input_text = "";
    $scope.file = "";
    $scope.logged_user_id = "";
    $scope.head_info = {
        box_type:'',
        pair:0,
        title:0,
        time:'',
        peer:'',
    };




    Models.css_load('static/app/assets/css/pages/customer-home.css',function () {
        Models.handlebars_resource(function () {
            Models.script_load("static/app/assets/js/pages/page_chat.js",function () {
                $scope.$applyAsync(function () {
                    Models.get_basic_info($http,$rootScope,function () {
                        $scope.logged_user_id = Models.logged_user_id($rootScope);
                        $scope.peer = '';

                        $scope.support_heads = [];
                        $scope.get_support_heads = function(call_back){
                            if (!$scope.support_heads.length){
                                Models.request_sender($http,"get","default_support_peers",function (response) {
                                    $scope.support_heads = response.data;
                                    call_back($scope.support_heads);
                                });
                            }
                            else{
                                call_back($scope.support_heads);
                            }

                        };




                        //requirement for document list
                        $scope.other = {
                            data:{}
                        };

                        $scope.query_data = {

                        };

                        if (Models.logged_user_type($rootScope) !== 'customer'){
                            $scope.query_data.support = true;
                        }
                        $scope.collection_name = "customer_conversation";
                        $scope.limit = 50;
                        $scope.skip = 0;
                        $scope.rows = [];
                        $scope.total = 0;
                        $scope.next_load = 1;

                        // initiate common function
                        $scope.load_data = function(call_back=function () {},loading=true){
                            let keyword_input = $(".chat-head-filtering:visible");
                            if(keyword_input.length){
                                $scope.query_data.search_keyword = keyword_input.val();
                            }
                            Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                                call_back(data);
                            },function () {},loading);

                        };
                        $scope.document_list_maker = function(call_back=function () {},loading=true){
                            $scope.total = 0;
                            $scope.skip = 0;
                            $scope.rows = [];
                            $scope.next_load = 1;
                            $scope.load_data(function (data) {
                                call_back(data);
                            },loading);
                        };

                        $scope.default_actions = function(){
                            altair_chat.change_colors();
                            altair_md.card_single();

                            altair_md.list_outside(function () {
                                if ($scope.rows.length){
                                    $scope.load_data(function () {

                                    });
                                }
                            });

                            altair_secondary_sidebar.init();
                            $sidebar_secondary_toggle.attr("sidebar-active",true);

                        };


                        $scope.document_list_maker(function (data) {
                            if (Models.logged_user_type($rootScope) === "customer"){
                                $scope.get_support_heads(function () {
                                    $scope.support_heads.forEach(function (item) {
                                        $scope.rows.splice(0, 0, item);

                                    });
                                    $timeout(function () {
                                        $scope.chat.init();
                                    });
                                });

                            }
                            else{
                                $scope.chat.init();
                            }


                        });

                        $scope.keyword = "";




                        let $chatbox_wrapper = $('.chat_box_wrapper');
                        let $chatbox_content = $chatbox_wrapper.find('.chatbox_content');

                        $scope.chat = {
                            new_message_interval:null,
                            chat_head_interval:null,
                            time_ago_interval:null,
                            message_seen_interval:null,
                            new_message_load_on:function(){
                                this.new_message_interval = setInterval(function () {
                                    $scope.chat.get_last_message($scope.chat.get_last_message_id());
                                },3000);

                                Models.intervals.push({
                                    key:"customer_support_message",
                                    id:this.new_message_interval
                                });

                            },
                            new_message_load_off:function(){
                                clearInterval(this.new_message_interval);
                            },
                            message_seen_load_on:function(){
                                this.message_seen_interval = setInterval(function () {
                                    if ($scope.chat.get_last_message_element().closest(".chat_message_wrapper").hasClass('own')){
                                        $scope.chat.check_message_seen($scope.chat.get_last_message_id(),function () {

                                            $(".chat_message_seen").empty();
                                            let template = $("#seen_template").html() || "";
                                            $scope.chat.get_last_message_element().find(".chat_message_seen").html(Models.compiler(template,{}));
                                            $scope.chat.message_seen_load_off();
                                        });
                                    }

                                },3000);

                                Models.intervals.push({
                                    key:"customer_support_message_seen",
                                    id:this.message_seen_interval
                                });

                            },
                            message_seen_load_off:function(){
                                clearInterval(this.message_seen_interval);
                            },

                            chat_head_load_on:function(){
                                this.chat_head_interval = setInterval(function () {
                                    $scope.chat.check_new_messages(function () {

                                        $scope.document_list_maker(function () {
                                            if (Models.logged_user_type($rootScope) === "customer"){
                                                $scope.get_support_heads(function () {
                                                    $scope.support_heads.forEach(function (item) {
                                                        $scope.rows.splice(0, 0, item);
                                                    });
                                                });

                                            }
                                        },false);
                                    });
                                },3000);

                                Models.intervals.push({
                                    key:"chat_head_loader",
                                    id:this.chat_head_interval
                                });

                            },
                            chat_head_load_off:function(){
                                clearInterval(this.chat_head_interval);
                            },

                            time_ago_load_on:function(){
                                this.time_ago_interval = setInterval(function () {
                                    $(".chat_message_time:visible").each(function () {
                                        let timestamp = $(this).attr("data-time-stamp");
                                        $(this).text(moment(timestamp).fromNow());
                                    });
                                },60000);

                                Models.intervals.push({
                                    key:"customer_support_time_ago_message",
                                    id:this.time_ago_interval
                                });

                            },
                            time_ago_load_off:function(){
                                clearInterval(this.time_ago_interval);
                            },
                            
                            get_last_message_element:function(){
                                return $chatbox_content.children('.chat_message_wrapper:last-child').children('ul').find("li:last-child");
                            },
                            get_last_message_id:function(){
                                return this.get_last_message_element().attr("data-id") || 0;
                            },

                            check_new_messages:function(call_back=function () {}){
                                Models.request_sender($http,"get","check_new_messages",function (response) {
                                    if (response.status){
                                        if (response.data.length){
                                            call_back();
                                        }
                                    }
                                },["'"+$scope.logged_user_id+"'"],{
                                    data:{
                                        current_peer_id:$scope.head_info.peer,
                                        current_title:$scope.head_info.title
                                    }
                                },null,false);
                            },
                            check_message_seen:function(id,call_back=function () {}){
                                Models.request_sender($http,"get","check_message_seen",function (response) {
                                    if (response.status){
                                        if (Number(response.data)){
                                            call_back();
                                        }
                                    }
                                },["'"+id+"'"],{},null,false);
                            },

                            read_file:function() {
                                let input = document.getElementById('message_image');
                                if (input.files && input.files[0]) {
                                    var reader = new FileReader();

                                    reader.onload = function (e) {
                                        $scope.file = e.target.result;
                                        $scope.chat.send_message();

                                    };

                                    reader.readAsDataURL(input.files[0]);
                                }
                            },

                            send_message:function () {
                                if($scope.input_text !== '' || $scope.file !== '' ) {


                                    this.append_new_message();
                                    let last_message_element = this.get_last_message_element();
                                    Models.request_sender($http,"post","add_customer_conversation_message",function (response) {
                                        if (response.status){
                                            $scope.input_text = "";
                                            $scope.file = "";
                                            document.getElementById('message_image').value = '';
                                            if (response.file !== ''){
                                                last_message_element.find("div[data-uk-lightbox]").attr('href',response.file);
                                            }
                                            last_message_element.attr('data-id',response.id);
                                            $scope.chat.message_seen_load_on();



                                        }
                                    },[],{
                                        form_name:".chat_submit_box",
                                        data:{
                                            message:$scope.input_text,
                                            sender:$scope.logged_user_id,
                                            receiver:$scope.head_info.peer,
                                            title:$scope.head_info.title || "Support",
                                            message_category:'support'
                                        }
                                    });

                                }
                            },
                            get_last_message:function(last_id=0,callback=function () {}){
                                let that = this;
                                Models.request_sender($http,"get","get_customer_last_chat",function (response) {
                                    if (response.status){
                                        if (response.data.length){
                                            that.append_new_message(response.data);
                                        }
                                        callback(response);
                                    }

                                },[],{
                                    data:{
                                        peer:$scope.head_info.peer,
                                        title:$scope.head_info.title || "Support",
                                        last_id:last_id,
                                    }
                                },null,false);
                            },
                            append_new_message:function (conversation_context = []) {
                                let $chatbox = $chatbox_wrapper,
                                    conversation_template = Handlebars.compile($("#chatbox_conversation").html()),
                                    messages_template = Handlebars.compile($("#chatbox_messages").html());

                                let context = {
                                    conversation: [
                                        {
                                            own: true,
                                            messages: [
                                                {
                                                    time:"just now",
                                                    timestamp:moment().format("YYYY-MM-DD HH:mm:ss"),
                                                    text: $scope.input_text,
                                                    id: Number($scope.chat.get_last_message_id()) + 1,
                                                    file:$scope.file
                                                }
                                            ],
                                            avatar:Models.logged_user($rootScope).image
                                        }
                                    ]
                                };


                                if (conversation_context.length) {
                                    context.conversation = conversation_context;
                                    for (let item of context.conversation){
                                        for (let message_item of item.messages){
                                            message_item.time = moment(message_item.timestamp).fromNow();
                                        }
                                    }
                                }
                                $(".initial-message").remove();


                                if (context.conversation.length){
                                    let conversation = conversation_template(context),
                                        messages = messages_template(context.conversation[0]);


                                    if(!$chatbox_content.children('.chat_message_wrapper:last-child').hasClass('own')) {

                                        if (!context.conversation[0].own && $chatbox_content.children('.chat_message_wrapper:last-child').length ){
                                            $chatbox_content.children('.chat_message_wrapper:last-child').children('ul').append(messages);
                                        }
                                        else{
                                            $chatbox_content.append(conversation);
                                        }

                                    }
                                    else {
                                        if (context.conversation[0].own  && $chatbox_content.children('.chat_message_wrapper:last-child').length){
                                            $chatbox_content.children('.chat_message_wrapper:last-child').children('ul').append(messages);
                                        }
                                        else{
                                            $chatbox_content.append(conversation);
                                        }

                                    }
                                }

                                $chatbox_content.scrollTop($chatbox_content[0].scrollHeight);



                                ///seen status send
                                let seen_ids = [];
                                for (let conversation of context.conversation) {
                                    if (!conversation.own){
                                        for (let message of conversation.messages){
                                            seen_ids.push(message.id);
                                        }
                                    }
                                }

                                Models.request_sender($http,"update","seen_status_update",function (response) {
                                    if (!response.status){
                                        Models.notify("Seen status update failed");
                                    }
                                },["'"+seen_ids+"'"],{},null,false);




                            },
                            open_chat_head:function (index) {
                                let head_info = $scope.rows[index];
                                $scope.head_info = head_info;

                                $(".chat_user_list li").removeClass("md-list-item-active");
                                $(".chat_user_list:visible li").eq(index).addClass("md-list-item-active");

                                let current_pair = Number(head_info.pair);

                                $(".chatbox_content").empty();
                                this.new_message_load_off();
                                this.message_seen_load_off();
                                head_info.pair = 1;
                                head_info.new_messages = 0;
                                this.get_last_message(0,function (response) {

                                    if (!response.data.length){
                                        let template = $("#initial_message").html() || "";
                                        $(".chatbox_content").html(Models.compiler(template,{}));
                                    }


                                    if (!response.data.length && !current_pair){
                                        Models.request_sender($http,"post","create_new_pair",function (response) {
                                            if (!response.status){
                                                head_info.pair = 0;
                                                Models.notify("Pair create failed");
                                            }
                                        },[],{
                                            data:{
                                                peer:$scope.head_info.peer,
                                                title:$scope.head_info.title || "Support"
                                            }
                                        },null,false);
                                    }
                                    $scope.chat.new_message_load_on();
                                    $scope.chat.message_seen_load_on();
                                });


                            },
                            init:function () {
                                if ($scope.rows.length){
                                    $("#chat_user_list li:first-child").click();
                                }
                                else{
                                    let empty_template = $("#empty_message").html() || '';
                                    $(".chatbox_content").html(Models.compiler(empty_template,{}));

                                }
                                this.time_ago_load_on();
                                this.chat_head_load_on();
                                document.getElementById('message_image').onchange = function () {
                                    $scope.chat.read_file();
                                }
                                $(".customer-conversation .md-list-outside-wrapper").mouseenter(function () {
                                    $scope.chat.chat_head_load_off();
                                });
                                $(".customer-conversation .md-list-outside-wrapper").mouseleave(function () {
                                    $scope.chat.chat_head_load_on();
                                });

                                $timeout(function () {
                                    $scope.default_actions();
                                });

                                let search_field = Models.search_field_init(".chat-head-filtering");
                                search_field.init({
                                    onAfter:function () {
                                        $scope.document_list_maker(function () {
                                            if (Models.logged_user_type($rootScope) === "customer"){
                                                $scope.get_support_heads(function () {
                                                    $scope.support_heads.forEach(function (item) {
                                                        $scope.rows.splice(0, 0, item);
                                                    });
                                                });

                                            }

                                        });
                                    },
                                    delay:700
                                });


                            }
                        };




                    });
                });
            });
        });

    });






}]);
