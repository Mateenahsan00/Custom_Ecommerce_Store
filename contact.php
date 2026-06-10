<?php 
include 'includes/header.php';
require_once 'includes/mailer.php';

$message_sent = false;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject_input = $_POST['subject'] ?? '';
    $message_content = $_POST['message'] ?? '';

    if ($name && $email && $subject_input && $message_content) {
        $to = "devolper.expert@gmail.com";
        $timestamp = date('Y-m-d H:i:s');
        $subject = "New Contact Form Message - 3M STORE";
        $body = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
                <h2 style='color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px;'>New Contact Form Submission</h2>
                
                <div style='background: #f9f9f9; padding: 15px; border-radius: 5px; margin-bottom: 20px;'>
                    <p style='margin: 5px 0;'><strong>From:</strong> " . htmlspecialchars($name) . "</p>
                    <p style='margin: 5px 0;'><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
                    <p style='margin: 5px 0;'><strong>Subject:</strong> " . htmlspecialchars($subject_input) . "</p>
                    <p style='margin: 5px 0;'><strong>Date:</strong> " . $timestamp . "</p>
                </div>

                <div style='padding: 15px; background: #fff; border: 1px solid #eee; border-left: 4px solid #333;'>
                    <strong style='display: block; margin-bottom: 10px; color: #333;'>Message:</strong>
                    <div style='color: #555; line-height: 1.6;'>
                        " . nl2br(htmlspecialchars($message_content)) . "
                    </div>
                </div>

                <div style='text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;'>
                    <p style='color: #888; font-size: 12px;'>&copy; " . date('Y') . " 3M STORE. All rights reserved.</p>
                </div>
            </div>
        ";

        // Save to Database
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssss", $name, $email, $subject_input, $message_content);
            $stmt->execute();
            $stmt->close();
        } else {
            error_log("Contact Form Database Error: " . $conn->error);
            // We can still try to send the email even if DB save fails
        }

        if (sendEmail($to, $subject, $body)) {
            $message_sent = true;
        } else {
            $error_message = "Failed to send message. Please try again later.";
        }
    } else {
        $error_message = "Please fill in all fields.";
    }
}
?>

<main class="section-padding">
    <div class="container">
        <?php if ($message_sent): ?>
            <div style="background: #d4edda; color: #155724; padding: 20px; border-radius: var(--radius); margin-bottom: 30px; text-align: center;">
                <h3 style="margin-bottom: 10px;">Thank you!</h3>
                <p>Our team will contact you soon.</p>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 20px; border-radius: var(--radius); margin-bottom: 30px; text-align: center;">
                <p><?php echo $error_message; ?></p>
            </div>
        <?php endif; ?>

        <div class="shop-header">
            <h1 class="shop-title">Get In Touch</h1>
            <p style="color: var(--gray-mid); max-width: 600px; margin: 0 auto;">Have a question or need assistance? Our team is here to help you with anything you need.</p>
        </div>

        <div class="contact-grid" style="display: grid; grid-template-columns: 1fr; gap: 60px; margin-top: 60px;">
            <div class="contact-info">
                <div style="display: grid; gap: 40px;">
                    <div class="info-card">
                        <h4 style="text-transform: uppercase; letter-spacing: 2px; margin-bottom: 15px; font-size: 14px;">Customer Support</h4>
                        <p style="font-size: 20px; font-weight: 700;">support@3mstore.com</p>
                    </div>
                    
                    <div class="info-card">
                        <h4 style="text-transform: uppercase; letter-spacing: 2px; margin-bottom: 15px; font-size: 14px;">Call Us</h4>
                        <p style="font-size: 20px; font-weight: 700;">+1 (555) 123-4567</p>
                        <p style="color: var(--gray-mid); font-size: 14px; margin-top: 5px;">Mon-Fri: 9am - 6pm EST</p>
                    </div>

                    <div class="info-card">
                        <h4 style="text-transform: uppercase; letter-spacing: 2px; margin-bottom: 15px; font-size: 14px;">Follow Us</h4>
                        <div class="social-links" style="margin-top: 15px;">
                            <a href="https://facebook.com" class="social-icon" style="background: var(--gray-light); color: var(--black);" target="_blank">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                            </a>
                            <a href="https://instagram.com" class="social-icon" style="background: var(--gray-light); color: var(--black);" target="_blank">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                            </a>
                            <a href="https://twitter.com" class="social-icon" style="background: var(--gray-light); color: var(--black);" target="_blank">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg>
                            </a>
                            <a href="https://pinterest.com" class="social-icon" style="background: var(--gray-light); color: var(--black);" target="_blank">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line><circle cx="12" cy="12" r="10"></circle></svg>
                            </a>
                            <a href="https://tiktok.com" class="social-icon" style="background: var(--gray-light); color: var(--black);" target="_blank">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="contact-form-wrapper" style="background: var(--gray-light); padding: 50px; border-radius: var(--radius);">
                <form id="contactForm" class="contact-form" method="POST">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div class="form-group">
                            <label style="display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; margin-bottom: 10px;">Full Name</label>
                            <input type="text" name="name" placeholder="John Doe" style="width: 100%; padding: 15px; border: 1px solid var(--border); border-radius: var(--radius-sm); font-size: 14px;" required>
                        </div>
                        <div class="form-group">
                            <label style="display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; margin-bottom: 10px;">Email Address</label>
                            <input type="email" name="email" placeholder="john@example.com" style="width: 100%; padding: 15px; border: 1px solid var(--border); border-radius: var(--radius-sm); font-size: 14px;" required>
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; margin-bottom: 10px;">Subject</label>
                        <input type="text" name="subject" placeholder="How can we help?" style="width: 100%; padding: 15px; border: 1px solid var(--border); border-radius: var(--radius-sm); font-size: 14px;" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 30px;">
                        <label style="display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; margin-bottom: 10px;">Message</label>
                        <textarea name="message" rows="6" placeholder="Your message here..." style="width: 100%; padding: 15px; border: 1px solid var(--border); border-radius: var(--radius-sm); font-size: 14px; resize: none;" required></textarea>
                    </div>
                    <button type="submit" class="btn" style="width: 100%; padding: 18px;">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</main>

<style>
@media (min-width: 992px) {
    .contact-grid {
        grid-template-columns: 0.8fr 1.2fr !important;
    }
}
</style>

<?php include 'includes/footer.php'; ?>