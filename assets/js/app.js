function loadAreas(wardId){
  $.get('/complaint_project/api/areas.php',{ward_id:wardId},function(data){
    $('#area_id').html('<option value="">Select Area</option>');
    data.forEach(a=>$('#area_id').append(`<option value="${a.id}">${a.name}</option>`));
  },'json');
}
function loadSpots(areaId){
  $.get('/complaint_project/api/spots.php',{area_id:areaId},function(data){
    $('#spot_id').html('<option value="">Select Spot</option>');
    data.forEach(s=>$('#spot_id').append(`<option value="${s.id}">${s.name}</option>`));
  },'json');
}
function checkDuplicate(){
  const category=$('#category_id').val(), spot=$('#spot_id').val();
  if(category && spot){
    $.get('/complaint_project/api/check_duplicate.php',{category_id:category,spot_id:spot},function(res){
      $('#duplicateBox').html(res.duplicate ? '<div class="alert">Repeated complaint found within 7 days. It will be flagged.</div>' : '');
    },'json');
  }
}
