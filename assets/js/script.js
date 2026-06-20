let video__ChangeUrl;
$(document).ready(function () {
video__ChangeUrl = function(tag){
  $('#video_modal_test > source').attr('src',$(tag).attr('data-video-url'))
  video = document.getElementById('video_modal_test');
  video.load();
  
}


$('body').on('click','.video_box #play',function () {
  var video = $(this).parent().find("video").get(0);
  $(this).parent().find("video").show();
  $(this).parent().find("img").hide();
  video.play();
  $(this).css({'opacity': '0' , 'visibility':'hidden'});
  $(this).parent().find('#pause').addClass('hidden');
  $(this).parent().find('#pause').addClass('show_pause');
  $(this).parent().find('.cover_bg').addClass('d-none');
});
$('body').on('click','.video_box #pause',function () {
  var video = $(this).parent().find("video").get(0);
  $(this).parent().find("video").hide();
  $(this).parent().find("img").show();
  video.pause();
  $(this).parent().find('#play').css({'opacity': '1' , 'visibility':'visible'});
  $(this).removeClass('hidden');
  $(this).parent().find('#pause').removeClass('show_pause');
  $(this).parent().find('.cover_bg').removeClass('d-none');
});

    //start widget video slider js//
  const video_slider = new Swiper(".swiper_video", {
    spaceBetween: 20,
    speed: 400,
    slidesPerView: 3,
     
    loop:true,
    breakpoints: {
    // when window width is >= 320px
    320: {
    slidesPerView: 'auto',
    spaceBetween: 2,
    },
    // when window width is >= 480px
    480: {
      slidesPerView: 2,
      spaceBetween: 2
    },
    // when window width is >= 640px
    640: {
      slidesPerView: 3,
    //   spaceBetween: 40
        centeredSlides: true,
    }
  },
    pagination: {
      el: ".swiper-pagination",
      clickable:true,
    
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
  });
    //end widget video slider js//
    //start widget comment slider js//
    const comment_slider = new Swiper(".swiper_comment", {
    slidesPerView: 2,
    speed: 400,
    loop:true,
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
     pagination: {
    el: ".swiper-pagination",
    clickable:true,
    },
  breakpoints: {
    // when window width is >= 320px
    320: {
      slidesPerView: 1,
        
    },
    // when window width is >= 480px
    480: {
      slidesPerView: 2,
     
    },
    // when window width is >= 640px
    640: {
      slidesPerView: 2,
  
    }
  },
    });
    //end widget comment slider js//
    //start widget archiv slider js//
   const archive = new Swiper('.archive_slider_swiper', {
    loop:true,
    slidesPerView: 4,
    speed: 400,
    spaceBetween: 20,
    pagination: {
      el: '.swiper-pagination',
        clickable:true,
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
      
      breakpoints: {
        320: {
          slidesPerView: 'auto',
          spaceBetween: 5,
        },
         480:  {
          slidesPerView: 1,
          spaceBetween: 20,
        },
         640: {
          slidesPerView: 4,
          spaceBetween: 20,
        },
      }
  });
  $(document).ready(function() {
    // Gets the video src from the data-src on each button    
    var $videoSrc;
    $('.video-btn').click(function() {
        $videoSrc = $(this).data("src");
    });
    //console.log($videoSrc);  

    // when the modal is opened autoplay it  
    $('#video_pop').on('shown.bs.modal', function(e) {

        // set the video src to autoplay and not to show related video. Youtube related video is like a box of chocolates... you never know what you're gonna get
        $("#video").attr('src', $videoSrc + "?rel=0&amp;showinfo=0&amp;modestbranding=1&amp;autoplay=1");
    })
    // stop playing the youtube video when I close the modal
    $('#video_pop').on('hide.bs.modal', function(e) {
        $("#video").attr('src', $videoSrc);
    })

});
//   $('.swiper_video .swiper-slide .box video').click(function() {
//   if (this.paused) {
//  $(this).get(0).play();
//  $(this).siblings(".show_icon").hide();
//   }
// else{
//   $(this).get(0).pause();
//   $(".show_icon").show();
// }
// });
   //end widget archiv slider js//
   
//start preloader js//
    //after window is loaded completely 
    // window.onload = function(){
    //     //hide the preloader
    //     $(this).addClass(".wrapper");
    //      $("body").removeClass(".wrapper");
    //     document.querySelector(".wrapper").style.display = "none";
    // };
 //end preloader js//


  
});
jQuery(document).ready(function () {

    jQuery(document).ready(function () {
        var $temp = $("<input>");
        var $url = $(location).attr('href');
        jQuery('#share-article').click(function () {
        jQuery("body").append($temp);
        $temp.val($url).select();
        document.execCommand("copy");
        $temp.remove();
        $('#share-article').append('<div><strong>لینک مقاله با موفقیت کپی شد</strong></div>');
        });
        jQuery('#icon-share-article').click(function () {
          jQuery("body").append($temp);
          $temp.val($url).select();
          document.execCommand("copy");
          $temp.remove();
          $('#share-article').append('<div><strong>لینک مقاله با موفقیت کپی شد</strong></div>');
          });
    });
});



var image_field;
jQuery(function($){
  $(document).on('click', 'input.select-img', function(evt){
    image_field = $(this).siblings('.img');
    tb_show('', 'media-upload.php?type=image&amp;TB_iframe=true');
    return false;
  });
  window.send_to_editor = function(html) {
    imgurl = $('img', html).attr('src');
    image_field.val(imgurl);
    tb_remove();
  }
});


// آموزشی 

      $(document).ready(function(){
        $("#hide").click(function(){
          $(".Social-Networks").show();
        });
        $("#show").click(function(){
          $(".Social-Networks").hide();
        });
      });

      // 
      var swiper = new Swiper(".mySwiper", {
        pagination: {
            el: ".swiper-pagination",
            type: "fraction",
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });

   
  // 
  jQuery(document).ready(function(){
    jQuery('#form_widget').on('submit',function(e){
      e.preventDefault();
      let username = jQuery('#username').val();
      let number = jQuery('#number').val();
      let text = jQuery('#text').val();
      let type = jQuery('#type').val();
      let text_form = jQuery('#text_form').val();
      console.log(username);
    });
  });

$( "body" ).addClass( "dark-mode" );
$( ".archive_slider_swiper .box" ).addClass( "dark-mode-color" );