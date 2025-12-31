
    $(document).ready(function() {
        
        function shift_updated(shift_time) {
           // alert(shift_time);
        }
        
/* Hide show initial form */
$('#initial_summarysheet_data_block_toggle').click(function() {
    if($('#initial_summarysheet_data_block_toggle').html() == "Hide") {
        $('#initial_summarysheet_data_block_toggle').html("Show");
        $('#initial_summarysheet_data_block').hide();
    } else {
        $('#initial_summarysheet_data_block_toggle').html("Hide");
        $('#initial_summarysheet_data_block').show();
    }
});
      $('#main_end_date').datepicker({
dateFormat: 'd-M-yy',
autoclose: true ,
changeMonth: true,
//yearRange: "-100:+0",
changeYear: true
});

$('#main_start_date').datepicker({
dateFormat: 'd-M-yy',
autoclose: true ,
changeMonth: true,
//yearRange: "-100:+0",
changeYear: true,
onSelect: function(date){
//alert(date);
$("#end_date").datepicker("option","minDate",
$("#start_date").datepicker("getDate"));

$("#end_date").datepicker('setDate', null);

}
});
  });  

//$('.timerange').on('click', function(e) {
$(document).on('click', '.timerange', function(e) {
    e.stopPropagation();
    var input = $(this).find('input');

    var now = new Date();
    var hours = now.getHours();
    var period = "PM";
    if (hours < 12) {
      period = "AM";
    } else {
      hours = hours - 11;
    }
    var minutes = now.getMinutes();
    /*
    var range = {
      from: {
        hour: hours,
        minute: minutes,
        period: period
      },
      to: {
        hour: hours,
        minute: minutes,
        period: period
      }
    };
    */
   var range = {
      from: {
        hour: 00,
        minute: 00,
        period: "AM"
      },
      to: {
        hour: 00,
        minute: 00,
        period: "AM"
      }
    };
    if (input.val() !== "") {
      var timerange = input.val();
      var matches = timerange.match(/([0-9]{2}):([0-9]{2}) (\bAM\b|\bPM\b)-([0-9]{2}):([0-9]{2}) (\bAM\b|\bPM\b)/);
      if( matches.length === 7) {
        range = {
          from: {
            hour: matches[1],
            minute: matches[2],
            period: matches[3]
          },
          to: {
            hour: matches[4],
            minute: matches[5],
            period: matches[6]
          }
        }
      }
    };
    console.log(range);
    
        function zeroPad(num, places) {
  var zero = places - num.toString().length + 1;
  return Array(+(zero > 0 && zero)).join("0") + num;
}

    function get_hour_options(hour_data) {
        console.log("hour_data : " +hour_data);
           var html = "";
           var selected = "";
        for (let step = 0; step <= 12; step++) {
            selected = "";
            if(zeroPad(step, 2) == hour_data) {
                selected = "selected";
            }
            html += '<option '+ selected +' value="'+zeroPad(step, 2)+'">'+zeroPad(step, 2)+'</option>';
        }
            
            return html;
    }
    
    function get_minute_options(min_data) {
        console.log("min_data : " + min_data);
         var html = "";
         var selected = "";
        for (let step = 0; step < 60; step++) {
            selected = "";
            if(zeroPad(step, 2) == min_data) {
                selected = "selected";
            }
            html += '<option '+ selected +' value="'+zeroPad(step, 2)+'">'+zeroPad(step, 2)+'</option>';
        }
            
            return html;
    }
    
    function get_period(period) {
        console.log("period : " + period);
         
         var am = "";
         var pm = "";
         if(period == "AM") {
             am = "selected";
         } else {
             pm = "selected";
         }
         
        var html = '<select class="value"><option '+ am +' value="AM">AM</option><option '+ pm +' value="PM">PM</option></select>';
            
            return html;
    }
    

    
    var html1 = '<div class="timerangepicker-container">'+
      '<div class="timerangepicker-from">'+
      '<label class="timerangepicker-label">From:</label>' +
      '<div class="timerangepicker-display hour">' +
          '<span class="increment fa fa-angle-up"></span>' +
          '<span class="value">'+('0' + range.from.hour).substr(-2)+'</span>' +
          '<span class="decrement fa fa-angle-down"></span>' +
      '</div>' +
      ':' +
      '<div class="timerangepicker-display minute">' +
          '<span class="increment fa fa-angle-up"></span>' +
          '<span class="value">'+('0' + range.from.minute).substr(-2)+'</span>' +
          '<span class="decrement fa fa-angle-down"></span>' +
      '</div>' +
      ':' +
      '<div class="timerangepicker-display period">' +
          '<span class="increment fa fa-angle-up"></span>' +
          '<span class="value">PM</span>' +
          '<span class="decrement fa fa-angle-down"></span>' +
      '</div>' +
      '</div>' +
      '<div class="timerangepicker-to">' +
      '<label class="timerangepicker-label">To:</label>' +
      '<div class="timerangepicker-display hour">' +
          '<span class="increment fa fa-angle-up"></span>' +
          '<span class="value">'+('0' + range.to.hour).substr(-2)+'</span>' +
          '<span class="decrement fa fa-angle-down"></span>' +
      '</div>' +
      ':' +
      '<div class="timerangepicker-display minute">' +
          '<span class="increment fa fa-angle-up"></span>' +
          '<span class="value">'+('0' + range.to.minute).substr(-2)+'</span>' +
          '<span class="decrement fa fa-angle-down"></span>' +
      '</div>' +
      ':' +
      '<div class="timerangepicker-display period">' +
          '<span class="increment fa fa-angle-up"></span>' +
          '<span class="value">PM</span>' +
          '<span class="decrement fa fa-angle-down"></span>' +
      '</div>' +
      '</div>' +
    '</div>';
    
    var html = '<div class="timerangepicker-container">'+
      '<div class="timerangepicker-from">'+
      '<label class="timerangepicker-label">From:</label>' +
      '<div class="timerangepicker-display hour">' +
         
          '<select class="value">'+          
            get_hour_options(('0' + range.from.hour).substr(-2))
            +'</select>' +
 
      '</div>' +
      ':' +
      '<div class="timerangepicker-display minute">' +
          '<select class="value">'+          
            get_minute_options(('0' + range.from.minute).substr(-2))
            +'</select>' +
      '</div>' +
      ':' +
      '<div class="timerangepicker-display period">' +
          get_period(range.from.period) +
      '</div>' +
      '</div>' +
      '<div class="timerangepicker-to">' +
      '<label class="timerangepicker-label">To:</label>' +
      '<div class="timerangepicker-display hour">' +
          '<select class="value">'+          
            get_hour_options(('0' + range.to.hour).substr(-2))
            +'</select>' +
      '</div>' +
      ':' +
      '<div class="timerangepicker-display minute">' +
          '<select class="value">'+          
            get_minute_options(('0' + range.to.minute).substr(-2))
            +'</select>' +
      '</div>' +
      ':' +
      '<div class="timerangepicker-display period">' +
          get_period(range.to.period) +
      '</div>' +
      '</div>' +
      '<div class="time-save-button"><a href="javascript:void(0)" class="btn save-time"><i class="fa fa-check" aria-hidden="true"></i></a><a href="javascript:void(0)" class="btn cancel-time"><i class="fa fa-close"></i></a></div>' +
    '</div>';

    $(html).insertAfter(this);
    $('.timerangepicker-container').on(
      'click',
      '.timerangepicker-display.hour .increment',
      function(){
        var value = $(this).siblings('.value');
        value.text(
          increment(value.text(), 12, 1, 2)
        );
      }
    );

    $('.timerangepicker-container').on(
      'click',
      '.timerangepicker-display.hour .decrement',
      function(){
        var value = $(this).siblings('.value');
        value.text(
          decrement(value.text(), 12, 1, 2)
        );
      }
    );

    $('.timerangepicker-container').on(
      'click',
      '.timerangepicker-display.minute .increment',
      function(){
        var value = $(this).siblings('.value');
        value.text(
          increment(value.text(), 59, 0 , 2)
        );
      }
    );

    $('.timerangepicker-container').on(
      'click',
      '.timerangepicker-display.minute .decrement',
      function(){
        var value = $(this).siblings('.value');
        value.text(
          decrement(value.text(), 12, 1, 2)
        );
      }
    );

    $('.timerangepicker-container').on(
      'click',
      '.timerangepicker-display.period .increment, .timerangepicker-display.period .decrement',
      function(){
        var value = $(this).siblings('.value');
        var next = value.text() == "PM" ? "AM" : "PM";
        value.text(next);
      }
    );

  });

    function change_val(id, val) {
        $(id).val(val);
    }
    
      $(document).on('click', '.cancel-time', function() {
          var timerangeContainer = $('.timerangepicker-container');
          timerangeContainer.remove();
      });
  $(document).on('click', '.save-time', function() {
      
        var timerangeContainer = $('.timerangepicker-container');
        if(timerangeContainer.length > 0) {
          var timeRange = {
            from: {
              hour: timerangeContainer.find('.value')[0].value,
              minute: timerangeContainer.find('.value')[1].value,
              period: timerangeContainer.find('.value')[2].value
            },
            to: {
              hour: timerangeContainer.find('.value')[3].value,
              minute: timerangeContainer.find('.value')[4].value,
              period: timerangeContainer.find('.value')[5].value
            },
          };

          timerangeContainer.parent().find('input').val(
            timeRange.from.hour+":"+
            timeRange.from.minute+" "+    
            timeRange.from.period+"-"+
            timeRange.to.hour+":"+
            timeRange.to.minute+" "+
            timeRange.to.period
          );
          //alert(timerangeContainer.parent().find('input').attr('class'));
          
          if(timerangeContainer.parent().find('input').hasClass('daily_operator_shift_time')) {
              
              var new_shift_time = timeRange.from.hour+":"+
            timeRange.from.minute+" "+    
            timeRange.from.period+"-"+
            timeRange.to.hour+":"+
            timeRange.to.minute+" "+
            timeRange.to.period;
              
                formdata = new FormData();
                formdata.append( 'post_data',  $("#initial_summarysheet_data").serialize());
                
                formdata.append( 'temp_shift',  new_shift_time);
                formdata.append( 'normal_shift',  timerangeContainer.parent().find('input').data('shift'));
                
                var identifier = timerangeContainer.parent().find('input').data('identifier');
                
                var is_lunch_hours = $('input[name=is_lunch_hours]:checked').val();
                var lunch_hours = $('#lunch_hours').val();
                var current_is_lunch = ($('#lunch_' + identifier).is(":checked")) ? 1 : 0;
                
                //alert(is_lunch_hours + ' || ' + lunch_hours + ' || ' + current_is_lunch);
                
                formdata.append('is_lunch_hours', is_lunch_hours);
                
                if(is_lunch_hours == 1) {
                    formdata.append('lunch_hours', lunch_hours);
                    formdata.append('current_is_lunch', current_is_lunch);
                }
                
                
                formdata.append('is_non_working_sunday', $('#is_off_sunday_' + identifier).val());
				
				
              $.ajax({

                type: 'POST',
                url: base_url + "summarysheet/update_shift_time",
                data: formdata,
                datatype: 'json',
                contentType: false,
                cache: false,
                processData:false,
                success: function(response) {
                    var responseObject = JSON.parse(response);
                console.log("Form data 2: " + response );
                console.log("identifier : " + identifier );
                console.log("is non workin sunday : " + $('#is_off_sunday_' + identifier).val());
                
               // alert(responseObject.normal_time);
                
                change_val('#normal_time_' + identifier, responseObject.normal_time);
                change_val('#normal_unit_' + identifier, responseObject.unit);
                if(responseObject.over_time_hidden!='00Hrs 00Min'){
					$("#over_time_hidden_" + identifier).prop('checked',true);
				}else{
					$("#over_time_hidden_" + identifier).prop('checked',false);
				}
				change_val('#over_time_' + identifier, responseObject.over_time);
				change_val('#over_time_hidden_' + identifier, responseObject.over_time_hidden);
				$("#over_time_hidden_" + identifier).attr("data-new",responseObject.over_time_hidden);
				
				if(responseObject.break_down_hidden!='00Hrs 00Min'){
					$("#break_down_hidden_" + identifier).prop('checked',true);
				}else{
					$("#break_down_hidden_" + identifier).prop('checked',false);
				}
				// if($("#break_down_hidden_" + identifier).is(':checked')) {
                // change_val('#break_down_' + identifier, responseObject.break_down_hidden);
				// }
                change_val('#break_down_' + identifier, responseObject.break_down_hidden);
                change_val('#break_down_hidden_' + identifier, responseObject.break_down_hidden);
				$("#break_down_hidden_" + identifier).attr("data-new",responseObject.break_down_hidden);
                }
                });
          }
          timerangeContainer.remove();
        }
  });
  /*
  $(document).on('click', '.save-time', function() {
      
        var timerangeContainer = $('.timerangepicker-container');
        if(timerangeContainer.length > 0) {
          var timeRange = {
            from: {
              hour: timerangeContainer.find('.value')[0].value,
              minute: timerangeContainer.find('.value')[1].value,
              period: timerangeContainer.find('.value')[2].value
            },
            to: {
              hour: timerangeContainer.find('.value')[3].value,
              minute: timerangeContainer.find('.value')[4].value,
              period: timerangeContainer.find('.value')[5].value
            },
          };

          timerangeContainer.parent().find('input').val(
            timeRange.from.hour+":"+
            timeRange.from.minute+" "+    
            timeRange.from.period+"-"+
            timeRange.to.hour+":"+
            timeRange.to.minute+" "+
            timeRange.to.period
          );
          //alert(timerangeContainer.parent().find('input').attr('class'));
          
          if(timerangeContainer.parent().find('input').hasClass('daily_operator_shift_time')) {
              
              var new_shift_time = timeRange.from.hour+":"+
            timeRange.from.minute+" "+    
            timeRange.from.period+"-"+
            timeRange.to.hour+":"+
            timeRange.to.minute+" "+
            timeRange.to.period;
              
                formdata = new FormData();
                formdata.append( 'post_data',  $("#initial_summarysheet_data").serialize());
                
                formdata.append( 'temp_shift',  new_shift_time);
                formdata.append( 'normal_shift',  timerangeContainer.parent().find('input').data('shift'));
                
                var identifier = timerangeContainer.parent().find('input').data('identifier');
                
                var is_lunch_hours = $('input[name=is_lunch_hours]:checked').val();
                var lunch_hours = $('#lunch_hours').val();
                var current_is_lunch = ($('#lunch_' + identifier).is(":checked")) ? 1 : 0;
                
                //alert(is_lunch_hours + ' || ' + lunch_hours + ' || ' + current_is_lunch);
                
                formdata.append('is_lunch_hours', is_lunch_hours);
                
                if(is_lunch_hours == 1) {
                    formdata.append('lunch_hours', lunch_hours);
                    formdata.append('current_is_lunch', current_is_lunch);
                }
                
                
                formdata.append('is_non_working_sunday', $('#is_off_sunday_' + identifier).val());
        
              $.ajax({

                type: 'POST',
                url: base_url + "summarysheet/update_shift_time",
                data: formdata,
                datatype: 'json',
                contentType: false,
                cache: false,
                processData:false,
                success: function(response) {
                    var responseObject = JSON.parse(response);
                console.log("Form data 2: " + response );
                console.log("identifier : " + identifier );
                console.log("is non workin sunday : " + $('#is_off_sunday_' + identifier).val());
                
               // alert(responseObject.normal_time);
                
                change_val('#normal_time_' + identifier, responseObject.normal_time);
                change_val('#over_time_' + identifier, responseObject.over_time);
                change_val('#normal_unit_' + identifier, responseObject.unit);
				change_val('#break_down_' + identifier, responseObject.break_down);
                }
                });
          }
          timerangeContainer.remove();
        }
  });
  */
  $(document).on('click', '.lunch-row', function() {
       //alert($(this).data('identifier'));
       var identifier = $(this).data('identifier');
       
       if($(this).is(':checked')) {
           $('#current_lunch_'+identifier).val($(this).val());
       } else {
            $('#current_lunch_'+identifier).val(0);
       }
       calculate_time($(this).data('identifier'), $(this).data('shift'))
  }); 
  
  function calculate_time(identifier, shift) {

 var new_shift_time = $('#daily_operator_shift_time_'+identifier).val();
              
                 formdata = new FormData();
                formdata.append( 'post_data',  $("#initial_summarysheet_data").serialize());
                
                formdata.append( 'temp_shift',  new_shift_time);
                formdata.append( 'normal_shift',  shift);
                
                var is_lunch_hours = $('input[name=is_lunch_hours]:checked').val();
                var lunch_hours = $('#lunch_hours').val();
                var current_is_lunch = ($('#lunch_' + identifier).is(":checked")) ? 1 : 0;
                
                //alert(is_lunch_hours + ' || ' + lunch_hours + ' || ' + current_is_lunch);
                
                formdata.append('is_lunch_hours', is_lunch_hours);
                
                if(is_lunch_hours == 1) {
                    formdata.append('lunch_hours', lunch_hours);
                    formdata.append('current_is_lunch', current_is_lunch);
                }
                
                
                formdata.append('is_non_working_sunday', $('#is_off_sunday_' + identifier).val());
        
              $.ajax({

                type: 'POST',
                url: base_url + "summarysheet/update_shift_time",
                data: formdata,
                datatype: 'json',
                contentType: false,
                cache: false,
                processData:false,
                success: function(response) {
                    var responseObject = JSON.parse(response);
                console.log("Form data 2: " + response );
                console.log("identifier : " + identifier );
                console.log("is non workin sunday : " + $('#is_off_sunday_' + identifier).val());
                
               // alert(responseObject.normal_time);
                
                change_val('#normal_time_' + identifier, responseObject.normal_time);
                change_val('#over_time_' + identifier, responseObject.over_time);
				$('#over_time_hidden_' + identifier).attr('data-new',responseObject.over_time_hidden);
                change_val('#normal_unit_' + identifier, responseObject.unit);
				change_val('#break_down' + identifier, '00Hrs 00Min');
				$('#break_down_hidden_' + identifier).attr('data-new',responseObject.break_down_hidden);
                }
                });
        
  }

  function increment(value, max, min, size) {
    var intValue = parseInt(value);
    if (intValue == max) {
      return ('0' + min).substr(-size);
    } else {
      var next = intValue + 1;
      return ('0' + next).substr(-size);
    }
  }

  function decrement(value, max, min, size) {
    var intValue = parseInt(value);
    if (intValue == min) {
      return ('0' + max).substr(-size);
    } else {
      var next = intValue - 1;
      return ('0' + next).substr(-size);
    }
  }

$(document).on('change', '.operator-block .operator-dropdown', function() {
   // alert('=== : ' + $(this).val());
    
    console.log($(this).attr('id'));
    
    
    
    var identifier = $(this).attr('id');
    if($(this).val() == 0) {
    var normal_identifier = identifier.replace("summarysheet_operator", "normal_time");
    var bd_identifier = identifier.replace("summarysheet_operator", "break_down");
    
    $('#'+bd_identifier).val($('#'+normal_identifier).val());
}
    
    console.log($('#'+normal_identifier).val());
});
function calculate_data(id = 0, date = "") {}

// break down checkbox functionality
$(document).on('click', '.breakdown-checkbox', function() {
		var target_id = $(this).data('target');
		var original_val = $(this).data('original');
		var new_val = $(this).attr('data-new');
		var data_id = $(this).attr('data-get');
		var data_name = $(this).attr('data-name');
	if(data_name=='Full'){
		$("#break_down_hidden_" + data_id).prop('checked',false);
	}else{
		$("#full_break_down_hidden_" + data_id).prop('checked',false);
	}
	$("#over_time_" + data_id).val('00Hrs 00Min');
	$("#over_time_hidden_" + data_id).prop('checked',false);

	if($(this).is(':checked')) {
		$(target_id).val(new_val);
		//alert('new_val);
	} else {
		$(target_id).val(original_val);
		//alert(original_val);
	}
});

// overtime checkbox functionality
$(document).on('click', '.overtime-checkbox', function() {
		var target_id = $(this).data('target');
		var original_val = $(this).data('original');
		var new_val = $(this).attr('data-new');
		var data_id = $(this).attr('data-get');
		var data_name = $(this).attr('data-name');

		$("#break_down_hidden_" + data_id).prop('checked',false);
		$("#full_break_down_hidden_" + data_id).prop('checked',false);
		$("#break_down_" + data_id).val('00Hrs 00Min');

	if($(this).is(':checked')) {
		$(target_id).val(new_val);
		//alert('new_val);
	} else {
		$(target_id).val(original_val);
		//alert(original_val);
	}
});

