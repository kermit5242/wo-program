training_program_manager = (function(win, $){
    
    return {
        init: function(){
            let ajaxurl       = $('body').data('ajax-url');
            const httpRef       = $('#_wp_http_referer').val();
            const updatables    = $('.data-update');
            let value2update;
            let data2upate;
            $(updatables).change(function (e) {
                let myDataEl = e.target;
                let the_nonce     = $('#_wpnonce').val();
                let isXr = ('sets' === $(e.target).attr('name') || 'reps' === $(e.target).attr('name') || 'comment' === $(e.target).attr('name') );
                value2update = myDataEl.value;
                data2upate = $(myDataEl).attr('name');
                let action;
                let data = {
                        action: (isXr)?'receiveXr':'receiveData',
                        data2upate: data2upate,
                        value2update: value2update,
                        add2programNonce: the_nonce
                    };
                if(isXr) {
                    action = 'receiveXr';
                    data.xrid = $(this).closest('tr').attr('id').replace(/itemline/,'');
                    data.program_action = 'update';
                }
                else {
                    action = 'receiveData';
                }
                jQuery.ajax({ 
                    type: 'post',
                    url: ajaxurl,
                    data: data,
                    success: function(response) {
                        console.log(response);
                    },
                    error: function(error) {
                        console.log('this didnt work.' + error.error);
                    }
                });
            });
            $(updatables).keyup(function (e) {
                if(13 == e.keyCode) {
                    $(e.target).trigger('change');
                }
            });
            const add2programButton = $('.add2program');
            $(add2programButton).click(function (e) {
                const programIcon = $('.wo-program-icon');
                programIcon[0].classList.add('boing');
                const xrid = $(e.target).data('xrid');
                let the_nonce = $(e.target).data('nonce');
                jQuery.ajax({ 
                    type: 'post',
                    url: ajaxurl,
                    data: {
                        action: 'receiveXr',
                        program_action: 'add',
                        xrid:xrid,
                        add2program_nonce: the_nonce
                    },
                    success: function(response) {
                        console.log(response);
                    },
                    error: function(error) {
                        console.log('this didnt work.' + error.message);
                    }
                });
            });
        }
    };
    /*
    var set_program_detail = function (detail_key, detail_value) {
        jQuery.ajax({ 
            type: 'post',
            url: ajaxurl,
            data: {
                action: 'update_program',
                detail_key: detail_key,
                detail_value: detail_value,
                add2program_nonce: the_nonce
            },
            success: function(response) {
                console.log('set_program_detail function succeeded');
            },
            error: function(error) {
                console.log('this didnt work.' + error.message);
            }
        });
    }
    var update_exercise = function(xr_id, total_sets, total_reps, weight, comment, bodypart, the_action) {
        jQuery.ajax({
            type: 'post',
            url: ajaxurl,
            data: {
                action: the_action,
                xr_id : xr_id,
                total_sets: total_sets,
                total_reps: total_reps,
                weight: weight,
                comment: comment,
                bodypart: bodypart,
                add2program_nonce: the_nonce
            },
            success: function(response) {
                if ("display_program" == the_action) {
                    jQuery('#program_tbody').html(response);
                    jQuery('.program_detail').each(function (i, item){
                        jQuery(item).on('blur', function () { // If 'blur' doesn't do the job right - use 'input'
                            var detail_key = jQuery(this).data('detail');
                            var detail_value = this.value;
                            set_program_detail(detail_key, detail_value);
                        });
                    });
                    jQuery('.update_exercise').each(function (i, item) {
                        jQuery(item).on('blur', function () {
                            var xr_id = jQuery(this).data('itemid');
                            var total_sets = jQuery('#total_sets' + xr_id).val();
                            var total_reps = jQuery('#total_reps' + xr_id).val();
                            var weight = jQuery('#weight' + xr_id).val();
                            var comment = jQuery('#comment' + xr_id).val();
                            var bodypart = jQuery(this).parent().data('belogns2bodypart');
                            update_exercise(xr_id, total_sets, total_reps, weight, comment, bodypart, 'update_program_item');
                        })
                    });
                    jQuery('.xr_remove').each(function (i, item) {
                        jQuery(item).click(function() {
                            var item_id = jQuery(this).data('itemid');
                            delete_exercise(item_id);
                        });
                    });
                }
            }
        });
    }
    var delete_exercise = function(item_id) {
        jQuery.ajax({
            type: 'post',
            url: ajaxurl,
            data: {
                action: 'delete_program_item',
                xr_id : item_id,
                add2program_nonce: the_nonce
            },
            success: function(response) {
                var returned_id = response;
                jQuery('#itemline' + response).fadeOut();
            },
            error: function(response) {
                console.log(response);
            }
        });
    }

    
*/
})(window, jQuery);

if (window.addEventListener) {
    window.addEventListener("load", training_program_manager.init, false);
}
else if (window.attachEvent) {
    window.attachEvent("onload", training_program_manager.init);
}
else {
    window.onload = training_program_manager.init;
}
