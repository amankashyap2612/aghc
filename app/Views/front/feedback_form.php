<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
<?php include('default/new_header_script.php');?>
 <style>
 * {
  box-sizing: border-box;
  font-family: "Tahoma", sans-serif;
  line-height: 1;
}
body {
  max-width: 100%;
  margin: 0;
  padding: 0;
  background: linear-gradient(to right, rgb(5, 231, 157), rgb(83, 192, 251));
}
.container {
  max-width: 100%;
  position: relative;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  padding-top: 40px;
  padding-bottom: 40px;
}
.form-container {
  display: flex;
  justify-content: center;
  flex-flow: wrap;
  background-color: #fff;
  width: 600px;
  padding: 60px 60px 140px;
  -webkit-box-shadow: 0px 0px 15px 0px rgba(0, 0, 0, 0.1);
  -moz-box-shadow: 0px 0px 15px 0px rgba(0, 0, 0, 0.1);
  box-shadow: 0px 0px 15px 0px rgba(0, 0, 0, 0.1);
  position: relative;
}
.form-line {
  width: 100%;
  display: block;
  position: relative;
  transition: 0.3s all ease;
  padding-top: 10px;
}
.form-line + .form-line {
  margin-top: 30px;
}
.form-line label {
  display: block;
  position: absolute;
  top: 15px;
  left: 0;
  font-size: 14px;
  color: #ccc;
  transition: 0.3s all ease;
  z-index: 1;
}
.form-input {
  border-top: none;
  border-left: none;
  border-right: none;
  border-bottom: 1px solid #ccc;
  padding: 0 0 10px;
  font-size: 16px;
  color: #000;
  outline: none;
  position: relative;
  z-index: 2;
  background-color: transparent;
  transition: 0.3s all ease;
  width: 100%;
}
textarea.form-input {
  resize: vertical;
}
.form-input:focus + label,
.form-line label.top {
	line-height:20px;
  font-size: 12px;
  top: -10px;
  color: #2f4231;
}
.form-input:focus {
  border-bottom-color: #2f4231;
}
.error-label,
.check-label {
  font-size: 10px;
  position: absolute;
  bottom: 10px;
  right: 0;
  color: #fff;
  padding: 3px;
  opacity: 0;
  visibility: hidden;
  transition: 0.3s all ease;
  border-radius: 2px;
}
.error-label {
  background-color: #f75e5e;
}
.check-label {
  background-color: #35ca7c;
  width: 16px;
  height: 16px;
}
.check-label:after,
.check-label:before {
  position: absolute;
  content: "";
  background-color: #fff;
  height: 2px;
}
.check-label:after {
  width: 5px;
  transform: rotate(20deg);
  bottom: 4px;
  left: 4px;
}
.check-label:before {
  width: 10px;
  transform: rotate(110deg);
  right: 1px;
  top: 7px;
}

.form-line.success .form-input {
  border-bottom-color: #35ca7c;
}
.form-line.error label {
  color: #f75e5e;
}
.form-line.error .form-input {
  color: #4e0c0c;
  border-bottom-color: #f75e5e;
}
.form-line.error .error-label,
.form-line.success .check-label {
  opacity: 1;
  visibility: visible;
}

.headline {
  display: block;
  text-align: center;
  margin-bottom: 40px;
  text-transform: uppercase;
  font-weight: bold;
  font-size: 16px;
  letter-spacing: 5px;
  position: relative;
}
.headline span {
  position: relative;
  z-index: 2;
}
.headline:before {
  content: "";
  position: absolute;
  z-index: 1;
  background-color: rgba(175, 253, 198, 0.5);
  height: 12px;
  width: 155px;
  bottom: -3px;
  left: 5px;
}

.form-button {
  border: none;
  outline: none;
  padding: 20px 60px;
  font-weight: bold;
  text-align: center;
  text-transform: uppercase;
  color: #000;
  border-radius: 3px;
  cursor: pointer;
  background: #8cf1d0;
  display: block;
  transition: 0.3s all ease;
  position: absolute;
  bottom: 40px;
  letter-spacing: 2px;
}
.form-button:hover {
  background-color: #78e6c2;
  -webkit-box-shadow: 0px 10px 25px 0px rgba(72, 72, 72, 0.1);
  -moz-box-shadow: 0px 10px 25px 0px rgba(72, 72, 72, 0.1);
  box-shadow: 0px 10px 25px 0px rgba(72, 72, 72, 0.1);
  bottom: 45px;
}

@media (max-width: 500px) {
	.form-input:focus + label,
	.form-line label.top {
		line-height:18px;
	  font-size: 10px;
	  top: -10px;
	  color: #2f4231;
	}
  .form-container {
    width: 500px;
	height: 650px;
    padding: 30px 20px 100px;
  }
  .form-button {
    bottom: 25px;
    padding-top: 15px;
    padding-bottom: 15px;
  }
  .form-button:hover {
    bottom: 30px;
  }
  .stars {
	margin-top:15px;
	  display: inline-block;
	  font-size: 2.2rem !important;
	  cursor: pointer;
	}
}

.stars {
margin-top:15px;
display: inline-block;
font-size: 2.6rem;
cursor: pointer;
}
.stars .star {
  display: inline-block;
  padding: 0.25rem;
  color: #ccc; /* Initial color before selection */
}
.stars .star.selected {
  color: #ffd700; /* Color after selection */
}
	 .modal-confirm {
      color: #636363;
      width: 325px;
      font-size: 14px;
    }

    .modal-confirm .modal-content {
      padding: 20px;
      border-radius: 5px;
      border: none;
    }

    .modal-confirm .modal-header {
      border-bottom: none;
      position: relative;
    }

    .modal-confirm h4 {
      text-align: center;
      font-size: 26px;
      margin: 30px 0 -15px;
    }

    .modal-confirm .form-control,
    .modal-confirm .btn {
      min-height: 40px;
      border-radius: 3px;
    }

    .modal-confirm .close {
      position: absolute;
      top: -5px;
      right: -5px;
    }

    .modal-confirm .modal-footer {
      border: none;
      text-align: center;
      border-radius: 5px;
      font-size: 13px;
    }

    .modal-confirm .icon-check {
      color: #fff;
      position: absolute;
      margin: 0 auto;
      left: 0;
      right: 0;
      top: -70px;
      width: 95px;
      height: 95px;
      border-radius: 50%;
      z-index: 9;
      background: #82ce34;
      padding: 15px;
      text-align: center;
      box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.1);
    }

    .modal-confirm .icon-check i {
      font-size: 58px;
      position: relative;
      top: 3px;
    }

    .modal-confirm.modal-dialog {
      margin-top: 80px;
    }

    .modal-confirm .btn {
      color: #fff;
      border-radius: 4px;
      background: #82ce34;
      text-decoration: none;
      transition: all 0.4s;
      line-height: normal;
      border: none;
    }

    .modal-confirm .btn:hover,
    .modal-confirm .btn:focus {
      background: #6fb32b;
      outline: none;
    }

    .trigger-btn {
      display: inline-block;
      margin: 100px auto;
    }
  </style>
</head>
<body class="stretched">
<div class="container">
	<?php// if($feedback_check=='empty'){ ?>
 <form class="form-container">
    <div class="headline"><span>Feedback Form</span></div>

    <div class="form-line">
      <label class="top">How would you rate your overall travel experience</label>
      <div class="stars" id="stars1">
        <span class="star" data-value="1">&#9733;</span>
        <span class="star" data-value="2">&#9733;</span>
        <span class="star" data-value="3">&#9733;</span>
        <span class="star" data-value="4">&#9733;</span>
        <span class="star" data-value="5">&#9733;</span>
      </div>
      <input type="hidden" name="rating" id="rating1">
    </div>

    <div class="form-line">
      <label class="top">how would you rate your overall experience with the accommodation?</label>
      <div class="stars" id="stars2">
        <span class="star" data-value="1">&#9733;</span>
        <span class="star" data-value="2">&#9733;</span>
        <span class="star" data-value="3">&#9733;</span>
        <span class="star" data-value="4">&#9733;</span>
        <span class="star" data-value="5">&#9733;</span>
      </div>
      <input type="hidden" name="rating" id="rating2">
    </div>

    <div class="form-line">
      <label class="top">Rate the management's travel communication for clarity and effectiveness.</label>
      <div class="stars" id="stars3">
        <span class="star" data-value="1">&#9733;</span>
        <span class="star" data-value="2">&#9733;</span>
        <span class="star" data-value="3">&#9733;</span>
        <span class="star" data-value="4">&#9733;</span>
        <span class="star" data-value="5">&#9733;</span>
      </div>
      <input type="hidden" name="rating" id="rating3">
    </div>
	
	<div class="form-line">
      <label class="top">How would you rate the quality and taste of the food served during your stay?</label>
      <div class="stars" id="stars4">
        <span class="star" data-value="1">&#9733;</span>
        <span class="star" data-value="2">&#9733;</span>
        <span class="star" data-value="3">&#9733;</span>
        <span class="star" data-value="4">&#9733;</span>
        <span class="star" data-value="5">&#9733;</span>
      </div>
      <input type="hidden" name="rating" id="rating4">
    </div>

	<div class="form-line">
      <label class="top">How effective was the communication with the travel team or agent?</label>
      <div class="stars" id="stars5">
        <span class="star" data-value="1">&#9733;</span>
        <span class="star" data-value="2">&#9733;</span>
        <span class="star" data-value="3">&#9733;</span>
        <span class="star" data-value="4">&#9733;</span>
        <span class="star" data-value="5">&#9733;</span>
      </div>
      <input type="hidden" name="rating" id="rating5">
    </div>
	<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
    <input type="button" class="form-button" value="Submit" onclick="submitFeedback()">
  </form>
	<?php// } else { ?>
	<!--<p class="text-center already-feedback">You have already give your feedback.</p>-->
	<?php// } ?>
</div>

  <!-- Modal HTML -->
  <div id="myModal" class="modal fade">
    <div class="modal-dialog modal-confirm">
      <div class="modal-content">
        <div class="modal-header">
          <div class="icon-check">
            <i class="bi bi-check-circle"></i>
          </div>
          <h4 class="modal-title w-100">Awesome!</h4>
        </div>
        <div class="modal-body">
          <p class="text-center">Thanks for give your important feedback.</p>
        </div>
        <div class="modal-footer">
          <button class="btn btn-success btn-block" data-bs-dismiss="modal">OK</button>
        </div>
      </div>
    </div>
  </div>
	<?php include('default/footer_script.php');?>
 

  <script>
   
	$('.stars').on('click', '.star', function() {
        const rating = $(this).attr('data-value');
        const parent = $(this).parent();
        const ratingInput = parent.next(); // Get the input field

        // Reset all stars to default color
        parent.find('.star').removeClass('selected');

        // Color the selected stars
        parent.find('.star').each(function() {
          if (parseInt($(this).attr('data-value')) <= rating) {
            $(this).addClass('selected');
          }
        });

        // Set the rating value in the hidden input field
        ratingInput.val(rating);
      });
		$(document).ready(function () {
	  $(".form-input").on("keyup, paste, cut, focusout", function () {
		var $parent = $(this).parents(".form-line");
		var input_value = $.trim($(this).val());
		var required = $(this).is(":required");

		if (input_value.length > 0) {
		  $parent.find("label").addClass("top");

		  $parent.removeClass("error").addClass("success");
		} else {
		  $parent.find("label").removeClass("top");
		  $parent.removeClass("success");

		  if (required) {
			$parent.addClass("error");
		  }
		}
	  });
	});

function submitFeedback() {
  const ratings = [];
  const starsContainers = [$('#stars1'), $('#stars2'), $('#stars3'), $('#stars4'), $('#stars5')];
  let allStarsSelected = true;

  for (let i = 0; i < starsContainers.length; i++) {
    const stars = starsContainers[i];
    const ratingValue = $('#rating' + (i + 1)).val();

    if (!ratingValue) {
      allStarsSelected = false;
      // Display Bootstrap alert with error message
      const errorMessage = $('<div class="alert alert-danger alert-dismissible fade show" role="alert">Please select a rating for all criteria.</div>');
      const closeBtn = $('<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>');
      errorMessage.append(closeBtn);
      errorMessage.appendTo('.form-container');

      // Remove the alert after 3 seconds
      setTimeout(function() {
        errorMessage.alert('close');
      }, 3000);

      return;
    }

    ratings.push(ratingValue);
  }

  if (allStarsSelected) {
    // Here you can send the ratings to your server or perform further actions
    console.log('Ratings:', ratings);
		var client_id = "<?= $id;?>" ;
		$.ajax({
			type: "POST",
			url: "<?=site_url('feedback/form');?>",
			dataType: "json",
			data: {feedback:ratings,client_id: client_id,[csrf_token]:csrf_hash},
			cache: false,
			success: function( data ) {
				// update_token2(data);
				// $('input[name='+ csrf_token +']').attr('value',csrf_hash);
				console.log(data.success);
				if(data.success){
					 if($('#myModal').modal('show')){	 
						// $('.form-container').hide();
						 $('#myModal').on('click', '.btn-block', function () {
							window.location.href = "https://www.aadyaglobal.com/";
						});
					 }
				}
			}
			
		});
  }
}
  </script>
</body>
</html>