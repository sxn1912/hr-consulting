<?php include 'header.php'; ?>
<!-- start breadcrumb area -->
<div class="rts-breadcrumb-area breadcrumb-bg bg_image" style="background-image: url('assets/images/pick/bc-img.jpg');">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12 breadcrumb-1">
        <h1 class="title">Contact</h1>
      </div>
      <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
        <div class="bread-tag">
          <a href="index.php">Home</a>
          <span> / </span>
          <a href="#" class="active">Contact</a>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- end breadcrumb area -->

<div class="rts-contact-area rts-section-gap">
  <div class="container">
    <div class="row g-5">
      <!-- single contact area -->
      <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="single-contact-one-inner">

          <div class="content">
            <div class="icone">
              <img src="assets/images/contact/shape/01.svg" alt="">
            </div>
            <div class="info">
              <span>Call Us 24/7</span>
              <a href="tel:+18475555555">
                <h5>+91 xxxxx xxxxx</h5>
              </a>
            </div>
          </div>
        </div>
      </div>
      <!-- single contact area end -->
      <!-- single contact area -->
      <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="single-contact-one-inner">
          <div class="content">
            <div class="icone">
              <img src="assets/images/contact/shape/02.svg" alt="">
            </div>
            <div class="info">
              <span>MAke A Quote</span>
              <a href="mailto:someone@example.com">
                <h5>info@k2rtriova.com</h5>
              </a>
            </div>
          </div>
        </div>
      </div>
      <!-- single contact area end -->
      <!-- single contact area -->
      <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="single-contact-one-inner">
          <div class="content">
            <div class="icone">
              <img src="assets/images/contact/shape/03.svg" alt="">
            </div>
            <div class="info">
              <span>Our Location</span>
              <a href="#">
                <h5>25 Hilton Street.</h5>
              </a>
            </div>
          </div>
        </div>
      </div>
      <!-- single contact area end -->
    </div>
  </div>
</div>

<div tabindex="0" aria-label="Map" aria-roledescription="map" role="region"
  aria-describedby="442EA521-2233-4F57-9EFC-7698D9165BEB"
  style="position: absolute; height: 100%; width: 100%; padding: 0px; border-width: 0px; margin: 0px; left: 0px; top: 0px;">
  <div id="442EA521-2233-4F57-9EFC-7698D9165BEB" style="display: none;">
    <div class="LGLeeN-keyboard-shortcuts-view">
      <table>
        <tbody>
          <tr>
            <td><kbd aria-label="Left arrow">←</kbd></td>
            <td aria-label="Move left.">Move left</td>
          </tr>
          <tr>
            <td><kbd aria-label="Right arrow">→</kbd></td>
            <td aria-label="Move right.">Move right</td>
          </tr>
          <tr>
            <td><kbd aria-label="Up arrow">↑</kbd></td>
            <td aria-label="Move up.">Move up</td>
          </tr>
          <tr>
            <td><kbd aria-label="Down arrow">↓</kbd></td>
            <td aria-label="Move down.">Move down</td>
          </tr>
          <tr>
            <td><kbd>+</kbd></td>
            <td aria-label="Zoom in.">Zoom in</td>
          </tr>
          <tr>
            <td><kbd>-</kbd></td>
            <td aria-label="Zoom out.">Zoom out</td>
          </tr>
          <tr>
            <td><kbd>Home</kbd></td>
            <td aria-label="Jump left by 75%.">Jump left by 75%</td>
          </tr>
          <tr>
            <td><kbd>End</kbd></td>
            <td aria-label="Jump right by 75%.">Jump right by 75%</td>
          </tr>
          <tr>
            <td><kbd>Page Up</kbd></td>
            <td aria-label="Jump up by 75%.">Jump up by 75%</td>
          </tr>
          <tr>
            <td><kbd>Page Down</kbd></td>
            <td aria-label="Jump down by 75%.">Jump down by 75%</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="rts-contact-form-area">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="rts-contact-fluid rts-section-gap">
          <div class="rts-title-area contact-fluid text-center mb--50">
            <p class="pre-title">
              Get In Touch
            </p>
            <h2 class="title">Your Partner in People and Performance</h2>
          </div>
          <div class="form-wrapper">
            <div id="form-messages"></div>
            <form id="contact-form" action="mailer.php" method="post">
              <div class="name-email">
                <input type="text" name="name" placeholder="Your Name" required="">
                <input type="email" name="email" placeholder="Email Address" required="">
              </div>
              <div class="name-email">
                <input type="text" name="company" placeholder="Company" required="">
                <input type="text" name="service" placeholder="Service Interested In" required="">
              </div>
              <textarea placeholder="Type Your Message" name="message"></textarea>
              <button type="submit" class="rts-btn btn-primary">Send Message</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>