<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../../vendor/autoload.php';//Loads PHPMailer library automatically
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ .'/../../');
$dotenv->load();

//Function for OTP
function sendOTPMail($email,$otp){
      $phpmailer = new PHPMailer(true);
      $phpmailer->CharSet = "UTF-8";//support diff lang,symbols,spec.chara
      try{
      $phpmailer->isSMTP();
      $phpmailer->Host = 'smtp.gmail.com';//Defines which email server to use.
      $phpmailer->SMTPAuth = true;//Required for Gmail login.
      $phpmailer->Port = 587;//TLS secure mail port.
      $phpmailer->Username =$_ENV['G_USERNAME'];//email account.
      $phpmailer->Password =$_ENV['APP_PASS'];//Generated from Gmail security settings.
      $phpmailer->SMTPSecure='tls';

        // Recipients
      $phpmailer->setFrom('smartcare.appointment@gmail.com', 'SmartCare Appointment System');//Email sender identity.
      $phpmailer->addAddress($email); 

        // Content
      $phpmailer->isHTML(true);
      $phpmailer->Subject = 'Password Reset OTP';
      $phpmailer->Body = "
        <h3>Your OTP is: $otp</h3>
        <p>This OTP is valid for 5 min</p>
      ";

      $phpmailer->send();
      }catch(Exception $e){
         echo "<b>Message could not be sent. Mailer Error: </b>{$phpmailer->ErrorInfo}";
      }

}


//Function for Booking
function sendAppointmentMail($type,$data){
      $phpmailer = new PHPMailer(true);
      $phpmailer->CharSet = "UTF-8";//support diff lang,symbols,spec.chara
      try {

      $phpmailer->isSMTP();
      $phpmailer->Host = 'smtp.gmail.com';//Defines which email server to use.
      $phpmailer->SMTPAuth = true;//Required for Gmail login.
      $phpmailer->Port = 587;//TLS secure mail port.
      $phpmailer->Username =$_ENV['G_USERNAME'];//email account.
      $phpmailer->Password =$_ENV['APP_PASS'];//Generated from Gmail security settings.
      $phpmailer->SMTPSecure='tls';


          // Recipients
          $phpmailer->setFrom('smartcare.appointment@gmail.com', 'SmartCare Appointment System');//Email sender identity.
          $phpmailer->addAddress($data['email']); 

          // Content
          $phpmailer->isHTML(true);
          if($type=='book'){
                $phpmailer->Subject = 'Appointment Confirmation!';
                $phpmailer->Body= "
                            <h2 style='color:#2c7be5;text-align:center;'>SmartCare Appointment System</h2>
                            <p style='color:#666;text-align:center;'>Trusted Healthcare Appointment Platform</p>
                            <hr>
                            <p>Dear <b>{$data['name']}</b>,</p>

                            <p style='color:green;text-align:center;'><b>Your appointment has been confirmed.</b></p>

                          <p>
                              <b>Appointment ID:</b> {$data['appo_id']}<br>
                              <b>Doctor:</b> {$data['doctor']}<br>
                              <b>Date:</b> {$data['date']}<br>
                              <b>Time:</b> {$data['time']}
                          </p>

                          <p><b>Reason:</b></p>
                                <p style='background:#f8f9fa; padding:10px; border-left:2px solid #2c7be5;'>
                                {$data['reason']}
                          </p>

                          <p>
                            For assistance, contact <b>support@appointease.com</b> 
                          </p>

                            <hr>
                          <p>
                            Regards,<br>
                            <b>SmartCare Appointment System</b><br>
                                Healthcare Made Simple
                          </p>

                          <p style='font-size:12px; color:#777;'>
                              This is an automated message. Please do not reply.
                          </p>
                    ";

                  }
          elseif($type=='cancel'){  
                      $phpmailer->Subject = 'Appointment Cancelled!';
                      $phpmailer->Body= "
                            <h2 style='color:#2c7be5;text-align:center;'>SmartCare Appointment System</h2>
                            <p style='color:#666;text-align:center;'>Trusted Healthcare Appointment Platform</p>
                            <hr>
                            <p>Dear <b>{$data['name']}</b>,</p>

                            <p style='color:red;text-align:center;'><b>Your appointment has been cancelled.</b></p>

                          <p>
                              <b>Appointment ID:</b> {$data['appo_id']}<br>
                              
                          </p>

                          <p><b>Reason for cancellation:</b></p>
                                <p style='background:#f8f9fa; padding:10px; border-left:2px solid #e71313;'>
                                {$data['reason']}
                          </p>

                          <p>
                            For assistance, contact <b>support@appointease.com</b> 
                          </p>

                            <hr>
                          <p>
                            Regards,<br>
                            <b>SmartCare Appointment System</b><br>
                                Healthcare Made Simple
                          </p>

                          <p style='font-size:12px; color:#777;'>
                              This is an automated message. Please do not reply.
                          </p>
                    ";
          }

          elseif($type=='reschedule'){  
                      $phpmailer->Subject = 'Appointment Rescheduled!';
                      $phpmailer->Body= "
                            <h2 style='color:#2c7be5;text-align:center;'>SmartCare Appointment System</h2>
                            <p style='color:#666;text-align:center;'>Trusted Healthcare Appointment Platform</p>
                            <hr>
                            <p>Dear <b>{$data['name']}</b>,</p>

                            <p style='color:orange;text-align:center;'><b>Your appointment has been rescheduled.</b></p>

                          <p>
                              <b>Appointment ID:</b> {$data['appo_id']}<br>
                              <b>New Date:</b> {$data['date']}<br>
                              <b>New Time:</b> {$data['time']}
                              
                          </p>

                          <p><b>Reason for reschedule:</b></p>
                                <p style='background:#f8f9fa; padding:10px; border-left:2px solid #ed9017;'>
                                {$data['reason']}
                          </p>

                          <p>
                            For assistance, contact <b>support@appointease.com</b></b>
                          </p>

                            <hr>
                          <p>
                            Regards,<br>
                            <b>SmartCare Appointment System</b><br>
                                Healthcare Made Simple
                          </p>

                          <p style='font-size:12px; color:#777;'>
                              This is an automated message. Please do not reply.
                          </p>
                    ";
                  }
          $phpmailer->send();
          
                  } catch (Exception $e) {
                    echo "<b>Message could not be sent. Mailer Error: </b>{$phpmailer->ErrorInfo}";
        }
      }
