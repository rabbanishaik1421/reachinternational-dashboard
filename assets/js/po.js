$(document).on( 'keyup', '#shipping_address',function() {
 search_text = $(this).val();
 console.log("Input text : " + $(this).val() + " ||| length : " + search_text.length);
 if(search_text.length > 2) {
	 //alert(search_text);
	hitURL = "get_address",
	$.ajax({
		url: script_base_url + "purchase/get_address" ,
		type: "post",
		data: { search_text : search_text},
		datatype : 'html',
		success: function (response) {
			if(response != "") {
			$('#address_search').show();
			$('#address_search').html(response);
			}
		},
		error: function(jqXHR, textStatus, errorThrown) {
			console.log(textStatus, errorThrown);
		}
	}); 
 }
});
/*
$(document).on( 'blur', '#shipping_address',function() {
	console.log("blur called");
	if(!$(this).hasClass( "search-address" )) {
		//$('#address_search').hide();
		console.log("not on class");
	} else {
		console.log("clicked on class");
	}
	//$('#address_search').hide();
});
*/
$(document).on( 'click', '.search-address',function() {
	
	$('#shipping_address').val("");
	$('#shipping_address').val($(this).html());

	$('#address_search').hide();
});


$(document).click(function(event) {
  var target = $(event.target);

  console.log("==== : " + target.attr('id'));


	if(target.attr('id') == undefined || (!target.attr('id').match(/^address_search/) && target.parents('#address_search').length == 0)) {
		$('#address_search').hide();
	}
});

