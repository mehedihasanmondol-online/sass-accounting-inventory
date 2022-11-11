
app.directive("stalks",function () {
    let template  = ""+
        "<ul ng-if=\"stalk.stalk.length>0\">\n" +
        '<li data-info="((stalk))" ng-repeat="stalk in stalk.stalk">'+
        '<div class="tree-user">'+
        '<a class="" href="network/((stalk.user_id))" data-uk-tooltip="{pos:\'right\'}" title="((stalk | user_tooltip))">'+
        '<img src="((stalk.image))">'+
        '<span>((stalk.name))</span>'+
        '</a>'+
        '</div>'+
        '<!-- directive: stalks -->'+
        '</li>'+
        "</ul>\n";
    return {
        restrict : "M",
        replace : true,
        template : template
    };
});

app.directive("subMenus",function () {
    let template  = ''+
        '<ul ng-if="menu.menus.length>0">\n' +
        '<li title="((menu.menu_name))" ng-repeat="menu in menu.menus " >\n' +
        '<a href="((menu.link))">\n' +
        '<span class="menu_title">((menu.menu_name))</span>\n' +
        '</a>\n' +
        '\n' +
        '<!-- directive: sub-menus -->' +
        '</li>\n' +
        '</ul>\n';
    return {
        restrict : "M",
        replace : true,
        template : template
    };
});

app.directive("subTree",function () {
    let template  = ''+
        '<ul ng-if="item.tree.length>0">\n' +
        '<li id="((item.id))" ng-repeat="item in item.tree " >\n' +
        '((item.menu_name))\n' +
        '<!-- directive: sub-tree -->' +
        '</li>\n' +
        '</ul>\n';
    return {
        restrict : "M",
        replace : true,
        template : template
    };
});
app.directive("subPartsTree",function () {
    let template  = ''+
        '<ul ng-if="item.tree.length>0">\n' +
        '<li id="((item.id))" ng-repeat="item in item.tree " >\n' +
        '((item.name))\n' +
        '<!-- directive: sub-parts-tree -->' +
        '</li>\n' +
        '</ul>\n';
    return {
        restrict : "M",
        replace : true,
        template : template
    };
});

app.directive("subCategories",function () {
    let template  = ''+
        '<ul ng-if="category.categories.length>0">\n' +
        '<li id="((category.id))" ng-repeat="category in category.categories " >\n' +
        '((category.name))\n' +
        '<!-- directive: sub-categories -->' +
        '</li>\n' +
        '</ul>\n';
    return {
        restrict : "M",
        replace : true,
        template : template
    };
});
/// sub document source
app.directive("subDocumentSource",function () {
    let template = '<ul class="md-list md-list-addon" data-uk-sortable="{group:\'connected-group\'}">\n' +
        '                        <li id="((source.id))" ng-repeat="source in source.children">\n' +
        '                            <div class="md-list-addon-element sortable-handler" ng-bind-html="source.icon">\n' +
        '\n' +
        '                            </div>\n' +
        '                            <div class="md-list-content">\n' +
        '                                <span class="md-list-heading">((source.name))</span>\n' +
        '                                <span class="uk-text-small uk-text-muted">((source.description))</span>\n' +
        '                            </div>\n' +
        '<!-- directive: sub-document-source -->' +
        '                        </li>\n' +
        '                    </ul>';

    return {
        restrict : "M",
        replace : true,
        template : template
    };
});

//sub account source
app.directive("subAccountSource",function () {
    let template = '<ul class="md-list md-list-addon uk-sortable" data-uk-sortable="{group:\'connected-group\'}">\n' +
        '                        <li id="((source.id))" ng-repeat="source in source.children">\n' +
        '                            <div class="md-list-addon-element sortable-handler" ng-bind-html="source.icon">\n' +
        '\n' +
        '                            </div>\n' +
        '                            <div class="md-list-content">\n' +
        '                                <span class="md-list-heading">((source.name))</span>\n' +
        '                                <span class="uk-text-small uk-text-muted">((source.description))</span>\n' +
        '                            </div>\n' +
        '<!-- directive: sub-account-source -->' +
        '                        </li>\n' +
        '                    </ul>';

    return {
        restrict : "M",
        replace : true,
        template : template
    };
});
