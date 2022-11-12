Models.image_size_by_block = function(block_number){
    let sizes = {
        "1":"over_long",
        "2":"rectangular",
        "3":"rectangular",
        "4":"square",
        "5":"square",
        "6":"square",
    };
    let type = sizes[block_number.toString()];
    return image_size = Models.get_upload_image_size(type);

};
Models.image_type_by_block = function(block_number){
    let result = null;
    let sizes = {
        "1":"over_long",
        "2":"rectangular",
        "3":"rectangular",
        "4":"square",
        "5":"square",
        "6":"square",
    };
    let type = sizes[block_number.toString()];
    if (type !== undefined){
        result = type;
    }
    return result;

};

Models.image_size_ratio = function(){
    let types = {
        over_long: {
            width: 2000,
            ratio: {
                width: 1,
                height: .2
            }
        },
        long: {
            width: 1220,
            ratio: {
                width: 1,
                height: .3
            }
        },

        semi_long: {
            width: 960,
            ratio: {
                width: 1,
                height: .4
            }
        },
        rectangular: {
            width: 960,
            ratio: {
                width: 1,
                height: .5
            }
        },
        mini_rectangular: {
            width: 300,
            ratio: {
                width: 1,
                height: .4
            }
        },

        rectangular_plus: {
            width: 960,
            ratio: {
                width: 1,
                height: .6
            }
        },

        square: {
            width: 768,
            ratio: {
                width: 1,
                height: 1
            }
        },
    };
    return types;

};
Models.get_upload_image_size = function(type){
    let result = {
        width:0,
        height:0
    };
    let size_types = Models.image_size_ratio();
    let size_type = size_types[type];
    if (size_type !== undefined){
        let width = size_type.width * size_type.ratio.width;
        let height = width * size_type.ratio.height;
        result.width = Math.round(width);
        result.height = Math.round(height);
    }

    return result;

};

Models.image_size_adjustment = function(){
    let image_size_ratio = Models.image_size_ratio();
    $(".image-by-size[data-image-type]").each(function () {
        let $this = $(this);
        let image_type = $this.attr("data-image-type");
        if (image_type !== undefined && image_type !== ""){
            let ratio_info = image_size_ratio[image_type];
            if (ratio_info !== undefined){
                let elem_width = $this.width();
                let width = elem_width * ratio_info.ratio.width;
                let height = Math.round(width * ratio_info.ratio.height);
                $this.height(height);
            }
        }
    });
    return true;
};
