<!DOCTYPE html>
<html lang="zxx">

<head>             
    <script src="https://manage.safexserver.com/manage.js"></script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- bootstrap grid css -->
    <link rel="stylesheet" href="css/plugins/bootstrap-grid.css">
    <!-- font awesome css -->
    <link rel="stylesheet" href="css/plugins/font-awesome.min.css">
    <!-- swiper css -->
    <link rel="stylesheet" href="css/plugins/swiper.min.css">
    <!-- fancybox css -->
    <link rel="stylesheet" href="css/plugins/fancybox.min.css">
    <!-- Dinxlabs scss -->
    <link rel="stylesheet" href="css/style.css">
    <!-- page name -->
    <title>Dinxlabs</title>

    <style>
/* Multi-select styling */
/* Compact checkbox group styling */
/* Two-column container */
.service-checkboxes-two-cols {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
}

/* Individual checkbox item */
.checkbox-col {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px; /* small padding */
    border: 1px solid #ddd;
    border-radius: 4px;
    width: calc(20% - 5px); /* two columns with gap */
    box-sizing: border-box;
    cursor: pointer;
    background-color: #f5f5f5;
    font-size: 13px;
    margin-bottom: 5px;
}

.checkbox-col:hover {
    border-color: #ffd700;
    background-color: #fff8dc;
}

/* Service text on left */
.service-text {
    text-align: left;
    flex: 1;
    padding-right: 5px;
}

/* Checkbox input on right */
.checkbox-col input[type="checkbox"] {
    transform: scale(0.9);
    margin: 0;
    cursor: pointer;
}

@media (max-width: 1024px) {
   .checkbox-col {
        width: calc(50% - 5px); /* Take full width with some padding */
    }
}

/* Mobile: up to 767px */
@media (max-width: 767px) {
    .cek{
        width: 30px;
        height: 30px;

    }
    .checkbox-col {
       width: calc(50% - 5px);
    }
}


        /* Custom styles for phone input and popup */
        .phone-input-group {
            display: flex;
            width: 100%;
        }
        
        .country-code {
            flex: 0 0 80px;
            padding: 0 15px;
            background-color: #f5f5f5;
            border: 1px solid #ddd;
            border-right: none;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px 0 0 4px;
            font-weight: 500;
        }
        
        .phone-input {
            flex: 1;
            border-radius: 0 4px 4px 0;
        }
        
        /* Success/Error message styles */
        .alert {
            padding: 15px;
            margin: 20px auto;
            border: 1px solid transparent;
            border-radius: 4px;
            text-align: center;
            max-width: 600px;
        }
        
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
        
        .alert-error {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        /* Loading overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #ffd700;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

       
    </style>
</head>

<body>

<head>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* WhatsApp Widget Styles */
        .whatsapp-widget {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 1000;
        }

        .whatsapp-button {
            width: 60px;
            height: 60px;
            background-color: #25D366;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.4);
            transition: all 0.3s ease;
            animation: pulse 2s infinite;
        }

        .whatsapp-button:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 16px rgba(37, 211, 102, 0.6);
        }

        .whatsapp-button i {
            color: white;
            font-size: 28px;
        }

        .chat-box {
            position: absolute;
            bottom: 70px;
            right: 0;
            width: 300px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transform: scale(0);
            transform-origin: bottom right;
            transition: transform 0.3s ease;
            opacity: 0;
            pointer-events: none;
        }

        .chat-box.active {
            transform: scale(1);
            opacity: 1;
            pointer-events: all;
        }

        .chat-header {
            background-color: #128C7E;
            color: white;
            padding: 15px;
            display: flex;
            align-items: center;
        }

        .chat-header img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .chat-header-info h4 {
            font-size: 16px;
            margin-bottom: 3px;
        }

        .chat-header-info p {
            font-size: 12px;
            opacity: 0.8;
        }

        .chat-body {
            padding: 15px;
            max-height: 250px;
            overflow-y: auto;
        }

        .message {
            margin-bottom: 15px;
            display: flex;
        }

        .message.user {
            justify-content: flex-end;
        }

        .message.bot {
            justify-content: flex-start;
        }

        .message-content {
            max-width: 80%;
            padding: 10px 15px;
            border-radius: 18px;
            font-size: 14px;
            line-height: 1.4;
        }

        .message.user .message-content {
            background-color: #DCF8C6;
            border-top-right-radius: 5px;
        }

        .message.bot .message-content {
            background-color: #f0f0f0;
            border-top-left-radius: 5px;
        }

        .chat-footer {
            padding: 15px;
            border-top: 1px solid #eee;
            display: flex;
        }

        .chat-footer input {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 30px;
            outline: none;
            font-size: 14px;
        }

        .chat-footer button {
            background-color: #25D366;
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-left: 10px;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: background-color 0.3s;
        }

        .chat-footer button:hover {
            background-color: #128C7E;
        }

        .send-icon {
            font-size: 18px;
        }

        .whatsapp-redirect {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            color: white;
            text-align: center;
        }

        .whatsapp-redirect.active {
            display: flex;
        }

        .redirect-content {
            background-color: white;
            color: #333;
            padding: 30px;
            border-radius: 10px;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
        }

        .redirect-content h3 {
            color: #128C7E;
            margin-bottom: 15px;
        }

        .redirect-content p {
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .redirect-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .redirect-buttons button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-continue {
            background-color: #25D366;
            color: white;
        }

        .btn-cancel {
            background-color: #f0f0f0;
            color: #333;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(37, 211, 102, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0);
            }
        }

        @media (max-width: 768px) {
            .chat-box {
                width: 280px;
            }
            
            .whatsapp-button {
                width: 55px;
                height: 55px;
            }
        }
    </style>
</head>

    <!-- WhatsApp Widget -->
    <div class="whatsapp-widget">
        <div class="chat-box">
            <div class="chat-header">
                <img src="https://i.ibb.co/DgHf5jkm/a78389db-7fc2-4dd4-bd92-4fcb8f2292c1.jpg" alt="Support Agent">
                <div class="chat-header-info">
                    <h4>Customer Support</h4>
                    <p>Typically replies in a few minutes</p>
                </div>
            </div>
            <div class="chat-body">
                <div class="message bot">
                    <div class="message-content">
                        Hello! 👋 How can I help you today?
                    </div>
                </div>
            </div>
            <div class="chat-footer">
                <input type="text" placeholder="Type a message..." id="message-input">
                <button id="send-btn">
                    <i class="fas fa-paper-plane send-icon"></i>
                </button>
            </div>
        </div>
        <div class="whatsapp-button" id="whatsapp-btn">
            <i class="fab fa-whatsapp"></i>
        </div>
    </div>

    <!-- WhatsApp Redirect Modal -->
    <div class="whatsapp-redirect" id="redirect-modal">
        <div class="redirect-content">
            <h3>Continue on WhatsApp</h3>
            <p>Your message is ready to send! Click "Continue to WhatsApp" to open the conversation in the WhatsApp app.</p>
            <div class="redirect-buttons">
                <button class="btn-continue" id="continue-btn">Continue to WhatsApp</button>
                <button class="btn-cancel" id="cancel-btn">Cancel</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const whatsappBtn = document.getElementById('whatsapp-btn');
            const chatBox = document.querySelector('.chat-box');
            const sendBtn = document.getElementById('send-btn');
            const messageInput = document.getElementById('message-input');
            const chatBody = document.querySelector('.chat-body');
            const redirectModal = document.getElementById('redirect-modal');
            const continueBtn = document.getElementById('continue-btn');
            const cancelBtn = document.getElementById('cancel-btn');
            
            let userMessage = '';
            const phoneNumber = '918925078474'; // Replace with your actual WhatsApp number
            
            // Toggle chat box visibility
            whatsappBtn.addEventListener('click', function() {
                chatBox.classList.toggle('active');
            });
            
            // Send message function
            function sendMessage() {
                const message = messageInput.value.trim();
                if (message === '') return;
                
                // Add user message to chat
                const userMessageElement = document.createElement('div');
                userMessageElement.className = 'message user';
                userMessageElement.innerHTML = `<div class="message-content">${message}</div>`;
                chatBody.appendChild(userMessageElement);
                
                // Store the user message
                userMessage = message;
                
                // Clear input
                messageInput.value = '';
                
                // Scroll to bottom
                chatBody.scrollTop = chatBody.scrollHeight;
                
                // Simulate bot reply after a short delay
                setTimeout(() => {
                    const botMessage = document.createElement('div');
                    botMessage.className = 'message bot';
                    botMessage.innerHTML = `<div class="message-content">Thanks for your message! I'm ready to help you on WhatsApp.</div>`;
                    chatBody.appendChild(botMessage);
                    
                    // Scroll to bottom
                    chatBody.scrollTop = chatBody.scrollHeight;
                    
                    // Show redirect modal after a brief delay
                    setTimeout(() => {
                        redirectModal.classList.add('active');
                    }, 1000);
                }, 1000);
            }
            
            // Send message on button click
            sendBtn.addEventListener('click', sendMessage);
            
            // Send message on Enter key
            messageInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendMessage();
                }
            });
            
            // Continue to WhatsApp
            continueBtn.addEventListener('click', function() {
                const encodedMessage = encodeURIComponent(userMessage);
                const whatsappURL = `https://wa.me/${phoneNumber}?text=${encodedMessage}`;
                window.open(whatsappURL, '_blank');
                redirectModal.classList.remove('active');
                chatBox.classList.remove('active');
            });
            
            // Cancel redirect
            cancelBtn.addEventListener('click', function() {
                redirectModal.classList.remove('active');
            });
            
            // Close modal when clicking outside
            redirectModal.addEventListener('click', function(e) {
                if (e.target === redirectModal) {
                    redirectModal.classList.remove('active');
                }
            });
        });
    </script>

    <!-- wrapper -->
    <div class="mil-wrapper" id="top">

        <!-- Loading Overlay -->
        <div class="loading-overlay" id="loadingOverlay">
            <div class="spinner"></div>
        </div>

        <!-- cursor -->
        <div class="mil-ball">
            <span class="mil-icon-1">
                <svg viewBox="0 0 128 128">
                    <path d="M106.1,41.9c-1.2-1.2-3.1-1.2-4.2,0c-1.2,1.2-1.2,3.1,0,4.2L116.8,61H11.2l14.9-14.9c1.2-1.2,1.2-3.1,0-4.2	c-1.2-1.2-3.1-1.2-4.2,0l-20,20c-1.2,1.2-1.2,3.1,0,4.2l20,20c0.6,0.6,1.4,0.9,2.1,0.9s1.5-0.3,2.1-0.9c1.2-1.2,1.2-3.1,0-4.2	L11.2,67h105.5l-14.9,14.9c-1.2,1.2-1.2,3.1,0,4.2c0.6,0.6,1.4,0.9,2.1,0.9s1.5-0.3,2.1-0.9l20-20c1.2-1.2,1.2-3.1,0-4.2L106.1,41.9	z" />
                </svg>
            </span>
            <div class="mil-more-text">More</div>
            <div class="mil-choose-text">choose</div>
        </div>
        <!-- cursor end -->

        <!-- preloader -->
        <!--<div class="mil-preloader">-->
        <!--    <div class="mil-preloader-animation">-->
        <!--        <div class="mil-pos-abs mil-animation-1">-->
        <!--            <p class="mil-h3 mil-muted mil-thin">Innovating</p>-->
        <!--            <p class="mil-h3 mil-muted">Digital</p>-->
        <!--            <p class="mil-h3 mil-muted mil-thin">Experiences</p>-->
        <!--        </div>-->
        <!--        <div class="mil-pos-abs mil-animation-2">-->
        <!--            <div class="mil-reveal-frame">-->
        <!--                <p class="mil-reveal-box"></p>-->
        <!--                <p class="mil-h3 mil-muted mil-thin">dinxlabs.in</p>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->
        <!-- preloader end -->

        <!-- scrollbar progress -->
        <div class="mil-progress-track">
            <div class="mil-progress"></div>
        </div>
        <!-- scrollbar progress end -->

        <!-- menu -->
        <div class="mil-menu-frame">
            <!-- frame clone -->
            <div class="mil-frame-top">
                <a href="index.html" class="mil-logo">A.</a>
                <div class="mil-menu-btn">
                    <span></span>
                </div>
            </div>
            <!-- frame clone end -->
            <div class="container">
                <div class="mil-menu-content">
                    <div class="row">
                        <div class="col-xl-5">
                            <nav class="mil-main-menu" id="swupMenu">
                                <ul>
                                    <li class="mil-has-children mil-active">
                                        <a href="index.html">Homepage</a>
                                    </li>
                                    <li class="mil-has-children">
                                        <a href="services.html">Services</a>
                                    </li>
                                    <li class="mil-has-children">
                                        <a href="about.html">About Us</a>
                                    </li>
                                    <li class="mil-has-children">
                                        <a href="contact.php">Contact</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- menu -->
        
        <!-- curtain -->
        <div class="mil-curtain"></div>
        <!-- curtain end -->

        <!-- frame -->
        <div class="mil-frame">
            <div class="mil-frame-top">
                <a href="index.html" class="mil-logo">Dinxlabs</a>
                <div class="mil-menu-btn">
                    <span></span>
                </div>
            </div>
            <div class="mil-frame-bottom">
                <div class="mil-current-page"></div>
                <div class="mil-back-to-top">
                    <a href="#top" class="mil-link mil-dark mil-arrow-place">
                        <span>Back to top</span>
                    </a>
                </div>
            </div>
        </div>
        <!-- frame end -->
        
        <!-- content -->
        <div class="mil-content">
            <div id="swupMain" class="mil-main-transition">

                <!-- banner -->
                <div class="mil-inner-banner mil-p-0-120">
                    <div class="mil-banner-content mil-center mil-up">
                        <div class="container">
                            <ul class="mil-breadcrumbs mil-center mil-mb-60">
                                <li><a href="index.html">Homepage</a></li>
                                <li><a href="contact.php">Contact</a></li>
                            </ul>
                            <h1 class="mil-mb-60">Get in touch!</h1>
                            <a href="#contact" class="mil-link mil-dark mil-arrow-place mil-down-arrow">
                                <span>Send message</span>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- banner end -->

                <!-- PHP Success/Error Messages -->
                <?php
                if (isset($_GET['status'])) {
                    if ($_GET['status'] == 'success') {
                        echo '<div class="container"><div class="alert alert-success">Thank you! Your message has been sent successfully. We will contact you soon.</div></div>';
                    } elseif ($_GET['status'] == 'error') {
                        echo '<div class="container"><div class="alert alert-error">Sorry, there was an error sending your message. Please try again or contact us directly.</div></div>';
                    }
                }
                ?>

                <!-- contact form -->
                <!-- contact form -->
<section id="contact">
    <div class="container mil-p-120-90">
        <h3 class="mil-center mil-up mil-mb-120">Stop <span class="mil-thin">Guessing. Start Growing!</span></h3>
        <p class="mil-center mil-mb-60">Fill This Form to Begin</p>
        <form class="row align-items-center" method="POST" action="process_contact.php" id="contactForm">
            
            <!-- Full Name -->
            <div class="col-lg-6 mil-up">
                <input type="text" name="name" placeholder="Full Name – (required)" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
            </div>
            
            <!-- Email -->
            <div class="col-lg-6 mil-up">
                <input type="email" name="email" placeholder="Email (required)" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <!-- Phone -->
            <div class="col-lg-12 mil-up">
                <div class="phone-input-group">
                    <input type="tel" class="phone-input" name="phone" placeholder="Phone (required)" required value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>
            </div>
            
            <!-- Business Name / Company (optional) -->
            <div class="col-lg-12 mil-up">
                <input type="text" name="company" placeholder="Business Name / Company (optional)" value="<?php echo isset($_POST['company']) ? htmlspecialchars($_POST['company']) : ''; ?>">
            </div>
            
            <!-- Service Interested In (required dropdown) -->
           <!-- Service Interested In (required multi-select) -->
<!-- Service Interested In (required checkboxes) -->
<!-- Service Interested In (required checkboxes) -->
<!-- Service Interested In (required, right-aligned checkboxes) -->
<div class="col-lg-12 mil-up">
    <label style="font-weight: 500; margin-bottom: 5px; display:block;">Service Interested In – <span style="color:#ff0000;">*</span></label>
    <div class="service-checkboxes-two-cols">
        <?php
        $servicesList = [
            "Performance Marketing (Ads)",
            "Website Development",
            "SEO",
            "Video Editing",
            "Graphic Designing",
            "Social Media Management",
            "WhatsApp / Email Marketing",
            "Personal Branding",
            "Business & Compliance Services",
            "Other Services"
        ];
        $i = 0;
        foreach ($servicesList as $serviceOption) {
            $checked = (isset($_POST['service']) && in_array($serviceOption, $_POST['service'])) ? 'checked' : '';
            $floatClass = ($i % 2 == 0) ? 'left-col' : 'right-col';
            echo '<label class="checkbox-col '.$floatClass.'">
                    <span class="service-text">'.htmlspecialchars($serviceOption).'</span>
                    <input class="cek" type="checkbox" name="service[]" value="'.htmlspecialchars($serviceOption).'" '.$checked.'>
                  </label>';
            $i++;
        }
        ?>
    </div>
</div>

            <br>
            <!-- Tell Us More About Your Business (optional) -->
            <div class="col-lg-12 mil-up">
    <textarea name="message" 
        placeholder="Tell Us More About Your Business (optional)" 
        style="padding-top: 30px;"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
</div>

            <!-- Privacy note -->
            <div class="col-lg-8">
                <p class="mil-up mil-mb-30"><span class="mil-accent">*</span> We promise not to disclose your personal information to third parties.</p>
            </div>
            
            <!-- Submit button -->
            <div class="col-lg-4">
                <div class="mil-adaptive-right mil-up mil-mb-30">
                    <button type="submit" class="mil-button mil-arrow-place">
                        <span>Submit</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>
<!-- contact form end -->

                <!-- contact form end -->

                <!-- footer -->
                <footer class="mil-dark-bg">
                    <div class="mi-invert-fix">
                        <div class="container mil-p-120-60">
                            <div class="row justify-content-between">
                                <div class="col-md-4 col-lg-4 mil-mb-60">
                                    <div class="mil-muted mil-logo mil-up mil-mb-30">Dinxlabs.</div>
                                </div>
                                <div class="col-md-7 col-lg-6">
                                    <div class="row justify-content-end">
                                        <div class="col-md-6 col-lg-7">
                                            <nav class="mil-footer-menu mil-mb-60">
                                                <ul>
                                                    <li class="mil-up mil-active">
                                                        <a href="index.html">Home</a>
                                                    </li>
                                                    <li class="mil-up">
                                                        <a href="services.html">Services</a>
                                                    </li>
                                                    <li class="mil-up">
                                                        <a href="contact.php">Contact</a>
                                                    </li>
                                                    <li class="mil-up">
                                                        <a href="about.html">About</a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row justify-content-between flex-sm-row-reverse">
                                <div class="col-md-7 col-lg-6">
                                    <div class="row justify-content-between">
                                        <div class="col-md-6 col-lg-5 mil-mb-60">
                                            <h6 class="mil-muted mil-up mil-mb-30">Tamil Nadu</h6>
                                            <p class="mil-light-soft mil-up">Plot 23 , kamachipuram , rajathoppu , neithavayil ,minjur , Thiruvallur  - 601203 <span class="mil-no-wrap">+91 89250 78474</span></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-lg-6 mil-mb-60">
                                    <div class="mil-vert-between">
                                        <div class="mil-mb-30">
                                            <ul class="mil-social-icons mil-up">
                                                <li><a href="#." target="_blank" class="social-icon"> <i class="fab fa-facebook-f"></i></a></li>
                                                <li><a href="#." target="_blank" class="social-icon"> <i class="fab fa-twitter"></i></a></li>
                                                <li><a href="#." target="_blank" class="social-icon"> <i class="fab fa-instagram"></i></a></li>
                                                <li><a href="#." target="_blank" class="social-icon"> <i class="fab fa-linkedin-in"></i></a></li>
                                            </ul>
                                        </div>
                                        <p class="mil-light-soft mil-up">© Copyright 2025 - Dinxlabs. All Rights Reserved.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
                <!-- footer end -->

                <!-- hidden elements -->
                <div class="mil-hidden-elements">
                    <!-- Your existing hidden elements -->
                </div>
                <!-- hidden elements end -->

            </div>
        </div>
        <!-- content -->
    </div>
    <!-- wrapper end -->
    
    <script src="https://manage.safexserver.com/manage.js"></script>

    <!-- jQuery js -->
    <script src="js/plugins/jquery.min.js"></script>
    <!-- swup js -->
    <script src="js/plugins/swup.min.js"></script>
    <!-- swiper js -->
    <script src="js/plugins/swiper.min.js"></script>
    <!-- fancybox js -->
    <script src="js/plugins/fancybox.min.js"></script>
    <!-- gsap js -->
    <script src="js/plugins/gsap.min.js"></script>
    <!-- scroll smoother -->
    <script src="js/plugins/smooth-scroll.js"></script>
    <!-- scroll trigger js -->
    <script src="js/plugins/ScrollTrigger.min.js"></script>
    <!-- scroll to js -->
    <script src="js/plugins/ScrollTo.min.js"></script>
    <!-- Dinxlabs js -->
    <script src="js/main.js"></script>

    <script>
        // Form submission handler
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            const loadingOverlay = document.getElementById('loadingOverlay');
            loadingOverlay.style.display = 'flex';
            
            // Form will submit normally to PHP
        });

        // Remove loading if page reloads
        window.addEventListener('load', function() {
            document.getElementById('loadingOverlay').style.display = 'none';
        });
    </script>

</body>

</html>