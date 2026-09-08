/**
 * Admin JS
 * 
 * @author ilGhera
 * @package wc-restaurant-booking/js
 *
 * @since 1.2.0
 */

var wprbAdminController = function() {

	var self = this;

	self.onLoad = function() {

		self.wprbPagination();
		self.chosen();
		self.tzCheckbox();
		self.addHours();
		self.removeHours();
		self.addclosingPeriod();
		self.removeClosingPeriod();
		self.addRoomTables();
		self.removeRoomTables();
		self.minDateClosingPeriodTo();
		self.autoCompleteFields('internal');
		self.autoCompleteFields('min');
		self.autoCompleteFields('max');
		self.notificationsElement();
		self.widgetColorPicker();
	}

	/**
	 * Tab navigation
	 */
	self.wprbPagination = function() {

		jQuery(function($){

			var contents = $('.wprb-admin')
			var url = window.location.href.split("#")[0];
			var hash = window.location.href.split("#")[1];

			if(hash) {
		        contents.hide();		    
			    $('#' + hash).fadeIn(200);		
		        $('h2#wprb-admin-menu a.nav-tab-active').removeClass("nav-tab-active");
		        $('h2#wprb-admin-menu a').each(function(){
		        	if($(this).data('link') == hash) {
		        		$(this).addClass('nav-tab-active');
		        	}
		        })
		        
		        $('html, body').animate({
		        	scrollTop: 0
		        }, 'slow');
			}

			$("h2#wprb-admin-menu a").click(function () {
		        var $this = $(this);
		        
		        contents.hide();
		        $("#" + $this.data("link")).fadeIn(200);

		        self.chosen(true);
		        self.chosen();

		        $('h2#wprb-admin-menu a.nav-tab-active').removeClass("nav-tab-active");
		        $this.addClass('nav-tab-active');

		        window.location = url + '#' + $this.data('link');

		        $('html, body').scrollTop(0);

		    })

		})
	        	
	}



	/**
	 * Checkboxes
	 */
	self.tzCheckbox = function() {

		jQuery(function($){
			$('input[type=checkbox]').tzCheckbox({labels:['On','Off']});
		});

	}


	/**
	 * Fires Chosen
	 * @param  {bool} destroy method distroy
	 */
	self.chosen = function(destroy = false) {

		jQuery(function($){

			var select = $('.wprb-select');

			if (destroy) {

				$(select).chosen('destroy');

			} else {
			
				$(select).chosen({
			
					disable_search_threshold: 10
					// width: '200px'
				
				});

			}

		})

	}


	/**
	 * Add a new hours element
	 */
	self.addHours = function() {

		jQuery(function($){

			$(document).on('click', '.add-hours-hover', function(){

				var container = $(this).closest('.wprb-hours-container');
				var day 	  = $(container).data('day'); 
				var count     = $('.hours-element', container).length;
				var prev      = $('.wprb-hours-element-' + count, container);
				var next      = count + 1;
				var data      = {
					'action': 'wprb-add-hours',
					'wprb-add-hours-nonce': wprbSettings.addHoursNonce,
					'day': day,
					'number': next
				}

				$.post(ajaxurl, data, function(response){

					$(prev).after(response);

				})

			})

		})

	}

	
	/**
	 * Remove an hour element
	 */
	self.removeHours = function() {

		jQuery(function($){

			$(document).on('click', '.remove-hours-hover', function(){

				var container = $(this).closest('.wprb-hours-container');
				var element   = $(this).closest('.hours-element');

				$(element).remove();

			})

		})

	}


	/**
	 * Auto-complete the bookable fields of every day, copying the values from the firsts setted
	 *
	 * @param  {string} type field type.
	 */
	self.autoCompleteFields = function( type = 'internal' ) {

		jQuery(function($){

			var element;
			var value;

			switch (type) {

			case 'internal':
			element = '#wprb-bookable-seats';

			break;

			case 'min':
				element = '#wprb-min-bookable';

				break;

				case 'max':
				element = '#wprb-max-bookable';

				break;

			}

			$(element + '.mon').on('change', function(){

				value = $(this).val();

				$('.wprb-set-reservations-day').each(function(){

					if( ! $(element, this).val() || 0 == $(element, this).val() ) {

						$(element, this).val(value);

					}

				})

			})

		})

	}


	/**
	 * Add a new closing period
	 */
	self.addclosingPeriod = function() {

		jQuery(function($){

			$(document).on('click', '.add-closing-period-hover', function(){

				var count = $('.closing-period-element').length;
				var prev  = $('.wprb-closing-period-element-' + ( count - 1 ) );
				var next  = count;
				var data  = {
					'action': 'wprb-add-closing-period',
					'wprb-add-closing-period-nonce': wprbSettings.addClosingPeriodNonce,
					'number': next
				}

				$.post(ajaxurl, data, function(response){

					$(prev).after(response);

				})

			})

		})

	}


	/**
	 * Remove a closing period
	 */
	self.removeClosingPeriod = function() {

		jQuery(function($){

			$(document).on('click', '.remove-closing-period-hover', function(){

				var element = $(this).closest('.closing-period-element');

				$(element).remove();

			})

		})

	}


	/**
	 * Set closing period from date to "to" date min value
	 */
	self.minDateClosingPeriodTo = function() {

		jQuery(function($){

			$('#wprb-closing-period-from').on('change', function(){

				$('#wprb-closing-period-to').attr('min', $(this).val());

			})

		})

	}


	/**
	 * Add a new room tables element
	 */
	self.addRoomTables = function() {

		jQuery(function($){

			$(document).on('click', '.add-room-tables-hover', function(){

				var count = $('.room-tables-element').length;
				var prev  = $('.wprb-room-tables-element-' + ( count - 1 ) );
				var next  = count;
				var data  = {
					'action': 'wprb-add-room-tables',
					'wprb-add-room-tables-nonce': wprbSettings.addRoomTablesNonce,
					'number': next
				}

				$.post(ajaxurl, data, function(response){

					$(prev).after(response);

				})

			})

		})

	}


	/**
	 * Remove a room tables element
	 */
	self.removeRoomTables = function() {

		jQuery(function($){

			$(document).on('click', '.remove-room-tables-hover', function(){

				var element = $(this).closest('.room-tables-element');

				$(element).remove();

			})

		})

	}


	/**
	 * Handles the visibility of the notification fields
	 */
	self.notificationsElement = function() {

		jQuery(function($){

			var adminToggle     = $('.wprb-activate-admin-notifications-field .tzCheckBox');
			var userToggle      = $('.wprb-activate-user-notifications-field .tzCheckBox');
			var adminRecipients = $('.wprb-admin-recipients');
			var userFields      = $('.wprb-user-notification-field');

			/*Admin*/
			if ($(adminToggle).hasClass('checked')) {

				adminRecipients.show();

			}

			$(adminToggle).on('click', function(){
				
				if ($(this).hasClass('checked')) {

					adminRecipients.show('slow');

				} else {

					adminRecipients.hide();

				}
			
			})

			/*User*/
			if ($(userToggle).hasClass('checked')) {

				userFields.show();

			}

			$(userToggle).on('click', function(){
				
				if ($(this).hasClass('checked')) {

					userFields.show('slow');

				} else {

					userFields.hide();

				}
			
			})

		})

	}


	/**
	 * Widget colors picker
	 */
	self.widgetColorPicker = function() {

		jQuery(function($){

			if ( typeof $.fn.wpColorPicker === 'function' ) {

				$('.wprb-color-field').wpColorPicker();

			}

		})

	}


}

/**
 * Class starter with onLoad method
 */
jQuery(document).ready(function($) {
	
	var Controller = new wprbAdminController;
	Controller.onLoad();

});
