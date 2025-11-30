define([
    'Magento_Ui/js/grid/massactions',
    'jquery',
    'mage/translate',
    'Magento_Ui/js/modal/modal',
    'mage/calendar'
], function (Massactions, $, $t, modal) {
    'use strict';

    return Massactions.extend({
        defaults: {
            template: 'ui/grid/actions',
            actions: []
        },

        /**
         * Default action callback. Sends selections data
         * via POST request.
         *
         * @param {Object} action - Action data.
         * @param {Object} data - Selections data.
         */
        defaultCallback: function (action, data) {
            var itemsType = data.excludeMode ? 'excluded' : 'selected',
                selections = {};

            selections[itemsType] = data[itemsType];

            if (!data.excludeMode) {
                selections.selected = data.selected;
            }

            if (data.params) {
                selections.params = data.params;
            }
            console.log(selections);
            console.log(action);
            if (action.type === 'follow_up') {
                this.showDatePickerModal(action, selections);
            } else {
                
                if (!selections[itemsType].length) {
                    selections[itemsType] = false;
                }

                _.extend(selections, data.params || {});

                utils.submit({
                    url: action.url,
                    data: selections
                });
            }
        },

        /**
         * Show datepicker modal for follow up action
         *
         * @param {Object} action
         * @param {Object} selections
         */
        showDatePickerModal: function (action, selections) {
            var self = this;
            var modalContent = $('<div class="follow-up-modal-content"></div>');
            
            var fieldHtml = '<div class="admin__field admin__field-date">' +
                '<label class="admin__field-label"><span>' + $t('Follow up Date') + '</span></label>' +
                '<div class="admin__field-control">' +
                '<input type="text" ' +
                'id="follow-up-date-input" ' +
                'name="follow_up_date" ' +
                'class="admin__control-text" ' +
                'placeholder="' + $t('Select Date') + '" ' +
                'data-validate="{required:true}" />' +
                '</div>' +
                '</div>';

            modalContent.append(fieldHtml);

            var options = {
                type: 'popup',
                responsive: true,
                innerScroll: true,
                title: $t('Select follow up Date'),
                modalClass: 'follow-up-date-modal',
                buttons: [{
                    text: $t('Cancel'),
                    class: 'action-secondary action-dismiss',
                    click: function () {
                        this.closeModal();
                    }
                }, {
                    text: $t('Apply'),
                    class: 'action-primary action-accept',
                    click: function () {
                        var selectedDate = $('#follow-up-date-input').val();
                        if (selectedDate) {
                            self.submitFollowUpAction(action, selections, selectedDate);
                            this.closeModal();
                        } else {
                            alert({
                                content: $t('Please select a follow up date.')
                            });
                        }
                    }
                }]
            };

            var popup = modal(options, modalContent);
            modalContent.modal('openModal');

            // Initialize datepicker after modal is opened
            require(['jquery', 'mage/calendar'], function ($) {
                setTimeout(function() {
                    $('#follow-up-date-input').calendar({
                        dateFormat: 'yy-mm-dd',
                        showButtonPanel: true,
                        changeMonth: true,
                        changeYear: true,
                        yearRange: '-1:+10',
                        buttonText: $t('Select Date'),
                        showOn: 'both'
                    });
                }, 100);
            });
        },

        /**
         * Submit follow up action with date
         *
         * @param {Object} action
         * @param {Object} selections
         * @param {String} date
         */
        submitFollowUpAction: function (action, selections, date) {
            var data = selections;
            data.follow_up_date = date;
            data.namespace = this.ns;
            console.log(action);
            console.log(selections);
            console.log(date);
            $.ajax({
                url: action.url,
                type: 'POST',
                data: data,
                showLoader: true
            }).done(function (response) {
                location.reload();
            }).fail(function () {
                alert({
                    content: $t('An error occurred while updating records.')
                });
            });
        }
    });
});
