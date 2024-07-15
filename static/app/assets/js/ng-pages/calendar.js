// calender
app.register.controller("calendar",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.event_selectize = function(default_value=null){
        Models.custom_selectize(".event-selectize",{
            onInitialize:function () {
                let instance = this;
                let event_types = Models.basic_info_by_key('event_types',$rootScope) || [];
                for (let item of event_types){
                    let new_object = {};
                    new_object.label = item.name;
                    new_object.value = item.label;
                    new_object.color = item.color;
                    if (item.calendar){
                        instance.addOption(new_object);
                    }


                }
                if (default_value){
                    instance.setValue(default_value);
                }
            }
        });
    };
    Models.calendar_init = function ($rootScope,$http) {
        let calender = {
            script_load:function (call_back) {
                Models.css_load("static/app/bower_components/fullcalendar/dist/fullcalendar.min.css",function () {
                    Models.script_load("static/app/bower_components/fullcalendar/dist/fullcalendar.min.js",function () {
                        call_back();
                    });
                });
            },
            init:function (options) {
                let default_options = {
                    element:".calendar",
                    type:"default",
                    source_id:"",
                    absent:false,
                    institute_id:"",
                    header: {
                        left: 'title today',
                        center: '',
                        right: 'month prev,next'
                    },
                    buttonIcons: {
                        prev: 'md-left-single-arrow',
                        next: 'md-right-single-arrow',
                        prevYear: 'md-left-double-arrow',
                        nextYear: 'md-right-double-arrow'
                    },
                    buttonText: {
                        today: ' ',
                        month: ' ',
                        week: ' ',
                        day: ' '
                    },
                    longPressDelay: 0,
                    contentHeight:'auto',
                    aspectRatio: 2.1,
                    defaultDate: moment(),
                    selectable: true,
                    selectHelper: true,
                    eventLimit: true,
                    editable:false,
                    calender_editable:true,
                    timeFormat: '(HH)(:mm)',
                    events: [


                    ],
                    layoutButton:0
                };

                this.script_load(function () {
                    Object.assign(default_options,options);
                    // assign  calendar
                    let $calendar_selectable = $(default_options.element),
                        calendarColorsWrapper = $('<div id="calendar_colors_wrapper"></div>');

                    let calendarColorPicker = altair_helpers.color_picker(calendarColorsWrapper).prop('outerHTML');

                    if($calendar_selectable.length) {
                        let institute_id = default_options.institute_id;
                        let absent = default_options.absent;
                        let event_type_template = $(".event-type-template").html();
                        let scheduled_checkbox_template = $(".scheduled-checkbox-template").html();
                        Object.assign(default_options,{
                            select: function(start, end) {

                                if (default_options.calender_editable){
                                    UIkit.modal.prompt('' +
                                        '<h3 class="heading_b uk-margin-bottom">New Event</h3><div class="uk-margin-medium-bottom" id="calendar_colors">' +
                                        '</div>' +
                                        ''+event_type_template +
                                        'Event Title:',
                                        '',
                                        function(newvalue){
                                            let event_selectize = $(".event-selectize").get(0).selectize;
                                            let event_type = event_selectize.getValue();

                                            if($.trim( newvalue ) !== '') {
                                                let other_option = {
                                                    data:{
                                                        title:newvalue,
                                                        start_time:moment(start).format('YYYY-MM-DD HH:mm'),
                                                        end_time:moment(end).subtract(1, 'days').format('YYYY-MM-DD HH:mm'),
                                                        event_type:event_type,
                                                        type:default_options.type,
                                                        source_id: default_options.source_id,
                                                        schedule: $("[name='schedule']").prop("checked") ? 1 : 0,
                                                    }
                                                };

                                                // console.log(other_option);
                                                Models.request_sender($http,"post","add_calendar_event",function (response) {
                                                    if (response.status){
                                                        response.data.end = moment(response.data.end).add(1, 'days').format('YYYY-MM-DD HH:mm:ss');
                                                        $calendar_selectable.fullCalendar('renderEvent', response.data, true); // stick? = true
                                                        $calendar_selectable.fullCalendar('unselect');

                                                    }
                                                    else{
                                                        Models.notify("Failed");
                                                    }

                                                },[],other_option);

                                            }
                                        }, {
                                            labels: {
                                                Ok: 'Add Event'
                                            }
                                        },function (modal) {
                                            $(modal.dialog).find(".uk-modal-footer").before(Models.compiler(scheduled_checkbox_template,{
                                                scheduled:1
                                            }));
                                            Models.init_requirement();

                                            $scope.event_selectize();

                                        });
                                }

                            },
                            eventAfterRender:function (event,element) {
                                if (default_options.calender_editable){
                                    /// if the calendar owner is institute then global event not editable

                                    let delete_permission = false;



                                    // if (event.type === "institute" && event.source_id === Models.logged_branch_id($rootScope)){
                                    //     delete_permission = true;
                                    // }
                                    // else if (event.type === "admin" || event.type === "default"){
                                    //     delete_permission = true;
                                    // }


                                    // if (event.type !== $scope.calendar_type){
                                    //     delete_permission = false;
                                    // }



                                    if ( (Models.logged_user_type($rootScope) === 'admin' || Models.logged_user_type($rootScope) === 'system_designer') && event.type === $scope.calendar_type && event.event_type === 'holiday') {
                                        let customize_template = $(".event-customize-template").html();
                                        let content = $(element).find(".fc-content");
                                        content.append(customize_template);
                                        $(element).attr("data-uk-tooltip","").attr("title","Double click for edit");

                                    }

                                }

                                $(element).find(".fc-content").prepend(Models.compiler($(".event-signal-template").html() || '',event));

                            },
                            viewRender:function (view) {
                                // delete before rendered events
                                let before_events = $calendar_selectable.fullCalendar('clientEvents');
                                for (let event of before_events){
                                    $calendar_selectable.fullCalendar('removeEvents', event.id);
                                }
                                // new rendered
                                let start_date = moment(view.start).format('YYYY-MM-DD');
                                let end_date = moment(view.end).subtract(1, 'days').format('YYYY-MM-DD');


                                Models.request_sender($http,"get","calendar_events",function (response) {
                                    if (response.status){
                                        response.data.forEach(function (eventData) {
                                            eventData.end = moment(eventData.end).add(1, 'days').format('YYYY-MM-DD HH:mm:ss');
                                            $calendar_selectable.fullCalendar('renderEvent', eventData, true); // stick? = true
                                            $calendar_selectable.fullCalendar('unselect');
                                        });

                                    }

                                },["'"+default_options.type+"'","'"+default_options.source_id+"'","'"+start_date+"'","'"+end_date+"'",1]);


                                // if (!default_options.calender_editable){
                                if (!default_options.layoutButton){
                                    $(".fc-month-button").addClass("uk-hidden");
                                }


                            },

                            // eventDrop:function (info,more,sdfd) {
                            //
                            // }
                        });

                        let cal = $calendar_selectable.fullCalendar(default_options);

                        if (default_options.calender_editable){
                            cal.on("click",".fc-more",function () {
                                let popover = $(".fc-popover");
                                popover.find(".fc-event").each(function () {
                                    let element = this;
                                    let event = $(element).data().fcSeg.event;
                                    /// if the calendar owner is institute then global event not editable

                                    if (Models.logged_user_type($rootScope) === 'admin' || Models.logged_user_type($rootScope) === 'system_designer') {
                                        if (event.event_type === "holiday"){
                                            let customize_template = $(".event-customize-template").html();
                                            let content = $(element).find(".fc-content");
                                            content.append(customize_template);
                                            $(element).attr("data-uk-tooltip", "").attr("title", "Double click for edit");

                                        }

                                    }
                                });

                            });
                            cal.on("dblclick",".fc-event",function () {
                                let element = $(this);
                                let data = element.data().fcSeg;

                                let calendar_event_info = data.event;
                                let edit_permission = false;
                                if ( (Models.logged_user_type($rootScope) === 'admin' || Models.logged_user_type($rootScope) === 'system_designer') && calendar_event_info.type === $scope.calendar_type) {
                                   edit_permission = true;
                                }


                                /// if the calendar owner is institute then global event not editable
                                if (calendar_event_info.event_type === "holiday" && edit_permission) {
                                    UIkit.modal.prompt('' +
                                        '<h3 class="heading_b uk-margin-bottom">Update Event</h3><div class="uk-margin-medium-bottom" id="calendar_colors">' +
                                        '</div>' +
                                        '' + event_type_template +
                                        'Event Title:',
                                        '', function (newvalue) {
                                            let event_selectize = $(".event-selectize").get(0).selectize;
                                            let event_type = event_selectize.getValue();

                                            if ($.trim(newvalue) !== '') {

                                                let other_option = {
                                                    data: {
                                                        title: newvalue,
                                                        start_time: calendar_event_info.start_time,
                                                        end_time: calendar_event_info.end_time,
                                                        event_type: event_type,
                                                        type: default_options.type,
                                                        source_id: calendar_event_info.source_id,
                                                        edit: true,
                                                        id: calendar_event_info.id,
                                                        schedule: $("[name='schedule']").prop("checked") ? 1 : 0,
                                                    }
                                                };

                                                Models.request_sender($http, "update", "edit_calendar_event", function (response) {
                                                    if (response.status) {
                                                        let eventData = calendar_event_info;
                                                        eventData.title = newvalue;
                                                        eventData.event_type = event_type;
                                                        eventData.scheduled = $("[name='schedule']").prop("checked") ? 1 : 0;

                                                        $calendar_selectable.fullCalendar('updateEvent', eventData);
                                                        $calendar_selectable.fullCalendar('unselect');

                                                    } else {
                                                        Models.notify("Failed");
                                                    }

                                                }, [], other_option);

                                            }
                                        }, {
                                            labels: {
                                                Ok: 'Update Event'
                                            }
                                        }, function (modal) {
                                            $scope.event_selectize(calendar_event_info.event_type);

                                            $(modal.dialog).find("p input").val(calendar_event_info.title);

                                            $(modal.dialog).find(".uk-modal-footer").before(Models.compiler(scheduled_checkbox_template,{
                                                scheduled:calendar_event_info.scheduled
                                            }));
                                            Models.init_requirement();


                                        });
                                }

                            });
                            cal.on("click",".event-delete",function () {

                                let event_id = $(this).closest(".fc-event").data().fcSeg.event.id;
                                let calendar_event_info = $(this).closest(".fc-event").data().fcSeg.event;

                                Models.confirm(function () {
                                    Models.request_sender($http,"other","deleter",function (data) {
                                        if (data.status){
                                            $calendar_selectable.fullCalendar('removeEvents', calendar_event_info.id);
                                            $calendar_selectable.fullCalendar('unselect');
                                        }
                                        else{
                                            Models.notify("Delete failed");
                                        }
                                    },["'calendar'","'"+event_id+"'"]);

                                });


                            });
                        }

                    }

                });
                return default_options;

            }

        };
        return calender;
    };

    Models.handlebars_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {

                $scope.calendar_type = $routeParams.type || null;
                $scope.source_id = $routeParams.source_id || null;
                $scope.calendar_editable = false;
                if ($rootScope.logged_user_type === "admin" || $rootScope.logged_user_type === "system_designer")
                {
                    if (!$scope.source_id){
                        $scope.source_id = 0;
                    }

                    if (!$scope.calendar_type){
                        $scope.calendar_type = 'default';
                    }


                }


                $scope.page_title = Models.readable_text($scope.calendar_type +" calendar");
                if ($scope.calendar_type === 'institute'){
                    $scope.page_title = "Calendar";

                }
                if (Models.logged_user_type($rootScope) === 'admin' || Models.logged_user_type($rootScope) === 'system_designer') {
                    $scope.calendar_editable = true;
                }
                else if ($scope.calendar_type === "institute"){
                    $scope.calendar_editable = true;
                }

                if ($scope.calendar_type === "institute"){
                    $scope.calendar_editable = true;
                    Models.request_sender($http,"get","branch_info",function (institute_data) {
                        $scope.page_title += " of "+institute_data.name;
                    },["'"+$scope.source_id+"'"]);
                }








                let calender = Models.calendar_init($rootScope,$http);
                let options = {
                    type:$scope.calendar_type,
                    source_id:$scope.source_id,
                    calender_editable:$scope.calendar_editable
                };


                calender.init(options);

                $scope.institute_id = $routeParams.institute_id || null;


                if ($scope.source_id && Models.id_type_name($scope.source_id,$rootScope) === "institute"){
                    $scope.institute_id = $scope.source_id;
                }






            });
        });
    });




}]);
