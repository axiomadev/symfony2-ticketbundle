var approve_text, decline_text, close_text;
$(document).ready(function(){
  $('.close_link').click(function(e){
    return confirm(close_text);
  });
  $('.approve_link').click(function(e){
    return confirm(approve_text);
  });
  $('.decline_link').click(function(e){
    return confirm(decline_text);
  });
});