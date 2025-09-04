<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="stylesheet" href="style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Rubik:ital,wght@0,300..900;1,300..900&display=swap"
      rel="stylesheet"
    />

    <title>Working Contact Form to Email Using HTML CSS and JavaScript</title>
  </head>
  <body>
    <section class="contact">
      <h2>Contact me!</h2>

      <?php 
if(isset($_POST['submit'])){
    $to = "info@107globalventures.com"; // this is your Email address
    $from = $_POST['email']; // this is the sender's Email address
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $title = $_POST['title'];
    $message = $_POST['message'];
    $subject = "New Message from Contact Form";
   // $subject2 = "Copy of your form submission";
    $message = $name . " " . $phone . "\n\n"." wrote the following:" .". $title .". "\n\n" . $_POST['message'];
    $message2 = "Here is a copy of your message " . $name . "\n\n" . $_POST['message'];

    $headers = "From:" . $from;
    $headers2 = "From:" . $to;
    mail($to,$subject,$message,$headers);
    mail($from,$message2,$headers2); // sends a copy of the message to the sender
    echo "<font color='#FFFAFA'size='3px'>Mail Sent. Thank you " . $name . ", we will contact you shortly.</font>";
    // You can also use header('Location: thank_you.php'); to redirect to another page.
    // You cannot use header and echo together. It's one or the other.
    }
?>

      <form id="contact-form" action="sendemail.php" method="post">
          <input type="hidden" name="to" value="info@107globalventures.com"/>
        <div class="input-box">
          <div class="input-field field">
            <input
              type="text" 
              placeholder="Fullname"  
              id="name" 
              name="name"
              class="item"
              autocomplete="off"
              disable
            />
            <div class="error-txt">Fullname can't be blank</div>
          </div>

          <div class="input-field field">
            <input
              type="email"
              placeholder="Email address"
              id="email" 
              name="email"
              class="item"
              autocomplete="off" disable
            />
            <div class="error-txt">Email address can't be blank</div>
          </div>
        </div>

        <div class="input-box">
          <div class="input-field field">
            <input
              type="text"
              placeholder="Phone Number"
              id="phone" 
              name="phone"
              class="item"
              autocomplete="off" disable
            />
            <div class="error-txt">Phone number can't be blank</div>
          </div>

          <div class="input-field field">
            <input
              type="text"
              placeholder="Subject"
              id="title" 
              name="title"
              class="item" disable
              autocomplete="off"
            />
            <div class="error-txt">Subject can't be blank</div>
          </div>
        </div>

        <div class="textarea-field field">
          <textarea
            id="message" 
            name="message"
            cols="30"
            rows="10"
            placeholder="Your messsage"
            class="item" disable
            autocomplete="off"
          ></textarea>
          <div class="error-txt">Message can't be blank</div>
        </div>

        <button type="submit" name="submit" disable>Send message</button>
      </form>
    </section>
<script src="https://smtpjs.com/v3/smtp.js">
</script>
    <script src="script.js"></script>
  </body>
</html>
