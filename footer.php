<!-- footer.php -->
<style>
 
    /* Footer */

    /* Base */
    body {
      font-family: 'Poppins', sans-serif;
      background: #e6f2e6;
      overflow-x: hidden;
      position: relative;
      min-height: 100vh;
      padding-bottom: 100px; /* footer space */
    }

    /* Background pattern with medical icons */
    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      pointer-events: none;
      background-image:
        url('https://img.icons8.com/ios-filled/50/3fbf3f/stethoscope.png'),
        url('https://img.icons8.com/ios-filled/50/3fbf3f/heartbeat.png'),
        url('https://img.icons8.com/ios-filled/50/3fbf3f/first-aid-kit.png'),
        url('https://img.icons8.com/ios-filled/50/3fbf3f/pill.png');
      background-repeat: repeat;
      background-size: 80px 80px;
      opacity: 0.05;
      z-index: 0;
    }

    footer {
      background: #2f7a2f;
      color: white;
      padding: 40px 15px;
      text-align: center;
      position: absolute;
      width: 100%;
      bottom: 0;
      left: 0;
    }

    footer a {
      color: #a3d9a5;
      margin: 0 12px;
      font-size: 1.75rem;
      transition: color 0.3s ease;
      text-decoration: none;
    }

    footer a:hover {
      color: #d6f5d6;
    }
</style>

<footer>
  <p>© 2025 FindADoc | All rights reserved.</p>
  <a href="#"><i class="fab fa-facebook"></i></a>
  <a href="#"><i class="fab fa-twitter"></i></a>
  <a href="#"><i class="fab fa-instagram"></i></a>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  window.addEventListener("load", () => {
    const loader = document.getElementById("loader");
    if (loader) loader.style.display = "none";
  });
</script>
</body>
</html>
