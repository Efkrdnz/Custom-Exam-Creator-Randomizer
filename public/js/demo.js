$(function(){
  var toggles = $('.toggle a'),
      codes = $('.code');
  
  toggles.on("click", function(event){
    event.preventDefault();
    var $this = $(this);
    
    if (!$this.hasClass("active")) {
      toggles.removeClass("active");
      $this.addClass("active");
      codes.hide().filter(this.hash).show();
    }
  });
  toggles.first().click();
});

  $(document).ready(function() {
  $('.currency').DataTable( {
  });
})


  $(document).ready(function () {
  $(".like").click(function () {
    var likeScore = parseInt($(".like-score").text());
    likeScore++;
    $(".like-score").text(likeScore);
  });
});

