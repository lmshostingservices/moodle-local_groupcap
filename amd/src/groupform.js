/**
 * Group Membership Limit - Form field injection
 * Injects "Maximum members" field into the group edit form.
 * The field is submitted as part of the normal form POST.
 * The observer picks up the value from POST on group_created / group_updated events.
 *
 * @module local_groupcap/groupform
 */
define(['jquery', 'core/ajax'], function($, Ajax) {

    var injectField = function(currentMax) {
        var form = $('#groupeditform, #mform1');
        if (!form.length) {
            form = $('form[action*="group.php"]');
        }
        if (!form.length) {
            return;
        }

        if ($('#id_groupcap_maxmembers').length) {
            return;
        }

        var fieldHtml =
            '<fieldset class="clearfix" id="id_groupcapheader">' +
            '<legend class="h3 mt-3 mb-3">Group Membership Limit</legend>' +
            '<div class="mb-3 form-group row fitem" id="fitem_id_groupcap_maxmembers">' +
            '<div class="col-md-3 col-form-label d-flex pb-0 pe-md-0 pr-md-0">' +
            '<label class="d-inline word-break" for="id_groupcap_maxmembers">' +
            'Maximum members (0 = unlimited)</label></div>' +
            '<div class="col-md-9 d-flex flex-wrap align-items-start felement" data-fieldtype="text">' +
            '<input type="number" min="0" step="1" class="form-control" name="groupcap_maxmembers" ' +
            'id="id_groupcap_maxmembers" value="' + (parseInt(currentMax, 10) || 0) + '" style="max-width: 10rem;">' +
            '<div class="form-control-feedback invalid-feedback" id="id_error_groupcap_maxmembers"></div>' +
            '</div></div></fieldset>';

        // Place the field just above the Save changes / Cancel buttons.
        var buttons = form.find('#fgroup_id_buttonar');
        if (buttons.length) {
            buttons.first().before(fieldHtml);
        } else {
            form.append(fieldHtml);
        }
    };

    return {
        init: function(groupid) {
            var gid = parseInt(groupid, 10) || 0;

            $(document).ready(function() {
                if (gid > 0) {
                    Ajax.call([{
                        methodname: 'local_groupcap_get_max_members',
                        args: { groupid: gid },
                        done: function(response) {
                            injectField(response.maxmembers || 0);
                        },
                        fail: function() {
                            injectField(0);
                        }
                    }]);
                } else {
                    injectField(0);
                }
            });
        }
    };
});
