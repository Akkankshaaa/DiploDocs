<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - DiploDocs</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="public/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

 <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><img src="./public/logonew.png" width=150px height=80px  /></a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" 
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto"> 
        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="notes.php">Notes</a> 
         
        </li>
        <li class="nav-item">
             <a class="nav-link" href="about.php">About</a>
       </li>
        <li class="nav-item">
          <a class="nav-link" href="login.php">Contact</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="contact cocontainer py-3">

  <div class="contact-banner text-center mb-5">

    <h1 class="fw-bold text-primary">Contact Us</h1>
    <p class="lead">We'd love to hear from you. Connect with us through any of the platforms below!</p>
  </div>

  <div class="container text-center my-4">
  <div class="row justify-content-center g-4">
    <div class="col-md-3">
      <div class="info-box">
        <i class="bi bi-envelope-fill icon-style"></i>
        <p>Email: contact@diplodocs.com</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="info-box">
        <i class="bi bi-telephone-fill icon-style"></i>
        <p>Phone: +91 9876543210</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="info-box">
        <i class="bi bi-geo-alt-fill icon-style"></i>
        <p>Location: Lovely Professional<br>University, Punjab</p>
      </div>
    </div>
  </div>
</div>


 

  <div class="mb-5">
    <h4 class="text-center mb-3">Find Us Here</h4>
    <div class="ratio ratio-4x3">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4235.665043579463!2d75.70258868808327!3d31.255376546628934!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391a5f5e9c489cf3%3A0x4049a5409d53c300!2sLovely%20Professional%20University!5e0!3m2!1sen!2sin!4v1752422313886!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"  style="border:0;" allowfullscreen="" loading="lazy">></iframe>

        
    </div>
  </div>


   <div class="d-flex justify-content-center gap-4 mb-5">
     <h4 class="text-center mb-3">Connect with us</h4><br>
    <a href="https://www.instagram.com" target="_blank" class="text-danger fs-3"><i class="bi bi-instagram"></i></a>
    <a href="https://www.linkedin.com" target="_blank" class="text-primary fs-3"><i class="bi bi-linkedin"></i></a>
    <a href="https://www.github.com" target="_blank" class="text-dark fs-3"><i class="bi bi-github"></i></a>
    <a href="https://wa.me/91XXXXXXXXXX" target="_blank" class="text-success fs-3"><i class="bi bi-whatsapp"></i></a>
  </div>


  <div>
    <h4 class="text-center mb-4">Frequently Asked Questions</h4>
    <div class="accordion" id="faqAccordion">
      
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#q1">
            What is DiploDocs?
          </button>
        </h2>
        <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            DiploDocs is a student-friendly platform where diploma students can upload and download academic notes.
          </div>
        </div>
      </div>

      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q2">
            How can I upload my notes?
          </button>
        </h2>
        <div id="q2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Simply login to your DiploDocs account and click on the 'Upload' button in the navbar.
          </div>
        </div>
      </div>

      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q3">
            Can I update my profile picture?
          </button>
        </h2>
        <div id="q3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Yes! Navigate to the 'Profile' section and update your picture through the profile image update form.
          </div>
        </div>
      </div>

    </div>
  </div>

</div>



<footer class="bg-dark text-light py-4 ">
  <div class="container">
    <div class="row">
      <div class="col-md-3 mb-3">
        <h5>About DiploDocs</h5>
        <div class="note">
          A community-built platform where students help each other by sharing notes.It is specifically for the diploma students of LPU and outside. Together we learn, together we grow.
        </div>
      </div>

      <div class="col-md-3 mb-3">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="#" class=" text-decoration-none">Home</a></li>
          <li><a href="#" class=" text-decoration-none">Notes</a></li>
          <li><a href="#" class=" text-decoration-none">About Us</a></li>
          <li><a href="#" class=" text-decoration-none">Terms & conditions</a></li>
          <li><a href="#" class=" text-decoration-none">Blogs</a></li>
           <li><a href="#" class=" text-decoration-none">Gallery</a></li>

        </ul>
      </div>

      <div class="col-md-3 mb-3">
        <h5>Policies & Support</h5>
        <ul class="list-unstyled">
          <li><a href="#" class=" text-decoration-none">Privacy policy</a></li>
          <li><a href="#" class=" text-decoration-none">Help & support</a></li>
          <li><a href="#" class=" text-decoration-none">FaQs</a></li>
          <li><a href="#" class=" text-decoration-none">Terms of service</a></li>
          <li><a href="#" class=" text-decoration-none">Contact us</a></li>

        </ul>
      </div>

      <div class="col-md-3 mb-3">
        <h5>Connect With Us</h5>
        <div class="note">PLEASE NOTE: Our team takes 24-48 working hours to get back on mail. Request you to only send follow-up mails if you have not received a response within 48 working hours (excluding weekends).</div>
        <p>Email: <a href="mailto:support@diplodocs.in" class="text-light">support@diplodocs.in</a></p>
        <a href="#" class="text-light me-2"><i class="bi bi-instagram"></i></a>
        <a href="#" class="text-light me-2"><i class="bi bi-telegram"></i></a>
       <a href="#" class="text-light me-2"><i class="bi bi-facebook fs-4"></i>
</a>
  
      </div>
    </div>

    <hr class="border-light">
    <p class="text-center mb-0">Copyright © 2025 DiploDocs | All Rights Reserved | Made with ❤️ by Akanksha</p>
  </div>
</footer>
   

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
