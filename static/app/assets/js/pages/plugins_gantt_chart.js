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
            })

        }
    }
};