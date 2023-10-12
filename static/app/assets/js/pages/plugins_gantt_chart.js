// $(function() {
// 	altair_gantt.init();
// });

altair_gantt = {
    init: function(options={}) {
        var $gantt_chart = $('#gantt_chart');
        if($gantt_chart.length) {
            let default_options = {
                data: ganttData, // gantt data
                startDate: '07/24/2018',
                endDate: '11/30/2018',
                // showToday: true, // highlight today
                // startToday: true, // scroll to today
                behavior: {
                    onClick: function (data) {
                        console.log("You clicked on an event: "+"\n", data);
                    },
                    onResize: function (data,a,b) {
                        console.log('You resized an event: '+"\n", data,a,b);
                    },
                    onDrag: function (data) {
                        console.log("You dragged an event: "+"\n", data);
                    }
                }
            };

            Object.assign(default_options,options);
            $gantt_chart.ganttView(default_options);

            $gantt_chart.find('[title]').each(function() {
                $(this).attr('data-uk-tooltip',"{offset:4}");
                if ($(this).data('blockData').comment !== ''){


                    // $(this).append("<span> ("+$(this).data('blockData').comment+")</span>");

                }
            });


            $gantt_chart.find('.ganttview-vtheader-group').each(function() {
                let group_element_id = $(this).find(".ganttview-vtheader-group-name").attr("id");

                let i = 0;
                $(this).find(".ganttview-vtheader-series-row").each(function () {
                    let action_element = $(".ganttview-block-container."+group_element_id).eq(i);
                    let action_data = action_element.find('.ganttview-block').data('blockData');
                    $(this).find(".series-name").after("<span class='putted-content uk-text-small uk-text-muted uk-hidden'>"+action_data.designation+"</span>")
                    $(this).find(".series-name").after("<span class='putted-content uk-hidden'>"+action_data.user_name+"</span>");
                    if (action_data.notes.length){
                        action_element.find('.ganttview-block').append(Models.compiler($(".notes-template").html(),action_data.notes));

                    }
                    // console.log(action_element)
                    // console.log(action_data)
                    i++;
                });

            });


        }
    }
};