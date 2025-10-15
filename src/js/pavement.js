$('.select2').select2();
$('.tableExport').DataTable();
let mybutton = document.getElementById("btn-back-to-top");
function fail(msg) {
	if(!msg) {
		msg = "Please contact system admin";
	}
  toastr.error(msg);
}
function warning(msg) {
	if(!msg) {
		msg = "Please contact system admin";
	}
  toastr.warning(msg);
}
function success(msg) {
	if(!msg) {
		msg = "Saved";
	}
	toastr.success(msg);
}
function printDiv(div){
	$("#"+div).printThis({
    debug: false,               // show the iframe for debugging
    importCSS: true,            // import parent page css
    importStyle: false,         // import style tags
    printContainer: true,       // print outer container/$.selector
    loadCSS: "",                // path to additional css file - use an array [] for multiple
    pageTitle: div,              // add title to print page
    removeInline: false,        // remove inline styles from print elements
    removeInlineSelector: "*",  // custom selectors to filter inline styles. removeInline must be true
    printDelay: 333,            // variable print delay
    header: null,               // prefix to html
    footer: null,               // postfix to html
    base: false,                // preserve the BASE tag or accept a string for the URL
    formValues: true,           // preserve input/form values
    canvas: false,              // copy canvas content
    doctypeString: '...',       // enter a different doctype for older markup
    removeScripts: false,       // remove script tags from print content
    copyTagClasses: false,      // copy classes from the html & body tag
    beforePrintEvent: null,     // function for printEvent in iframe
    beforePrint: null,          // function called before iframe is filled
    afterPrint: null            // function called before iframe is removed
	});
}
function printReport(){
	reports = $("#form-report").val();
	toll = $("#form-toll").val();
	treat = $("#form-treat").val();
	year = $("#form-year").val();
	// alert(reports+toll+treat+year);
	$("#modal-xl").modal("show");
	$("#modal-xl .modal-title").html("<i class='fas fa-equals'></i> Pavement Management System - Summary");
	$("#modal-xl .modal-footer").html("<button type=\"button\" class=\"btn btn-danger\" data-dismiss=\"modal\"><i class=\"fas fa-times\"></i> Close</button>");
	$("#modal-xl .modal-body").html("<iframe src='report.php?r="+reports+"&t="+toll+"&tr="+treat+"&y="+year+"' width='100%' height='500' style='margin:0px; padding:0px;' allowfullscreen webkitallowfullscreen></iframe>")
}
function printCanvas(){
	pic = $("#form-pic").val();
	toll = $("#form-toll").val();
	treat = $("#form-treat").val();
	year = $("#form-year").val();
	froms = $("#form-fromKM").val();
	to = $("#form-toKM").val();
	high = $("#form-toll option:selected").text();
	url = "print.php?i="+pic+"&toll="+toll+"&h="+high+"&treat="+treat+"&y="+year+"&f="+froms+"&to="+to;
  window.open(url, '_blank').focus();
}
function lockscreen(){
  $.ajax({
  type: "POST",
   url: "include/function.php",
   data: {
     func: "lock"
   },
   success: function(data) {
     location.reload();
   }
 });
}
function showModal(size=null,task=null,id=null){
	if(task == "stripmap"){
		$("#modal-"+size).modal("show");
		$("#modal-"+size+" .modal-title").html("<i class=\"far fa-map\"></i> Stripmap");
		pic = $("#form-pic").val();
		toll = $("#form-toll").val();
		treat = $("#form-treat").val();
		year = $("#form-year").val();
		from = $("#form-fromKM").val();
		to = $("#form-toKM").val();
		fd = new FormData();
		fd.append('func',"pdf");
		fd.append('pic',pic);
		fd.append('toll',toll);
		fd.append('treat',treat);
		fd.append('year',year);
		fd.append('from',from);
		fd.append('to',to);
		$.ajax({
			url: "include/function.php",
			data: fd,
			processData: false,
			contentType: false,
			type: 'POST',
			success: function(data){
				$("#modal-"+size+" .modal-body").html(data);
		 }
	 });
	} else {
		show = true;
	  fd = new FormData();
	  fd.append('func',"modal");
	  fd.append('task',task);
	  fd.append('id',id);
	  footer = "";
	  if(!id){
	    title = "New ";
	  } else {
	    title = "Edit ";
	  }
		if(task == "toll"){
			title = title+" Highway";
		} else {
			title = title+task.charAt(0).toUpperCase()+task.slice(1);
		}
		if(task == "New Cost"){
			title = task;
		}
		if(task == "form"){
			counter = $("#counter").val();
			if(counter == 0){
				show = false;
			}
			page = $("#page").val();
			fd.append('form',page);
			footer = footer+"<button type=\"button\" class=\"btn btn-success\" onclick=\"printDiv('modal-body-"+size+"')\"><i class=\"fas fa-print\"></i> Print</button>";
			footer = footer+"<button type=\"button\" class=\"btn btn-success\" onclick=\"verify(page)\"><i class=\"fas fa-check\"></i> Confirm?</button>";
		} else {
			footer = footer+"<button type=\"button\" class=\"btn btn-success\" onclick=\"saved()\"><i class=\"far fa-envelope\"></i> Save</button>";
		}
	  footer = footer+"<button type=\"button\" class=\"btn btn-danger\" data-dismiss=\"modal\"><i class=\"fas fa-times\"></i> Close</button>";
		if(show == false){
			fail("List can't be empty");
		} else {
			$("#modal-"+size).modal("show");
			$("#modal-"+size+" .modal-title").html(title);
		  $("#modal-"+size+" .modal-footer").html(footer);
		  $.ajax({
		    url: "include/function.php",
		    data: fd,
		    processData: false,
		    contentType: false,
		    type: 'POST',
		    success: function(data){
		      $("#modal-"+size+" .modal-body").html(data);
		      if(task == "treatment"){
		        $('.my-colorpicker2').colorpicker();
		        $('.my-colorpicker2').on('colorpickerChange', function(event) {
		          $('.my-colorpicker2 .fa-square').css('color', event.color.toString());
		        })
		      }
		    }
		  });
		}
	}
}
function addForm(){
	id = $("#page").val();
	form = $("#form_id").val();
	toll = $("#form-toll").val();
	treat = $("#form-treatment").val();
	year = $("#form-year").val();
	bound = $("#form-bound").val();
	lane = $("#form-lane").val();
	fromKM = parseFloat($("#form-fromKM").val());
	toKM = parseFloat($("#form-toKM").val());
	length = $("#form-length").val();
	area = $("#form-area").val();
	laneKM = $("#form-laneKM").val();
	min = parseFloat($("#min").val());
	max = parseFloat($("#max").val());

	if((lane.includes("4") || lane.includes("5")) && (!laneKM || laneKM == 0 || toll == 0 || treat == 0 || year == 0 || bound == 0 || lane == 0 || !length)){
		fail("Please complete all required field");
	} else if((lane.includes("1") || lane.includes("2") || lane.includes("3")) && (!laneKM || laneKM == 0 || toll == 0 || treat == 0 || year == 0 || bound == 0 || lane == 0 || (fromKM < min || fromKM > max) || (toKM < min || toKM > max))){
		if((fromKM < min || fromKM > max) || (toKM < min || toKM > max)){
			fail("Please select km range between "+min+" and "+max);
		} else {
			fail("Please complete all required field");
		}
	} else {
		$("#treat-list").html("<center><img src='src/images/spin.gif'></center>");
		fd = new FormData();
	  fd.append('func',"addForm");
	  fd.append('id',id);
		fd.append('form',form);
		fd.append('toll',toll);
	  fd.append('treat',treat);
		fd.append('year',year);
	  fd.append('bound',bound);
		fd.append('lane',lane);
		if(lane.includes("1") || lane.includes("2") || lane.includes("3")){
			fd.append('fromKM',fromKM);
			fd.append('toKM',toKM);
		}
	  fd.append('length',length);
		fd.append('area',area);
	  fd.append('laneKM',laneKM);
		// if(process == true){
	  $.ajax({
	    url: "include/function.php",
	    data: fd,
	    processData: false,
	    contentType: false,
	    type: 'POST',
	    success: function(data){
				success();
	      $("#treat-list").html(data);
				if(!form){
					console.log("new");
				} else {
					$("#addForm").html("<i class=\"fa fa-plus\"></i> Add");
					$("#form_id").val("");
				}
	    }
	  });
	}
}
function editForm(id){
	fd = new FormData();
	fd.append('func',"editForm");
  fd.append('id',id);
	$.ajax({
    url: "include/function.php",
    data: fd,
    processData: false,
    contentType: false,
    type: 'POST',
    success: function(data){
      $("#treat-form").html(data);
			$("#addForm").html("<i class=\"fa fa-envelope\"></i> Save");
			$('.select2').select2();
    }
  });
}
function deleteForm(id){
	if(confirm("Remove treatment?")){
		fd = new FormData();
		fd.append('func',"deleteForm");
	  fd.append('id',id);
		$.ajax({
	    url: "include/function.php",
	    data: fd,
	    processData: false,
	    contentType: false,
	    type: 'POST',
	    success: function(data){
	      location.reload();
	    }
	  });
	}
}
function deleteTreat(id){
	if(confirm("Remove treatment?")){
		fd = new FormData();
		fd.append('func',"deleteTreat");
	  fd.append('id',id);
		$.ajax({
	    url: "include/function.php",
	    data: fd,
	    processData: false,
	    contentType: false,
	    type: 'POST',
	    success: function(data){
	      $("#tabs-treatment").html(data);
	    }
	  });
	}
}
function verify(id){
	if(confirm("Confirm all data in list?")){
		fd = new FormData();
		fd.append('func',"verify");
	  fd.append('id',id);
		$.ajax({
	    url: "include/function.php",
	    data: fd,
	    processData: false,
	    contentType: false,
	    type: 'POST',
	    success: function(data){
	      location.reload();
	    }
	  });
	}
}
function checkLane(toll){
	$.get("include/function.php?tolls="+toll, function(data){
    if(data == 1){
			$('#form-lane option[value="2"]').attr("disabled", true);
		} else {
			$('#form-lane option[value="2"]').attr("disabled", false);
		}
  });
}
function checkExist(sub=null){
	page = $("#page").val();
	toll = $("#form-toll").val();
	treat = $("#form-treatment").val();
	year = $("#form-year").val();
	bound = $("#form-bound").val();
	lane = $("#form-lane").val();
	if(sub == "toll" && lane != 0){
		$("#form-lane").val("-1").trigger("change");
	}
	checkLane(toll);
	if(toll != 0){
		fd = new FormData();
	  fd.append('func',"minmax");
		fd.append('toll',toll);
		$.ajax({
      url: "include/function.php",
      data: fd,
      processData: false,
      contentType: false,
      type: 'POST',
      success: function(data){
				$("#km").html(data);
      }
    });
	}
	if(toll != 0 && treat != 0 && year != 0 && bound != 0 && lane != 0){
		fd = new FormData();
	  fd.append('func',"exist");
		fd.append('page',page);
	  fd.append('toll',toll);
		fd.append('year',year);
		fd.append('treat',treat);
		fd.append('bound',bound);
		fd.append('lane',lane);
		$.ajax({
      url: "include/function.php",
      data: fd,
      processData: false,
      contentType: false,
      type: 'POST',
      success: function(data){
				if(data == "true"){
					warning("Data already exist");
					return data;
				}
      }
    });
	} else {
		return false;
	}
}
function updForm(field=null){
	toll = $("#form-toll").val();
	if(field == "lane" && checkExist()){
		process = false;
	} else {
		str = $("#form-lane").val();
		process = false;
		if(str == ""){
			process = false;
		} else {
			if(str.includes("4") || str.includes("5")){
				if(str.includes("1") || str.includes("2") || str.includes("3")){
					fail("Main line can't combine with other");
					process = false;
				} else {
					$("#km").hide();
					$("#form-length").attr("readonly", false);
					times = 7.9;
					process = true;
				}
			} else {
				$("#km").show();
				$("#form-length").attr("readonly", true);
				length = str.length;
				if(length == 1){
					times = 4.15;
					process = true;
				} else if(length == 2){
					times = 7.9;
					if(toll == 2){
						times = 11.5;
					}
					process = true;
				} else {
					times = 11;
					if(toll == 2){
						times = 11.5;
					}
					process = true;
				}
			}
		}
	}
	if(process == true){
		$.get("include/function.php?div="+toll, function(div){
			console.log(div);
			from = parseFloat($("#form-fromKM").val());
			to = parseFloat($("#form-toKM").val());
			if(str.includes("4") || str.includes("5")){
				length = $("#form-length").val();
				area = length*times;
				lane = (area/div).toFixed(3)
				$("#form-area").val(area);
				$("#form-laneKM").val(lane);
			} else {
				if(from != "" && to != ""){
					if(to < from){
						cal = ((parseFloat(from)-parseFloat(to))*1000).toFixed(0);
					} else {
						cal = ((parseFloat(to)-parseFloat(from))*1000).toFixed(0);
					}
					area = cal*times;
					lane = (area/div).toFixed(3)
					$("#form-length").val(cal);
					$("#form-area").val(area);
					$("#form-laneKM").val(lane);
				}
			}
	  });
	} else {
		$("#form-length").val("");
		$("#form-area").val("");
		$("#form-laneKM").val("");
	}
}
// function updForm(field=null){
// 	if(field == "lane" && checkExist()){
// 		process = false;
// 	} else {
// 		str = $("#form-lane").val();
// 		process = false;
// 		if(str == ""){
// 			process = false;
// 		} else {
// 			if(str.includes("4") || str.includes("5")){
// 				if(str.includes("1") || str.includes("2") || str.includes("3")){
// 					fail("Main line can't combine with other");
// 					process = false;
// 				} else {
// 					times = 7.9;
// 					process = true;
// 				}
// 			} else {
// 				length = str.length;
// 				if(length == 1){
// 					times = 4;
// 					process = true;
// 				} else if(length == 2){
// 					times = 7.9;
// 					process = true;
// 				} else {
// 					times = 10.9;
// 					process = true;
// 				}
// 			}
// 		}
// 	}
// 	if(process == true){
// 		$.get("include/function.php?div="+toll, function(div){
// 			from = parseFloat($("#form-fromKM").val());
// 			to = parseFloat($("#form-toKM").val());
// 			if(from != "" && to != ""){
// 				if(to < from){
// 					cal = ((parseFloat(from)-parseFloat(to))*1000).toFixed(0);
// 				} else {
// 					cal = ((parseFloat(to)-parseFloat(from))*1000).toFixed(0);
// 				}
// 				area = cal*times;
// 				lane = (area/div).toFixed(3)
// 				$("#form-length").val(cal);
// 				$("#form-area").val(area);
// 				$("#form-laneKM").val(lane);
// 			}
// 	  });
// 	} else {
// 		$("#form-length").val("");
// 		$("#form-area").val("");
// 		$("#form-laneKM").val("");
// 	}
// }
function submitForm(task){
  process = false;
  fd = new FormData();
  fd.append('func',"submit");
  fd.append('task',task);
  if(task == "search"){
    from = $("#year_from").val();
    to = $("#year_to").val();
    toll = $("#toll").val();
    treat = $("#treatment").val();
    if((from == 0 && to == 0) || toll == 0){
      fail("Please Select");
    } else if(from > to){
      fail("Year From can't be big from Year To!");
    } else {
      fd.append('from',from);
      fd.append('to',to);
      fd.append('toll',toll);
      fd.append('treat',treat);
      process = true;
    }
  }
  if(process == true){
    $.ajax({
      url: "include/function.php",
      data: fd,
      processData: false,
      contentType: false,
      type: 'POST',
      success: function(data){
        $("#submit-body").html(data);
      }
    });
  }
}
function saved(){
	process = false;
	fd = new FormData();
	task = $("#task").val();
	fd.append('func',"saved");
  fd.append('task',task);
	fd.append('id',$("#id").val());
	if(task == "toll"){
		lane =  [];
	  $.each($("input[name='lane']:checked"), function(){
	    lane.push($(this).val());
	  });
		name = $("#toll_name").val();
		code = $("#toll_code").val();
		start = $("#toll_start").val();
		end = $("#toll_end").val();
		main = $("#toll_main").val();
		ramp = $("#toll_ramp").val();
		rsa = $("#toll_rsa").val();
		if(!name || !code || !start || !end || !main || !ramp || !rsa){
			fail("Please complete all require field");
		} else {
			fd.append('name',name);
			fd.append('code',code);
			fd.append('start',start);
			fd.append('end',end);
			fd.append('main',main);
			fd.append('ramp',ramp);
			fd.append('rsa',rsa);
			fd.append('lane',lane);
			process = true;
		}
	} else if(task == "lane"){
		desc = $("#lane_desc").val();
		code = $("#lane_code").val();
		if(!desc || !code){
			fail("Please complete all require field");
		} else {
			fd.append('desc',desc);
			fd.append('code',code);
			process = true;
		}
	} else if(task == "treatment"){
		// desc = $("#treat_desc").val();
		// code = $("#treat_code").val();
		// color = $("#treat_color").val()
		// high = $("#high").val();
		// toll = high.split(",");
		// for(i = 0; i < toll.length; i++) {
		// 	fd.append('cost_'+toll[i], $("#treat_cost_"+toll[i]).val())
		// }
		// //cost = $("#treat_cost").val()
		// if(!desc || !code || !color){
		// 	fail("Please complete all require field");
		// } else {
		// 	fd.append('desc',desc);
		// 	fd.append('code',code);
		// 	fd.append('color',color);
		// 	fd.append('high',high);
		// 	process = true;
		// }
		if($('#ids').length){
			ids = $("#ids").val();
			tasks = $("#tasks").val();
			cost_toll = $("#cost_toll").val();
			cost_year = $("#cost_year").val();
			cost_value = $("#cost_value").val();
			if(cost_toll == 0 || !cost_value){
				fail("Please complete all require field");
			} else {
				fd.append('ids',ids);
				fd.append('tasks',tasks);
				fd.append('cost_toll',cost_toll);
				fd.append('cost_year',cost_year);
				fd.append('cost_value',cost_value);
				process = true;
			}
		} else {
			desc = $("#treat_desc").val();
			code = $("#treat_code").val();
			color = $("#treat_color").val()
			if(!desc || !code || !color){
				fail("Please complete all require field");
			} else {
				fd.append('desc',desc);
				fd.append('code',code);
				fd.append('color',color);
				process = true;
			}
		}
	}
	if(process == true){
    $.ajax({
      url: "include/function.php",
      data: fd,
      processData: false,
      contentType: false,
      type: 'POST',
      success: function(data){
				success();
				if($('#ids').length){
					$("#cost").html(data);
				} else {
					$(".modal").modal("hide");
					$("#tabs-"+task).html(data);
					$("#table-"+task).DataTable();
				}
      }
    });
  }
}
function plus(color='#000') {
	let plusCanvas = document.createElement('canvas');
	let plusContext = plusCanvas.getContext('2d');
	plusCanvas.strokeStyle = color
	plusCanvas.width = 20;
	plusCanvas.height = 20;
	plusContext.beginPath();
	plusContext.strokeStyle = color;
	plusContext.lineWidth = 2;
	plusContext.moveTo(5, 0);
	plusContext.lineTo(5, 10);
	plusContext.moveTo(0, 5);
	plusContext.lineTo(10, 5);
	plusContext.stroke();
	plusContext.moveTo(15, 10);
	plusContext.lineTo(15, 20);
	plusContext.moveTo(10, 15);
	plusContext.lineTo(20, 15);
	plusContext.stroke();
	if(color == '#000'){
		return plusCanvas;
	} else {
		return plusContext.createPattern(plusCanvas, 'repeat')
	}
}
function cross(color='#000') {
	let crossCanvas = document.createElement('canvas');
	let crossContext = crossCanvas.getContext('2d');
	crossCanvas.width = 20;
	crossCanvas.height = 20;
	crossContext.beginPath();
	crossContext.strokeStyle = color;
	crossContext.lineWidth = 2;
	crossContext.moveTo(1, 1);
	crossContext.lineTo(9, 9);
	crossContext.moveTo(1, 9);
	crossContext.lineTo(9, 1);
	crossContext.stroke();
	crossContext.moveTo(11, 11);
	crossContext.lineTo(19, 19);
	crossContext.moveTo(11, 19);
	crossContext.lineTo(19, 11);
	crossContext.stroke();
	if(color == '#000'){
		return crossCanvas;
	} else {
		return crossContext.createPattern(crossCanvas, 'repeat')
	}
}
function crossDash (color='#000') {
	let crossDashCanvas = document.createElement('canvas');
	let crossDashContext = crossDashCanvas.getContext('2d');
	crossDashCanvas.width = 20;
	crossDashCanvas.height = 20;
	crossDashContext.beginPath();
	crossDashContext.strokeStyle = color;
	crossDashContext.lineWidth = 2;
	crossDashContext.moveTo(1, 1);
	crossDashContext.lineTo(9, 9);
	crossDashContext.moveTo(1, 9);
	crossDashContext.lineTo(9, 1);
	crossDashContext.stroke();
	crossDashContext.moveTo(11, 11);
	crossDashContext.lineTo(19, 19);
	crossDashContext.stroke();
	if(color == '#000'){
		return crossDashCanvas;
	} else {
		return crossDashContext.createPattern(crossDashCanvas, 'repeat')
	}
}
function dotDash (color='#000') {
	let dotDashCanvas = document.createElement('canvas');
	let dotDashContext = dotDashCanvas.getContext('2d');
	dotDashCanvas.width = 20;
	dotDashCanvas.height = 20;
	dotDashContext.beginPath();
	dotDashContext.fillStyle = color;
	dotDashContext.arc(5, 5, 2, 0, 2 * Math.PI);
	dotDashContext.fill();
	dotDashContext.strokeStyle = color;
	dotDashContext.lineWidth = 2;
	dotDashContext.moveTo(11, 11);
	dotDashContext.lineTo(19, 19);
	dotDashContext.stroke();
	if(color == '#000'){
		return dotDashCanvas;
	} else {
		return dotDashContext.createPattern(dotDashCanvas, 'repeat')
	}
}
function weave (color='#000') {
	let weaveCanvas = document.createElement('canvas');
	let weaveContext = weaveCanvas.getContext('2d');
	weaveCanvas.width = 20;
	weaveCanvas.height = 20;
	weaveContext.beginPath();
	weaveContext.strokeStyle = color;
	weaveContext.lineWidth = 2;
	weaveContext.moveTo(1, 1);
	weaveContext.lineTo(9, 9);
	weaveContext.stroke();
	weaveContext.moveTo(11, 19);
	weaveContext.lineTo(19, 11);
	weaveContext.stroke();
	if(color == '#000'){
		return weaveCanvas;
	} else {
		return weaveContext.createPattern(weaveCanvas, 'repeat')
	}
}

function line (color='#000') {
	let lineCanvas = document.createElement('canvas');
	let lineContext = lineCanvas.getContext('2d');
	lineCanvas.width = 20;
	lineCanvas.height = 20;
	lineContext.strokeStyle = color;
	lineContext.lineWidth = 2;
	lineContext.moveTo(0, 5);
	lineContext.lineTo(20, 5);
	lineContext.moveTo(0, 15);
	lineContext.lineTo(20, 15);
	lineContext.stroke();
	if(color == '#000'){
		return lineCanvas;
	} else {
		return lineContext.createPattern(lineCanvas, 'repeat')
	}
}

function lineVertical (color='#000') {
	let lineCanvas = document.createElement('canvas');
	let lineContext = lineCanvas.getContext('2d');
	lineCanvas.width = 20;
	lineCanvas.height = 20;
	lineContext.strokeStyle = color;
	lineContext.lineWidth = 2;
	lineContext.moveTo(5, 0);
	lineContext.lineTo(5, 20);
	lineContext.moveTo(15, 0);
	lineContext.lineTo(15, 20);
	lineContext.stroke();
	if(color == '#000'){
		return lineCanvas;
	} else {
		return lineContext.createPattern(lineCanvas, 'repeat')
	}
}
function zigzag (color='#000') {
	let zigzagCanvas = document.createElement('canvas');
	let zigzagContext = zigzagCanvas.getContext('2d');
	zigzagCanvas.width = 20;
	zigzagCanvas.height = 20;
	zigzagContext.strokeStyle = color;
	zigzagContext.lineWidth = 2;
	zigzagContext.lineJoin = 'round';
	zigzagContext.moveTo(0, 2);
	zigzagContext.lineTo(5, 7);
	zigzagContext.lineTo(10, 2);
	zigzagContext.lineTo(15, 7);
	zigzagContext.lineTo(20, 2);
	zigzagContext.moveTo(0, 12);
	zigzagContext.lineTo(5, 17);
	zigzagContext.lineTo(10, 12);
	zigzagContext.lineTo(15, 17);
	zigzagContext.lineTo(20, 12);
	zigzagContext.stroke();
	if(color == '#000'){
		return zigzagCanvas;
	} else {
		return zigzagContext.createPattern(zigzagCanvas, 'repeat')
	}
}
function zigzagVertical (color='#000') {
	let zigzagCanvas = document.createElement('canvas');
	let zigzagContext = zigzagCanvas.getContext('2d');
	zigzagCanvas.width = 20;
	zigzagCanvas.height = 20;
	zigzagContext.strokeStyle = color;
	zigzagContext.lineWidth = 2;
	zigzagContext.lineJoin = 'round';
	zigzagContext.moveTo(2, 0);
	zigzagContext.lineTo(7, 5);
	zigzagContext.lineTo(2, 10);
	zigzagContext.lineTo(7, 15);
	zigzagContext.lineTo(2, 20);
	zigzagContext.moveTo(12, 0);
	zigzagContext.lineTo(17, 5);
	zigzagContext.lineTo(12, 10);
	zigzagContext.lineTo(17, 15);
	zigzagContext.lineTo(12, 20);
	zigzagContext.stroke();
	if(color == '#000'){
		return zigzagCanvas;
	} else {
		return zigzagContext.createPattern(zigzagCanvas, 'repeat');
	}
}
function diagonal  (color='#000') {
	let diagonalCanvas = document.createElement('canvas');
	let diagonalContext = diagonalCanvas.getContext('2d');
	diagonalCanvas.width = 20;
	diagonalCanvas.height = 20;
	diagonalContext.strokeStyle = color;
	diagonalContext.lineWidth = 2;
	diagonalContext.moveTo(9, -1);
	diagonalContext.lineTo(21, 11);
	diagonalContext.moveTo(-1, 9);
	diagonalContext.lineTo(11, 21);
	diagonalContext.stroke();
	if(color == '#000'){
		return diagonalCanvas;
	} else {
		return diagonalContext.createPattern(diagonalCanvas, 'repeat')
	}
}

function diagonalRightLeft  (color='#000') {
	let diagonalCanvas = document.createElement('canvas');
	let diagonalContext = diagonalCanvas.getContext('2d');
	diagonalCanvas.width = 20;
	diagonalCanvas.height = 20;
	diagonalContext.strokeStyle = color;
	diagonalContext.lineWidth = 2;
	diagonalContext.moveTo(11, -1);
	diagonalContext.lineTo(-1, 11);
	diagonalContext.moveTo(21, 9);
	diagonalContext.lineTo(9, 21);
	diagonalContext.stroke();
	if(color == '#000'){
		return diagonalCanvas;
	} else {
		return diagonalContext.createPattern(diagonalCanvas, 'repeat')
	}
}
function square (color='#000') {
	let squareCanvas = document.createElement('canvas');
	let squareContext = squareCanvas.getContext('2d');
	squareCanvas.width = 20;
	squareCanvas.height = 20;
	squareContext.fillStyle = color;
	squareContext.fillRect(0, 0, 10, 10);
	squareContext.fillRect(10, 10, 10, 10);
	if(color == '#000'){
		return squareCanvas
	} else {
		return squareContext.createPattern(squareCanvas, 'repeat')
	}
}
function disc (color='#000') {
	let discCanvas = document.createElement('canvas');
	let discContext = discCanvas.getContext('2d');
	discCanvas.width = 20;
	discCanvas.height = 20;
	discContext.beginPath();
	discContext.fillStyle = color;
	discContext.lineWidth = 1;
	discContext.arc(5, 5, 4, 0, 2 * Math.PI);
	discContext.moveTo(19, 15)
	discContext.arc(15, 15, 4, 0, 2 * Math.PI);
	discContext.fill();
	if(color == '#000'){
		return discCanvas;
	} else {
		return discContext.createPattern(discCanvas, 'repeat')
	}
}

function ring (color='#000') {
	let ringCanvas = document.createElement('canvas');
	let ringContext = ringCanvas.getContext('2d');
	ringCanvas.width = 20;
	ringCanvas.height = 20;
	ringContext.beginPath();
	ringContext.strokeStyle = color;
	ringContext.lineWidth = 2;
	ringContext.arc(5, 5, 4, 0, 2 * Math.PI);
	ringContext.moveTo(19, 15)
	ringContext.arc(15, 15, 4, 0, 2 * Math.PI);
	ringContext.stroke();
	if(color == '#000'){
		return ringCanvas;
	} else {
		return ringContext.createPattern(ringCanvas, 'repeat')
	}
}

function triangle(color='#000') {
	let triangleCanvas = document.createElement('canvas');
	let triangleContext = triangleCanvas.getContext('2d');
	triangleCanvas.width = 20;
	triangleCanvas.height = 20;
	triangleContext.beginPath();
	triangleContext.strokeStyle = color;
	triangleContext.lineWidth = 1.5;
	triangleContext.lineJoin = 'round';
	triangleContext.moveTo(1, 1);
	triangleContext.lineTo(9, 1);
	triangleContext.lineTo(5, 8);
	triangleContext.closePath();
	triangleContext.stroke();
	triangleContext.moveTo(11, 18);
	triangleContext.lineTo(19, 18);
	triangleContext.lineTo(15, 11);
	triangleContext.closePath();
	triangleContext.stroke();
	if(color == '#000'){
		return triangleCanvas;
	} else {
		return triangleContext.createPattern(triangleCanvas, 'repeat')
	}
}
function triangleVertical (color='#000') {
	let triangleCanvas = document.createElement('canvas');
	let triangleContext = triangleCanvas.getContext('2d');
	triangleCanvas.width = 20;
	triangleCanvas.height = 20;
	triangleContext.beginPath();
	triangleContext.strokeStyle = color;
	triangleContext.lineWidth = 1.5;
	triangleContext.lineJoin = 'round';
	triangleContext.moveTo(1, 1);
	triangleContext.lineTo(8, 5);
	triangleContext.lineTo(1, 9);
	triangleContext.closePath();
	triangleContext.stroke();
	triangleContext.moveTo(18, 11);
	triangleContext.lineTo(18, 19);
	triangleContext.lineTo(11, 15);
	triangleContext.closePath();
	triangleContext.stroke();
	if(color == '#000'){
		return triangleCanvas;
	} else {
		return triangleContext.createPattern(triangleCanvas, 'repeat')
	}
}
function diamond (color='#000') {
	let diamondCanvas = document.createElement('canvas');
	let diamondContext = diamondCanvas.getContext('2d');
	diamondCanvas.width = 20;
	diamondCanvas.height = 20;
	diamondContext.beginPath();
	diamondContext.fillStyle = color;
	diamondContext.moveTo(5, 0);
	diamondContext.lineTo(10, 5);
	diamondContext.lineTo(5, 10);
	diamondContext.lineTo(0, 5);
	diamondContext.closePath();
	diamondContext.fill();
	diamondContext.moveTo(15, 10);
	diamondContext.lineTo(20, 15);
	diamondContext.lineTo(15, 20);
	diamondContext.lineTo(10, 15);
	diamondContext.closePath();
	diamondContext.fill();
	if(color == '#000'){
		return diamondCanvas;
	} else {
		return diamondContext.createPattern(diamondCanvas, 'repeat')
	}
}
function diamondOutline (color='#000') {
	let diamondCanvas = document.createElement('canvas');
	let diamondContext = diamondCanvas.getContext('2d');
	diamondCanvas.width = 20;
	diamondCanvas.height = 20;
	diamondContext.beginPath();
	diamondContext.strokeStyle = color;
	diamondContext.lineWidth = 1.5;
	diamondContext.moveTo(5, 1);
	diamondContext.lineTo(9, 5);
	diamondContext.lineTo(5, 9);
	diamondContext.lineTo(1, 5);
	diamondContext.closePath();
	diamondContext.stroke();
	diamondContext.moveTo(15, 11);
	diamondContext.lineTo(19, 15);
	diamondContext.lineTo(15, 19);
	diamondContext.lineTo(11, 15);
	diamondContext.closePath();
	diamondContext.stroke();
	if(color == '#000'){
		return diamondCanvas;
	} else {
		return diamondContext.createPattern(diamondCanvas, 'repeat')
	}
}
function getReport(label=false){
	pic = $("#form-pic").val();
	toll = $("#form-toll").val();
	treat = $("#form-treat").val();
	years = $("#form-year").val();
	// if(!years || years == "") {
	// 	const d = new Date();
	// 	years = d.getFullYear();
	// }
	max = $("#max").val()+1;
	min = $("#min").val()-1;
	from = parseInt($("#form-fromKM").val())-1;
	to = parseInt($("#form-toKM").val())+1;
	fd = new FormData();
	fd.append('func',"stripmap");
	fd.append('pic',pic);
	fd.append('toll',toll);
	fd.append('treat',treat);
	fd.append('years',years);
	fd.append('from',from);
	fd.append('to',to);

	$.ajax({
		url: "include/function.php",
		data: fd,
		processData: false,
		contentType: false,
		type: 'POST',
		success: function(data){
			form = JSON.parse(data);
			color = ['#D3D3D3','#D3D3D3','#D3D3D3','#000','#D3D3D3'];
			if(form.label.length == 4){
				color = ['#D3D3D3','#D3D3D3','#000','#D3D3D3'];
			}
			for(var i = 0; i < form.dataset.length; i++){
				year = form.dataset[i].year;
				if(year == 2020){
					form.dataset[i].backgroundColor = plus(form.dataset[i].backgroundColor);
				} else if(year == 2021){
					form.dataset[i].backgroundColor = zigzag(form.dataset[i].backgroundColor);
				} else if(year == 2022){
					form.dataset[i].backgroundColor = diagonal(form.dataset[i].backgroundColor);
				} else if(year == 2023){
					form.dataset[i].backgroundColor = ring(form.dataset[i].backgroundColor);
				} else {
					form.dataset[i].backgroundColor = triangleVertical(form.dataset[i].backgroundColor);
				}
			}
			if(label == true){
				Chart.register(ChartDataLabels);
			}
			c = document.getElementById("canvas");

			dif = Math.abs(from-to);
			// console.log(from+"-"+to+"-"+dif);
			if(dif > 80){
				c.setAttribute("height",4000);
				// c.setAttribute("width",500);
			} else {
				c.setAttribute("height",1500);
			}
			var ctx = document.getElementById('canvas').getContext('2d');
			new Chart(ctx, {
				type: 'bar',
				data: {
					labels: form.label,
					datasets: form.dataset
				},
				options: {
					// responsive: false,
					plugins:{
						legend: { display: false},
						tooltip: {
							callbacks: {
								label: function(tooltipItem, form) {
									let label1 = tooltipItem.dataset.label[0];
									let label2 = tooltipItem.dataset.label[1];
									let label3 = tooltipItem.dataset.label[2];
									let label4 = tooltipItem.dataset.label[3];
									let label5 = tooltipItem.dataset.label[4];
									return [label1,label2,label3,label4,label5];
								}
							},
						}
					},
					scales: {
						xAxes: {
							stacked: true,
							position: 'top',
							grid:{
								color: color
							}
						},
						yAxes:{
							max: parseInt(to),
							min: parseInt(from),
							reverse: true,
							title: {
								display: true,
								text: 'KM'
							},
							ticks: {
								stepSize: 0.5,
								beginAtZero: false,
							}
						}
					}
				}
			});
		}
	});
}
function report(){
	proceed = false;
	page = $("#page").val();
	fd = new FormData();
	if(page == 11){
		fd.append('func',"report");
		fd.append('id',page);
	} else {
		fd.append('func',"stripmap");
	}
	if(page == 11){
		reports = $("#form-report").val();
		toll = $("#form-toll").val();
		treat = $("#form-treat").val();
		year = $("#form-year").val();
		if(reports == 0 || toll == 0 || (reports == 3 && treat == 0)){
			if(reports == 3){
				fail("Please select report, highway and treatment");
			} else {
				fail("Please select report and highway");
			}
		} else {
			fd.append('report',reports);
			fd.append('toll',toll);
			fd.append('treat',treat);
			fd.append('year',year);
			proceed = true;
		}
	} else {
		pic = $("#form-pic").val();
		toll = $("#form-toll").val();
		high = $("#form-toll option:selected").text();
		treat = $("#form-treat").val();
		$("#highway").html(high);
		years = $("#form-year").val();
		if(!years) {
			const d = new Date();
			years = d.getFullYear();
		}
		max = parseFloat($("#max").val());
		min = parseFloat($("#min").val());
		from = parseFloat($("#form-fromKM").val());
		to = parseFloat($("#form-toKM").val());
		if(pic == 0 || toll == 0 || !from || !to || (from < min || from > max) || (to < min || to > max)){
			if((from < min || from > max) || (to < min || to > max)){
				fail("Please select km range between "+min+" and "+max);
			} else {
				fail("Please select treatment by or highway");
			}
		} else {
			$("#report-body").show();
			let chartStatus = Chart.getChart("canvas");
			if (chartStatus != undefined) {
	  		chartStatus.destroy();
			}
			getReport();
		}
	}
	if(proceed == true){
		$("#report-body").html("<center><img src='src/images/spin.gif'></center>");
		$.ajax({
			url: "include/function.php",
			data: fd,
			processData: false,
			contentType: false,
			type: 'POST',
			success: function(data){
				$("#report-body").html(data);
			}
		});
	}
}
function addUser(){
	user = $("#userlist").val();
	if(user != 0){
		name = $("#userlist option:selected").text();
		if(confirm("Add User "+name+" to List?")){
			$("#user").html("<center><img src='src/images/spin.gif'></center>");
			fd = new FormData();
			fd.append('func',"user");
			fd.append('id',user);
			$.ajax({
				url: "include/function.php",
				data: fd,
				processData: false,
				contentType: false,
				type: 'POST',
				success: function(data){
					success();
					$("#user").html(data);
					$('.tableExport').DataTable();
				}
			});
		}
	}
}
function removeAccess(user=null){
	if(confirm("Remove user?")){
			$("#user").html("<center><img src='src/images/spin.gif'></center>");
		fd = new FormData();
		fd.append('func',"remove");
		fd.append('id',user);
		$.ajax({
			url: "include/function.php",
			data: fd,
			processData: false,
			contentType: false,
			type: 'POST',
			success: function(data){
				success();
				$("#user").html(data);
				$('.tableExport').DataTable();
			}
		});
	}
}
function setAdmin(user=null){
	admin = $("#admin_"+user).is(":checked");
	entry = $("#entry_"+user).is(":checked");
	if(admin == true){
		admin = 1;
	} else {
		admin = 0;
	}
	if(entry == true){
		entry = 1;
	} else {
		entry = 0;
	}
	fd = new FormData();
	fd.append('func',"setAdmin");
	fd.append('id',user);
	fd.append('admin',admin);
	fd.append('entry',entry);
	$.ajax({
		url: "include/function.php",
		data: fd,
		processData: false,
		contentType: false,
		type: 'POST',
		success: function(data){
			console.log(data);
			success();
		}
	});
}
// function setEntry(user=null){
// 	admin = $("#admin_"+user).is(":checked");
// 	entry = $("#entry_"+user).is(":checked");
// 	if(admin == "true"){
// 		admin = 1;
// 	} else {
// 		admin = 0;
// 	}
// 	if(entry == "true"){
// 		entry = 1;
// 	} else {
// 		entry = 0;
// 	}
// 	fd = new FormData();
// 	fd.append('func',"setEntry");
// 	fd.append('id',user);
// 	fd.append('admin',admin);
// 	fd.append('entry',entry);
// 	$.ajax({
// 		url: "include/function.php",
// 		data: fd,
// 		processData: false,
// 		contentType: false,
// 		type: 'POST',
// 		success: function(data){
// 			success();
// 		}
// 	});
// }
function addKM(){
	toll = $("#form-toll").val();
	if(toll == 0){
		$("#km").hide();
	} else {
		$("#km").show();
		fd = new FormData();
		fd.append('func',"km");
		fd.append('toll',toll);
		$.ajax({
			url: "include/function.php",
			data: fd,
			processData: false,
			contentType: false,
			type: 'POST',
			success: function(data){
				$("#km").html(data);
			}
		});
	}
}
function updStatus(id,task){
  status = $("#"+task+"_"+id).is(":checked");
	fd = new FormData();
	fd.append('func',"status");
	fd.append('id',id);
	fd.append('state',status);
	fd.append('task',task);
	$.ajax({
		url: "include/function.php",
		data: fd,
		processData: false,
		contentType: false,
		type: 'POST',
		success: function(data){
			success();
		}
	});
}

window.onscroll = function () {
  scrollFunction();
};
function scrollFunction() {
  if (
    document.body.scrollTop > 20 ||
    document.documentElement.scrollTop > 20
  ) {
    mybutton.style.display = "block";
  } else {
    mybutton.style.display = "none";
  }
}
mybutton.addEventListener("click", backToTop);
function backToTop() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}
