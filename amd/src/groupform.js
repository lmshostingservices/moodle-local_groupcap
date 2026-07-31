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
            '<fieldset class="clearfix collapsible" id="id_groupcapheader">' +
            '<legend class="ftoggler">' +
            '<a href="#" class="fheader" role="button" aria-controls="id_groupcapheader" aria-expanded="true">' +
            'Group Membership Limit</a></legend>' +
            '<div class="fcontainer clearfix">' +
            '<div class="form-group row fitem">' +
            '<div class="col-md-3 col-form-label d-flex pb-0 pr-md-0">' +
            '<label class="d-inline word-break" for="id_groupcap_maxmembers">' +
            'Maximum members (0 = unlimited)</label></div>' +
            '<div class="col-md-9 form-inline align-items-start felement" data-fieldtype="text">' +
            '<input type="text" class="form-control" name="groupcap_maxmembers" ' +
            'id="id_groupcap_maxmembers" value="' + currentMax + '" size="10">' +
            '<div class="form-control-feedback invalid-feedback" id="id_error_groupcap_maxmembers"></div>' +
            '</div></div></div></fieldset>';

        var submitBtns = form.find('#fgroup_id_buttonar, .form-group .btn-primary[type="submit"]').closest('.form-group, fieldset');
        if (submitBtns.length) {
            submitBtns.first().before(fieldHtml);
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
