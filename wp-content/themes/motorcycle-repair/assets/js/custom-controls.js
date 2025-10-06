(function(api) {

    api.sectionConstructor['motorcycle-repair-upsell'] = api.Section.extend({
        attachEvents: function() {},
        isContextuallyActive: function() {
            return true;
        }
    });

})(wp.customize);