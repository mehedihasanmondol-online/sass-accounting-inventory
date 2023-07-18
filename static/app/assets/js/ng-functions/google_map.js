Models.google_map = {
    latitude:0,
    longitude:0,
    zoom: 18,
    map:null,
    map_container:document.getElementById("map"),
    api_key:'AIzaSyDJGk-cEqo7XnoxCd89S4wsY81LgCzYFEQ',
    get_current_position:function (call_back) {
        let instance = this;
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                call_back( position.coords.latitude,position.coords.longitude);

            });
        } else {
            $("#map").html("Geolocation is not supported by this browser.");
        }
    },
    add_marker:function(options){

        let default_options = {
            data:{},
            lat:0,
            lng:0,
            icon:'',
            title:'',
            map_icon_label:null,
            set_center:false,
            window:null
        };
        Object.assign(default_options,options);



        /// if icon found by icon list
        let icon = Models.filter_in_array(this.icons(),{name:default_options.icon});
        if (icon){
            Object.assign(default_options,icon);
        }

        if (default_options.icon === 'custom'){
            icon = {
                icon:{
                    path: mapIcons.shapes.SQUARE_PIN,
                    fillColor: '#1976d2',
                    fillOpacity: 1,
                    strokeColor: '',
                    strokeWeight: 0
                },
                map_icon_label: '<div class="map-custom-icon"><img class="" src="'+default_options.data.image+'"></div>',
                name:'user'
            };

            Object.assign(default_options,icon);
        }
        if (default_options.set_center){
            this.map.setCenter(default_options);
        }

        let marker =  new mapIcons.Marker({
            position: {lat: default_options.lat, lng: default_options.lng},
            map: this.map,
            icon: default_options.icon,
            data: default_options.data,
            map_icon_label: default_options.map_icon_label,
            title: default_options.title,

        });

        if (default_options.window){
            let map = this.map;
            let infowindow = new google.maps.InfoWindow({
                content: default_options.window,
            });
            marker.addListener("click", () => {
                infowindow.open({
                    anchor: marker,
                    map,
                    shouldFocus: false,
                });
            });


        }
        return marker;

    },
    init:function (call_back,element=null,options={}) {
        Object.assign(this,options);

        let container = element || document.getElementById("map");
        $.extend(container,this);
        container.current_location = null;


        this.get_current_position(function (la,lo) {
            container.latitude = la;
            container.longitude = lo;
            container.map = new google.maps.Map(container, {
                zoom: container.zoom,
                center: { lat: la, lng: lo },
            });
            call_back(container);


            const locationButton = document.createElement("button");

            locationButton.setAttribute('type',"button");
            locationButton.setAttribute('title',"My area");
            locationButton.setAttribute('data-uk-tooltip',"");

            locationButton.innerHTML = "<i class='material-icons'>my_location</i>";
            locationButton.classList.add("custom-map-control-button");
            locationButton.classList.add("my-location");
            container.map.controls[google.maps.ControlPosition.RIGHT_BOTTOM].push(locationButton);
            locationButton.addEventListener("click", (e) => {

                // if (container.current_location){
                //     container.current_location.setMap(null);
                // }
                //
                // container.current_location = container.add_marker({
                //     lat:container.latitude,
                //     lng:container.longitude,
                //     icon:'current_location',
                //     set_center:true
                // });
                container.map.setCenter({lat:container.latitude,lng:container.longitude})
            });



        })
    },
    icons:function () {
        return [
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
            },
            {
                icon:{
                    path: mapIcons.shapes.SQUARE_PIN,
                    fillColor: '#1976d2',
                    fillOpacity: 1,
                    strokeColor: '',
                    strokeWeight: 0
                },
                map_icon_label: '<span class="map-icon map-icon-circle"></span>',
                name:'current_location'
            },
            {
                icon:{
                    path: mapIcons.shapes.SQUARE_PIN,
                    fillColor: '#1976d2',
                    fillOpacity: 1,
                    strokeColor: '',
                    strokeWeight: 0
                },
                map_icon_label: '<span class="map-icon map-icon-male"></span>',
                name:'user'
            },
            {
                icon:{
                    path: mapIcons.shapes.SQUARE_PIN,
                    fillColor: '#1976d2',
                    fillOpacity: 1,
                    strokeColor: '',
                    strokeWeight: 0
                },
                map_icon_label: '<span class="map-icon map-icon-male"></span>',
                name:'sale_representative'
            },

            {
                icon:{
                    path: mapIcons.shapes.SQUARE_PIN,
                    fillColor: '#2196f3',
                    fillOpacity: 1,
                    strokeColor: '',
                    strokeWeight: 0
                },
                map_icon_label: '<span class="map-icon map-icon-shopping-mall"></span>',
                name:'customer'
            },
            {
                icon:{
                    path: mapIcons.shapes.SQUARE_PIN,
                    fillColor: '#ffa000',
                    fillOpacity: 1,
                    strokeColor: '',
                    strokeWeight: 0
                },
                map_icon_label: '<span class="map-icon map-icon-moving-company"></span>',
                name:'vendor'
            },
            {
                icon:{
                    path: mapIcons.shapes.SQUARE_PIN,
                    fillColor: '#ffa000',
                    fillOpacity: 1,
                    strokeColor: '',
                    strokeWeight: 0
                },
                map_icon_label: '<span class="map-icon map-icon-moving-company"></span>',
                name:'supplier'
            },


            {
                icon:{
                    path: mapIcons.shapes.SQUARE_PIN,
                    fillColor: '#7cb342',
                    fillOpacity: 1,
                    strokeColor: '',
                    strokeWeight: 0
                },
                map_icon_label: '<span class="map-icon map-icon-library"></span>',
                name:'distributor'
            },
            {
                icon:{
                    path: mapIcons.shapes.SQUARE_PIN,
                    fillColor: '#e53935',
                    fillOpacity: 1,
                    strokeColor: '',
                    strokeWeight: 0
                },
                map_icon_label: '<span class="map-icon map-icon-atm"></span>',
                name:'admin'
            },
            {
                icon:{
                    path: mapIcons.shapes.SQUARE_PIN,
                    fillColor: '#e53935',
                    fillOpacity: 1,
                    strokeColor: '',
                    strokeWeight: 0
                },
                map_icon_label: '<span class="map-icon map-icon-viewing"></span>',
                name:'auditor'
            },






        ];
    },
};