   <!-- contact
   ================================================== -->
	<section id="contact">

		<div class="row section-intro">
   		<div class="col-twelve">

   			<h5>Contact</h5>
   			<h1>I'd Love To Hear From You.</h1>

   		</div>
   	</div> <!-- /section-intro -->

   	<div class="row contact-form">

   		<div class="col-twelve">

            <!-- form -->
            <form name="contactForm" id="contactForm" method="post" action="">
      			<fieldset>

                  <div class="form-field">
 						   <input name="contactName" type="text" id="contactName" placeholder="Name" value="" minlength="2" required="">
                  </div>
                  <div class="form-field">
	      			   <input name="contactEmail" type="email" id="contactEmail" placeholder="Email" value="" required="">
	               </div>
                  <div class="form-field">
	     				   <input name="contactSubject" type="text" id="contactSubject" placeholder="Subject" value="">
	               </div>
                  <div class="form-field">
	                 	<textarea name="contactMessage" id="contactMessage" placeholder="message" rows="10" cols="50" required=""></textarea>
	               </div>
                 <div class="form-field">
                     <button class="submitform">Submit</button>
                     <div id="submit-loader">
                        <div class="text-loader">Sending...</div>
      				      <div class="s-loader">
								  	<div class="bounce1"></div>
								  	<div class="bounce2"></div>
								  	<div class="bounce3"></div>
								</div>
							</div>
                  </div>

      			</fieldset>
      		</form> <!-- Form End -->

            <!-- contact-warning -->
            <div id="message-warning">
            </div>
            <!-- contact-success -->
      		<div id="message-success">
               <i class="fa fa-check"></i>Your message was sent, thank you!<br>
      		</div>

         </div> <!-- /col-twelve -->

   	</div> <!-- /contact-form -->

   	<?php if (!empty($profile->email) || !empty($profile->phone)): ?>
   	<div class="row contact-info">

   		<?php if (!empty($profile->email)): ?>
   		<div class="col-four tab-full">

   			<div class="icon">
   				<i class="fa fa-envelope-o"></i>
   			</div>

   			<h5>Email Me At</h5>

   			<p><?= htmlspecialchars($profile->email) ?></p>

   		</div>
   		<?php endif; ?>

   		<?php if (!empty($profile->phone)): ?>
   		<div class="col-four tab-full">

   			<div class="icon">
   				<i class="fa fa-phone"></i>
   			</div>

   			<h5>Call Me At</h5>

   			<p><?= htmlspecialchars($profile->phone) ?></p>

   		</div>
   		<?php endif; ?>

   	</div> <!-- /contact-info -->
   	<?php endif; ?>

	</section> <!-- /contact -->
