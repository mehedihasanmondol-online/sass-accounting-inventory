Models.google_map = {
    latitude:0,
    longitude:0,
    zoom: 17,
    map:null,
    map_container:document.getElementById("map"),
    api_key:'AIzaSyDJGk-cEqo7XnoxCd89S4wsY81LgCzYFEQ',
    get_current_position:function (call_back) {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                Models.google_map.latitude = position.coords.latitude;
                Models.google_map.longitude = position.coords.longitude;
                call_back( position.coords.latitude,position.coords.longitude);

            });
        } else {
            $("#map").html("Geolocation is not supported by this browser.");
        }
    },
    add_marker:function(options){

        let default_options = {
            lat:0,
            lng:0,
            icon:'',
            map_icon_label:null,
            set_center:false
        };
        Object.assign(default_options,options);


        /// if icon found by icon list
        let icon = Models.filter_in_array(this.icons,{name:default_options.icon});
        if (icon){
            Object.assign(default_options,icon);
        }
        if (default_options.set_center){
            this.map.setCenter(default_options);
        }

        return new mapIcons.Marker({
            position: {lat: default_options.lat, lng: default_options.lng},
            map: this.map,
            icon: default_options.icon,
            map_icon_label: default_options.map_icon_label

        });

    },
    init:function (call_back,element=null) {
        let container = element || Models.google_map.map_container;
        $.extend(container,this);


        this.get_current_position(function (la,lo) {
            container.map = new google.maps.Map(container, {
                zoom: container.zoom,
                center: { lat: la, lng: lo },
            });
            call_back(container);

        })
    },
    icons:[
        {
            icon:{
                path: mapIcons.shapes.SQUARE_PIN,
                fillColor: '#1976d2',
                fillOpacity: 1,
                strokeColor: '',
                strokeWeight: 0
            },
            map_icon_label: '<span class="map-icon map-icon-store"></span>',
            name:'store'
        }
    ],
};