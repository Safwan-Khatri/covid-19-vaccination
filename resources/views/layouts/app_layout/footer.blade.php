  {{-- <div class="site-footer">
      <div class="container">
          <div class="row">
              <div class="col-lg-4">
                  <h2 class="footer-heading mb-4">About</h2>
                  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Modi cumque tenetur inventore veniam, hic vel
                      ipsa necessitatibus ducimus architecto fugiat!</p>
                  <div class="my-5">
                      <a href="#" class="pl-0 pr-3"><span class="icon-facebook"></span></a>
                      <a href="#" class="pl-3 pr-3"><span class="icon-twitter"></span></a>
                      <a href="#" class="pl-3 pr-3"><span class="icon-instagram"></span></a>
                      <a href="#" class="pl-3 pr-3"><span class="icon-linkedin"></span></a>
                  </div>
              </div>
              <div class="col-lg-8">
                  <div class="row">
                      <div class="col-lg-4">
                          <h2 class="footer-heading mb-4">Quick Links</h2>
                          <ul class="list-unstyled">
                              <li><a href="#">Symptoms</a></li>
                              <li><a href="#">Prevention</a></li>
                              <li><a href="#">FAQs</a></li>
                              <li><a href="#">About Coronavirus</a></li>
                              <li><a href="#">Contact Us</a></li>
                          </ul>
                      </div>
                      <div class="col-lg-4">
                          <h2 class="footer-heading mb-4">Helpful Link</h2>
                          <ul class="list-unstyled">
                              <li><a href="#">Helathcare Professional</a></li>
                              <li><a href="#">LGU Facilities</a></li>
                              <li><a href="#">Protect Your Family</a></li>
                              <li><a href="#">World Health</a></li>
                          </ul>
                      </div>
                      <div class="col-lg-4">
                          <h2 class="footer-heading mb-4">Resources</h2>
                          <ul class="list-unstyled">
                              <li><a href="#">WHO Website</a></li>
                              <li><a href="#">CDC Website</a></li>
                              <li><a href="#">Gov Website</a></li>
                              <li><a href="#">DOH Website</a></li>
                          </ul>
                      </div>
                  </div>
              </div>
          </div>
          <div class="row text-center">
              <div class="col-md-12">
                  <div class="border-top pt-5">
                      <p class="copyright"><small>
                              <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                              Copyright &copy;
                              <script>
                                  document.write(new Date().getFullYear());
                              </script> All rights reserved | This template is made
                              with <i class="icon-heart text-danger" aria-hidden="true"></i> by <a href="https://colorlib.com"
                                  target="_blank">Colorlib</a>
                              <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                          </small></p>

                  </div>
              </div>

          </div>
      </div>
  </div> --}}

  <style>
      .footer {
          background: #fff;
          /* White background */
          color: #6f42c1;
          /* Purple text */
          padding: 60px 20px 20px;
      }

      .footer-container {
          max-width: 1200px;
          margin: auto;
          display: grid;
          grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
          gap: 40px;
      }

      .footer h3 {
          margin-bottom: 15px;
          font-size: 22px;
          font-weight: bold;
          color: #6f42c1;
          position: relative;
      }

      .footer h3::after {
          content: "";
          width: 40px;
          height: 3px;
          background: #6f42c1;
          /* Purple underline */
          position: absolute;
          left: 0;
          bottom: -5px;
          border-radius: 2px;
      }

      .footer p,
      .footer a {
          font-size: 14px;
          line-height: 1.6;
          color: #6f42c1;
          text-decoration: none;
          transition: 0.3s;
      }

      /* Quick Links */
      .footer-links {
          list-style: none;
          padding: 0;
      }

      .footer-links li {
          margin: 12px 0;
      }

      .footer-links a {
          display: inline-block;
          font-size: 15px;
          position: relative;
          padding-left: 28px;
      }

      .footer-links a i {
          position: absolute;
          left: 0;
          top: 50%;
          transform: translateY(-50%);
          font-size: 16px;
          color: #6f42c1;
          transition: 0.3s;
      }

      .footer-links a::after {
          content: "";
          position: absolute;
          left: 28px;
          bottom: -4px;
          width: 0;
          height: 2px;
          background: #6f42c1;
          transition: width 0.3s;
      }

      .footer-links a:hover {
          color: #6f42c1;
          transform: translateX(5px);
          font-weight: bold;
      }

      .footer-links a:hover i {
          color: #6f42c1;
      }

      .footer-links a:hover::after {
          width: 50%;
      }

      /* Contact Us */
      .footer-contact {
          list-style: none;
          padding: 0;
      }

      .footer-contact li {
          font-size: 15px;
          margin: 12px 0;
          display: flex;
          align-items: center;
          gap: 10px;
          color: #6f42c1;
          transition: 0.3s;
          padding-left: 5px;
      }

      .footer-contact li i {
          color: #6f42c1;
          font-size: 18px;
          transition: 0.3s;
      }

      .footer-contact li:hover {
          color: #6f42c1;
          transform: translateX(5px);
          font-weight: bold;
      }

      .footer-contact li:hover i {
          color: #6f42c1;
          transform: scale(1.2);
      }

      /* Newsletter */
      .footer-col form {
          display: flex;
          gap: 10px;
          margin-top: 10px;
      }

      .footer-col input {
          flex: 1;
          padding: 5px 15px;
          border: 1px solid #6f42c1;
          border-radius: 8px;
          outline: none;
          color: #6f42c1;
      }

      .footer-col button {
          background: #6f42c1;
          border: none;
          padding: 5px 15px;
          border-radius: 8px;
          color: #fff;
          /* font-weight: bold; */
          font-size: small;
          cursor: pointer;
          transition: 0.3s;
      }

      .footer-col button:hover {
          background: #341f97;
          /* Darker purple on hover */
          transform: scale(1.05);
      }

      /* Social Links */
      .social-links {
          margin-top: 15px;
      }

      .social-links a {
          display: inline-block;
          margin-right: 10px;
          width: 35px;
          height: 35px;
          line-height: 35px;
          text-align: center;
          border-radius: 50%;
          background: #fff;
          border: 2px solid #6f42c1;
          color: #6f42c1;
          transition: 0.3s;
      }

      .social-links a:hover {
          background: #6f42c1;
          color: #fff;
          transform: scale(1.1);
      }

      /* Footer Bottom */
      .footer-bottom {
          text-align: center;
          margin-top: 40px;
          border-top: 1px solid #ddd;
          padding-top: 15px;
          font-size: 13px;
          color: #6f42c1;
      }

  </style>
  <footer class="footer mt-4 border-top">
      <div class="footer-container">

          <!-- About -->
          <div class="footer-col">
              <h3>COVID Care</h3>
              <p>
                  Providing safe and reliable COVID-19 testing & vaccination services.
                  Together, we can fight the pandemic and protect our community.
              </p>
              <!-- Social Media -->
              <div class="social-links">
                  <a href="#"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i><span class="sr-only">Facebook</span></a>
                  <a href="#"><i class="fa-brands fa-twitter" aria-hidden="true"></i><span class="sr-only">Twitter</span></a>
                  <a href="#"><i class="fa-brands fa-instagram" aria-hidden="true"></i><span class="sr-only">Instagram</span></a>
                  <a href="#"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i><span class="sr-only">LinkedIn</span></a>
              </div>
          </div>

          <!-- Quick Links -->
          <div class="footer-col">
              <h3>Quick Links</h3>
              <ul class="footer-links">
                  <li><a href="{{ route('home') }}"><i class="fa-solid fa-house" aria-hidden="true"></i> Home</a></li>
                  <li><a href="{{ route('about') }}"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> About</a></li>
                  <li><a href="{{ route('symptoms') }}"><i class="fa-solid fa-notes-medical" aria-hidden="true"></i> Symptoms</a></li>
                  <li><a href="{{ route('contact') }}"><i class="fa-solid fa-phone" aria-hidden="true"></i> Contact</a></li>
              </ul>
          </div>

          <!-- Contact -->
          <div class="footer-col">
              <h3>Contact Us</h3>
              <ul class="footer-contact">
                  <li><i class="fa-solid fa-location-dot" aria-hidden="true"></i> 123 Health Street, City, Country</li>
                  <li><i class="fa-solid fa-phone" aria-hidden="true"></i> +123 456 7890</li>
                  <li><i class="fa-solid fa-envelope" aria-hidden="true"></i> support@covidcare.com</li>
              </ul>
          </div>

          <!-- Newsletter -->
          <div class="footer-col">
              <h3>Stay Updated</h3>
              <form>
                  <input type="email" placeholder="Enter your email" aria-label="Email address">
                  <button type="submit">Subscribe</button>
              </form>
          </div>

      </div>

      <!-- Bottom Bar -->
      <div class="footer-bottom">
          © 2025 COVID Care. All rights reserved. | Stay Safe, Stay Healthy.
      </div>
  </footer>
