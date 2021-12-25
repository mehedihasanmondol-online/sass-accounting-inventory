// Home page
app.register.controller("customer_home",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    $rootScope.document_switch = true;
    $scope.input_text = "";
    $scope.logged_user_id = "";
    $scope.chat_heading = "";
    $scope.peer = "";
    Models.css_load('static/app/assets/css/pages/customer-home.css',function () {
        Models.script_load("static/app/assets/js/pages/page_chat.js",function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {
                    $scope.logged_user_id = Models.logged_user_id($rootScope);
                    $scope.peer = '';
                    altair_chat.copy_user_list();
                    altair_chat.change_colors();
                    altair_md.card_single();


                    altair_secondary_sidebar.init();
                    $sidebar_secondary_toggle.attr("sidebar-active",true);


                    //requirement for document list
                    $scope.other = {
                        data:{}
                    };

                    $scope.query_data = {

                    };
                    $scope.collection_name = "customer_conversation";
                    $scope.limit = 50;
                    $scope.skip = 0;
                    $scope.rows = [];
                    $scope.total = 0;
                    $scope.next_load = 1;

                    // initiate common function
                    $scope.load_data = function(call_back=function () {}){
                        let keyword_input = $("#invoice-filtering");
                        if(keyword_input.length){
                            $scope.query_data.search_keyword = keyword_input.val();
                        }
                        Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                            call_back(data);
                        });

                    };
                    $scope.document_list_maker = function(call_back=function () {}){
                        $scope.total = 0;
                        $scope.skip = 0;
                        $scope.rows = [];
                        $scope.next_load = 1;
                        $scope.load_data(function (data) {
                            call_back(data);
                        })
                    };

                    altair_md.list_outside(function () {
                        if ($scope.rows.length){
                            $scope.load_data(function () {

                            })
                        }
                    });
                    $scope.document_list_maker(function (data) {

                        $scope.chat.init();
                    });


                    let $chatbox_wrapper = $('.chat_box_wrapper');

                    $scope.chat = {
                        send_message:function () {
                            if($scope.input_text !== '') {
                                this.append_new_message();
                                Models.request_sender($http,"post","add_customer_conversation_message",function (response) {
                                    if (response.status){

                                        $scope.input_text = "";
                                    }
                                },[],{
                                    data:{
                                        message:$scope.input_text,
                                        sender:$scope.logged_user_id,
                                        receiver:$scope.peer,
                                        message_category:'support'
                                    }
                                });
                            }
                        },
                        get_last_message:function(){
                            let that = this;
                            Models.request_sender($http,"get","get_customer_last_chat",function (response) {
                               if (response.status){
                                   if (response.data.length){
                                       that.append_new_message(response.data);
                                   }

                               }
                               console.log(response)
                            },[],{
                                data:{
                                    sender:$scope.peer,
                                    receiver:$scope.logged_user_id
                                }
                            });
                        },
                        append_new_message:function (conversation_context = []) {
                            var $chatbox = $chatbox_wrapper,
                                $chatbox_content = $chatbox.find('.chatbox_content'),
                                conversation_template = Handlebars.compile($("#chatbox_conversation").html()),
                                messages_template = Handlebars.compile($("#chatbox_messages").html());

                            var context = {
                                conversation: [
                                    {
                                        own: true,
                                        messages: [
                                            {
                                                time:"just now",
                                                text: $scope.input_text
                                            }
                                        ],
                                        avatar:Models.logged_user($rootScope).image
                                    }
                                ]
                            };

                            if (conversation_context.length) {
                                context.conversation = conversation_context;
                            }


                            var conversation = conversation_template(context),
                                messages = messages_template(context.conversation[0]);

                            if(!$chatbox_content.children('.chat_message_wrapper:last-child').hasClass('own')) {
                                $chatbox_content.append(conversation);
                            } else {
                                $chatbox_content.children('.chat_message_wrapper:last-child').children('ul').append(messages);
                            }



                            $chatbox_content.scrollTop($chatbox_content[0].scrollHeight);

                        },
                        open_chat_head:function (peer,chat_heading) {
                            $scope.peer = peer;
                            $scope.chat_heading = chat_heading;
                            this.get_last_message();
                        },
                        init:function () {
                            if ($scope.rows.length){
                                $("#chat_user_list li:first-child").click();
                            }
                            else{
                                let empty_template = $("#empty_message").html() || '';
                                $(".chatbox_content").html(Models.compiler(empty_template,{}));

                            }
                        }
                    };



                });
            });
        });
    });






}]);
