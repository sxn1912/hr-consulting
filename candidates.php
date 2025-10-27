<?php include 'header.php'; ?>
<!-- start breadcrumb area -->
<div class="rts-breadcrumb-area breadcrumb-bg bg_image" style="background-image: url('assets/images/pick/bc-img.jpg');">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12 breadcrumb-1">
        <h1 class="title">For Candidates</h1>
      </div>
      <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
        <div class="bread-tag">
          <a href="index.php">Home</a>
          <span> / </span>
          <a href="#" class="active">For our Candidates</a>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- end breadcrumb area -->


<style>
  .talent-section {
    padding: 90px 0;
    position: relative;
    overflow: hidden;
  }

  .talent-title {
    font-size: 2.8rem;
    font-weight: 700;
    color: #0b3558;
  }

  .talent-tagline {
    font-size: 1.2rem;
    font-weight: 600;
    color: #007b83;
    margin-bottom: 20px;
  }

  .talent-intro {
    max-width: 800px;
    margin: 0 auto;
    color: #555;
    font-size: 1.05rem;
    line-height: 1.8;
  }

  .benefits-section {
    margin-top: 60px;
  }

  .benefit-card {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.07);
    padding: 30px;
    transition: all 0.3s ease;
    text-align: center;
  }

  .benefit-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
  }

  .benefit-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #103369, #2a61b6);
    color: #fff;
    font-size: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    transition: all 0.3s ease;
  }

  .benefit-card:hover .benefit-icon {
    transform: scale(1.1);
    background: linear-gradient(135deg, #0b3558, #00b4b8);
  }

  .benefit-card h5 {
    color: #0b3558;
    font-weight: 600;
    margin-bottom: 10px;
  }

  .cta-btn {
    margin-top: 50px;
    background: linear-gradient(135deg, #007b83, #00b4b8);
    color: #fff;
    font-weight: 600;
    padding: 14px 35px;
    border-radius: 30px;
    font-size: 1.1rem;
    border: none;
    transition: all 0.3s ease;
  }

  .cta-btn:hover {
    background: linear-gradient(135deg, #005f64, #0b3558);
    transform: translateY(-3px);
  }

  /* Floating circles for aesthetic background */
  .circle {
    position: absolute;
    border-radius: 50%;
    background: rgba(0, 123, 131, 0.1);
    animation: float 10s infinite ease-in-out alternate;
  }

  .circle.one {
    width: 120px;
    height: 120px;
    top: 20%;
    left: 10%;
  }

  .circle.two {
    width: 180px;
    height: 180px;
    bottom: 10%;
    right: 8%;
  }

  @keyframes float {
    0% {
      transform: translateY(0);
    }

    100% {
      transform: translateY(20px);
    }
  }
</style>
</head>

<body>

  <section class="talent-section text-center">
    <div class="circle one"></div>
    <div class="circle two"></div>

    <div class="container position-relative">
      <h3 class="solutions-title mb-3">Opportunities for Talents</h3>
      <p class="solutions-tagline">Your Partner in People and Performance</p>
      <p class="solutions-intro">
        Join our talent network and unlock exciting career opportunities with top employers. We connect you with roles
        that match your skills and aspirations.
      </p>


      <div class="row benefits-section mt-5">
        <div class="col-md-4 mb-4">
          <div class="benefit-card">
            <div class="benefit-icon">
              <i class="bi bi-person-check-fill"></i>
            </div>
            <h5>Personalized Job Matching</h5>
            <p>Get connected with opportunities that align perfectly with your skills and goals.</p>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="benefit-card">
            <div class="benefit-icon">
              <i class="bi bi-briefcase-fill"></i>
            </div>
            <h5>Career Advisory</h5>
            <p>Receive expert guidance throughout your journey — from registration to retirement.</p>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="benefit-card">
            <div class="benefit-icon">
              <i class="bi bi-building-check"></i>
            </div>
            <h5>Trusted Employers</h5>
            <p>Gain access to companies known for compliance, growth, and strong employee culture.</p>
          </div>
        </div>
      </div>
      <a href="#" class="rts-btn btn-primary btn-primary-4 six ml--20 ml_sm--5 header-one-btn quote-btn">Upload Your
        Resume Today!</a>
    </div>
  </section>


<?php include 'footer.php'; ?>