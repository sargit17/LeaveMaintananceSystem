<?php
session_start();
include "connection.php";
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    require 'vendor/autoload.php';
 
    if (isset($_SESSION['pin'])) 
    {
    
        if(isset($_POST['apply']))
        {

            $leavetype=$_POST['leavetype'];
            $fromdate=$_POST['fromdate'];
            $todate=$_POST['todate'];
            $noofdays=$_POST['noofdays'];
            $leavereason=$_POST['leavereason'];
            $acting=$_POST['acting'];
            $curdate=date("Y");
            $frmdate=date("Y",strtotime($fromdate));
            $tdate=date("Y",strtotime($todate));

            if($leavetype=="CL1")
            {
                $sql2="SELECT (21-(SUM(total_days))) FROM leave_details WHERE Status = 1 AND Empid='".$_SESSION['empid']."' AND CL_id='CL1' AND ((YEAR(FromDate)) = (YEAR(curdate())) OR (YEAR(ToDate)) = (YEAR(curdate())))";
                $res2=mysqli_query($con,$sql2);
                while($row=mysqli_fetch_assoc($res2)) 
                {
                    $blnc_leaves=$row['(21-(SUM(total_days)))'];                     

                    if($blnc_leaves<$noofdays)
                    {
                        header("Location:Leave_Application.php?error=Can't Apply For Medical Leave Beyond The Allocated Days.<br> Please Select Within ". $blnc_leaves." Days");
                        exit();
                    }
                    else
                    {
                        
                        if($leavetype="")
                        {
                            header("Location:Leave_Application.php?error=Choose Any Type Of The Leave To Submit The Application");
                            exit();
                        }
                        else if(empty($fromdate))
                        {
                            header("Location:Leave_Application.php?error=Choose The Date That Your Leave Start Before Submit The Application");
                            exit();
                        }
                        else if(empty($todate))
                        {
                            header("Location:Leave_Application.php?error=Choose The Date That You Will Return To The Duty <br> Before Submit The Application");
                            exit();
                        }
                        else if(empty($noofdays))
                        {
                            header("Location:Leave_Application.php?error=Input The Number Of Your Leave Days To Submit The Application");
                            exit();
                        }
                        else if(empty($leavereason))
                        {
                            header("Location:Leave_Application.php?error=Type The Reason For Your Leave To Submit The Application");
                            exit();
                        }
                        // else if(empty($acting))
                        // {
                        //     header("Location:Leave_Application.php?error=Mention The Acting Person To Submit The Application <br> If No Acting Person Availabe Type 'No Acing Persons'");
                        //     exit();
                        // }
                        // else if((int)substr($noofdays,3)!==5 || (int)substr4($noofdays,3)!==0)
                        // {
                        //     header("Location:Leave_Application.php?error=Input The Number Of Your Leave Days Correctly");
                        //     exit();
                        // }
                        // else if((int)substr($noofdays,4)!==0)
                        // {
                        //     header("Location:Leave_Application.php?error=Input The Number Of Your Leave Days Correctly");
                        //     exit();
                        // }
                        else if($fromdate>$todate)
                        {
                            header("Location:Leave_Application.php?error=The Date Of Commencing Leave Sould Be Equal To Or Greater Than The Date Of Resuming Duties");
                            exit();
                        }
                        else if($frmdate!==$curdate)
                        {
                            header("Location:Leave_Application.php?error=The Date Of Commencing Leave Sould Be Selected In The Current Year");
                            exit();
                        }
                        else if($tdate!==$curdate)
                        {
                            header("Location:Leave_Application.php?error=The Date Of Resuming Duties Sould Be Selected In The Current Year");
                            exit();
                        }                                                
                        else
                        {
                            $sql="INSERT INTO `leave_details`(`Empid`,`FromDate`, `ToDate`, `total_days`, `Reason`, `Acting_Person`, `CL_id`) VALUES ('".$_SESSION['empid']."','$fromdate','$todate', $noofdays, '$leavereason','$acting','".$_POST['leavetype']."')";
                        
                            $res=mysqli_query($con,$sql);    

                            if($res)
                            {
                            // header("Location:Leave_Application.php?success=Your Application Has Been Sent Successfully...!");

                                $sql1="SELECT e.Email FROM employee AS e INNER JOIN manageuser AS u ON e.PIN=u.PIN where u.UserType='A'";
                                $res1=mysqli_query($con,$sql1);
                                $email=array();
                                if(mysqli_num_rows($res1)>0)
                                {                    
                                    while($row1=mysqli_fetch_assoc($res1))
                                    {
                                    array_push($email,$row1['Email']);
                                    }
                                }
                                foreach($email as $eml)
                                {                               

                                    $mail = new PHPMailer(true);
                                
                                        try {
                                            //Enable verbose debug output
                                            $mail->SMTPDebug = 0;//SMTP::DEBUG_SERVER;
                                
                                            //Send using SMTP
                                            $mail->isSMTP();
                                
                                            //Set the SMTP server to send through
                                            $mail->Host = 'smtp.gmail.com';
                                
                                            //Enable SMTP authentication
                                            $mail->SMTPAuth = true;
                                
                                            //SMTP username
                                            $mail->Username = 'nvtileave@gmail.com';
                                
                                            //SMTP password
                                            $mail->Password = 'pvudqogcjxikjmtr';
                                
                                            //Enable TLS encryption;
                                            $mail->SMTPSecure = "";
                                
                                            //TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above
                                            $mail->Port = 587;
                                
                                            //Recipients
                                            $mail->setFrom('nvtileave@gmail.com', 'Leave Maintenance System');
                                
                                            //Add a recipient
                                            $mail->addAddress($eml, $name);
                                
                                            //Set email format to HTML
                                            $mail->isHTML(true);
                                
                                            $mail->Subject = 'Leave Application Arrived';
                                            $mail->Body    = '<p><b style="font-size: 30px;">New Leave Application has been Recieved <a href="http://localhost/final/lms/index.php"> Click here to view </a> </b></p>';
                                
                                            $mail->send();                                                                      

                                            header("Location:Leave_Application.php?success=Your Application Has Been Sent Successfully...!");
                                            exit();
                                        }
                                    
                                        catch (Exception $e) 
                                        {
                                            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                                        }                                        

                                        // exit();
                                }
                            }
                            else
                            {
                                header("Location:Leave_Application.php?error=Application Send Is Failed...");
                                exit();
                                // die(mysqli_error($con));
                            }      
                        }
                    }                                    
                }
            }
            else if($leavetype=="CL2")
            {
                $sql3="SELECT (14-(SUM(total_days))) FROM leave_details WHERE Status = 1 AND Empid='".$_SESSION['empid']."' AND CL_id='CL2' AND ((YEAR(FromDate)) = (YEAR(curdate())) OR (YEAR(ToDate)) = (YEAR(curdate())))";
                $res3=mysqli_query($con,$sql3);
                while($row=mysqli_fetch_assoc($res3)) 
                {
                    $blnc_leaves1=$row['(14-(SUM(total_days)))'];                     

                    if($blnc_leaves1<$noofdays)
                    {
                        header("Location:Leave_Application.php?error=Can't Apply For Annual Leave Beyond The Allocated Days.<br> Please Select Within ".$blnc_leaves1." Days");
                        exit();
                    }  
                    else
                    {
                        
                        if($leavetype="")
                        {
                            header("Location:Leave_Application.php?error=Choose Any Type Of The Leave To Submit The Application");
                            exit();
                        }
                        else if(empty($fromdate))
                        {
                            header("Location:Leave_Application.php?error=Choose The Date That Your Leave Start Before Submit The Application");
                            exit();
                        }
                        else if(empty($todate))
                        {
                            header("Location:Leave_Application.php?error=Choose The Date That You Will Return To The Duty <br> Before Submit The Application");
                            exit();
                        }
                        else if(empty($noofdays))
                        {
                            header("Location:Leave_Application.php?error=Input The Number Of Your Leave Days To Submit The Application");
                            exit();
                        }
                        else if(empty($leavereason))
                        {
                            header("Location:Leave_Application.php?error=Type The Reason For Your Leave To Submit The Application");
                            exit();
                        }
                        // else if(empty($acting))
                        // {
                        //     header("Location:Leave_Application.php?error=Mention The Acting Person To Submit The Application <br> If No Acting Person Availabe Type 'No Acing Persons'");
                        //     exit();
                        // }
                        // else if((int)substr($noofdays,3)!==5 || (int)substr4($noofdays,3)!==0)
                        // {
                        //     header("Location:Leave_Application.php?error=Input The Number Of Your Leave Days Correctly");
                        //     exit();
                        // }
                        // else if((int)substr($noofdays,4)!==0)
                        // {
                        //     header("Location:Leave_Application.php?error=Input The Number Of Your Leave Days Correctly");
                        //     exit();
                        // }
                        else if($fromdate>$todate)
                        {
                            header("Location:Leave_Application.php?error=The Date Of Commencing Leave Sould Be Equal To Or Greater Than The Date Of Resuming Duties");
                            exit();
                        }
                        else if($frmdate!==$curdate)
                        {
                            header("Location:Leave_Application.php?error=The Date Of Commencing Leave Sould Be Selected In The Current Year");
                            exit();
                        }
                        else if($tdate!==$curdate)
                        {
                            header("Location:Leave_Application.php?error=The Date Of Resuming Duties Sould Be Selected In The Current Year");
                            exit();
                        }                                                
                        else
                        {
                            $sql="INSERT INTO `leave_details`(`Empid`,`FromDate`, `ToDate`, `total_days`, `Reason`, `Acting_Person`, `CL_id`) VALUES ('".$_SESSION['empid']."','$fromdate','$todate', $noofdays, '$leavereason','$acting','".$_POST['leavetype']."')";
                        
                            $res=mysqli_query($con,$sql);    

                            if($res)
                            {
                            // header("Location:Leave_Application.php?success=Your Application Has Been Sent Successfully...!");

                                $sql1="SELECT e.Email FROM employee AS e INNER JOIN manageuser AS u ON e.PIN=u.PIN where u.UserType='A'";
                                $res1=mysqli_query($con,$sql1);
                                $email=array();
                                if(mysqli_num_rows($res1)>0)
                                {                    
                                    while($row1=mysqli_fetch_assoc($res1))
                                    {
                                    array_push($email,$row1['Email']);
                                    }
                                }
                                foreach($email as $eml)
                                {                               

                                    $mail = new PHPMailer(true);
                                
                                        try {
                                            //Enable verbose debug output
                                            $mail->SMTPDebug = 0;//SMTP::DEBUG_SERVER;
                                
                                            //Send using SMTP
                                            $mail->isSMTP();
                                
                                            //Set the SMTP server to send through
                                            $mail->Host = 'smtp.gmail.com';
                                
                                            //Enable SMTP authentication
                                            $mail->SMTPAuth = true;
                                
                                            //SMTP username
                                            $mail->Username = 'nvtileave@gmail.com';
                                
                                            //SMTP password
                                            $mail->Password = 'pvudqogcjxikjmtr';
                                
                                            //Enable TLS encryption;
                                            $mail->SMTPSecure = "";
                                
                                            //TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above
                                            $mail->Port = 587;
                                
                                            //Recipients
                                            $mail->setFrom('nvtileave@gmail.com', 'Leave Maintenance System');
                                
                                            //Add a recipient
                                            $mail->addAddress($eml, $name);
                                
                                            //Set email format to HTML
                                            $mail->isHTML(true);
                                
                                            $mail->Subject = 'Leave Application Arrived';
                                            $mail->Body    = '<p><b style="font-size: 30px;">New Leave Application has been Recieved <a href="http://localhost/final/lms/index.php"> Click here to view </a> </b></p>';
                                
                                            $mail->send();                                                                      

                                            header("Location:Leave_Application.php?success=Your Application Has Been Sent Successfully...!");
                                            exit();
                                        }
                                    
                                        catch (Exception $e) 
                                        {
                                            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                                        }                                        

                                        // exit();
                                }
                            }
                            else
                            {
                                header("Location:Leave_Application.php?error=Application Send Is Failed...");
                                exit();
                                // die(mysqli_error($con));
                            }      
                        }
                    }                                    
                }
            }
            else if($leavetype=="CL3")
            {
                $sql4="SELECT (7-(SUM(total_days))) FROM leave_details WHERE Status = 1 AND Empid='".$_SESSION['empid']."' AND CL_id='CL3' AND ((YEAR(FromDate)) = (YEAR(curdate())) OR (YEAR(ToDate)) = (YEAR(curdate())))";
                $res4=mysqli_query($con,$sql4);
                while($row=mysqli_fetch_assoc($res4)) 
                {
                    $blnc_leaves2=$row['(7-(SUM(total_days)))'];                     

                    if($blnc_leaves2<$noofdays)
                    {
                        header("Location:Leave_Application.php?error=Can't Apply For Casual Leave Beyond The Allocated Days.<br> Please Select Within ".$blnc_leaves2." Days");
                        exit();
                    }    
                    else
                    {
                        
                        if($leavetype="")
                        {
                            header("Location:Leave_Application.php?error=Choose Any Type Of The Leave To Submit The Application");
                            exit();
                        }
                        else if(empty($fromdate))
                        {
                            header("Location:Leave_Application.php?error=Choose The Date That Your Leave Start Before Submit The Application");
                            exit();
                        }
                        else if(empty($todate))
                        {
                            header("Location:Leave_Application.php?error=Choose The Date That You Will Return To The Duty <br> Before Submit The Application");
                            exit();
                        }
                        else if(empty($noofdays))
                        {
                            header("Location:Leave_Application.php?error=Input The Number Of Your Leave Days To Submit The Application");
                            exit();
                        }
                        else if(empty($leavereason))
                        {
                            header("Location:Leave_Application.php?error=Type The Reason For Your Leave To Submit The Application");
                            exit();
                        }
                        // else if(empty($acting))
                        // {
                        //     header("Location:Leave_Application.php?error=Mention The Acting Person To Submit The Application <br> If No Acting Person Availabe Type 'No Acing Persons'");
                        //     exit();
                        // }
                        // else if((int)substr($noofdays,3)!==5 || (int)substr4($noofdays,3)!==0)
                        // {
                        //     header("Location:Leave_Application.php?error=Input The Number Of Your Leave Days Correctly");
                        //     exit();
                        // }
                        // else if((int)substr($noofdays,4)!==0)
                        // {
                        //     header("Location:Leave_Application.php?error=Input The Number Of Your Leave Days Correctly");
                        //     exit();
                        // }
                        else if($fromdate>$todate)
                        {
                            header("Location:Leave_Application.php?error=The Date Of Commencing Leave Sould Be Equal To Or Greater Than The Date Of Resuming Duties");
                            exit();
                        }
                        else if($frmdate!==$curdate)
                        {
                            header("Location:Leave_Application.php?error=The Date Of Commencing Leave Sould Be Selected In The Current Year");
                            exit();
                        }
                        else if($tdate!==$curdate)
                        {
                            header("Location:Leave_Application.php?error=The Date Of Resuming Duties Sould Be Selected In The Current Year");
                            exit();
                        }                                                
                        else
                        {
                            $sql="INSERT INTO `leave_details`(`Empid`,`FromDate`, `ToDate`, `total_days`, `Reason`, `Acting_Person`, `CL_id`) VALUES ('".$_SESSION['empid']."','$fromdate','$todate', $noofdays, '$leavereason','$acting','".$_POST['leavetype']."')";
                        
                            $res=mysqli_query($con,$sql);    

                            if($res)
                            {
                            // header("Location:Leave_Application.php?success=Your Application Has Been Sent Successfully...!");

                                $sql1="SELECT e.Email FROM employee AS e INNER JOIN manageuser AS u ON e.PIN=u.PIN where u.UserType='A'";
                                $res1=mysqli_query($con,$sql1);
                                $email=array();
                                if(mysqli_num_rows($res1)>0)
                                {                    
                                    while($row1=mysqli_fetch_assoc($res1))
                                    {
                                    array_push($email,$row1['Email']);
                                    }
                                }
                                foreach($email as $eml)
                                {                               

                                    $mail = new PHPMailer(true);
                                
                                        try {
                                            //Enable verbose debug output
                                            $mail->SMTPDebug = 0;//SMTP::DEBUG_SERVER;
                                
                                            //Send using SMTP
                                            $mail->isSMTP();
                                
                                            //Set the SMTP server to send through
                                            $mail->Host = 'smtp.gmail.com';
                                
                                            //Enable SMTP authentication
                                            $mail->SMTPAuth = true;
                                
                                            //SMTP username
                                            $mail->Username = 'nvtileave@gmail.com';
                                
                                            //SMTP password
                                            $mail->Password = 'pvudqogcjxikjmtr';
                                
                                            //Enable TLS encryption;
                                            $mail->SMTPSecure = "";
                                
                                            //TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above
                                            $mail->Port = 587;
                                
                                            //Recipients
                                            $mail->setFrom('nvtileave@gmail.com', 'Leave Maintenance System');
                                
                                            //Add a recipient
                                            $mail->addAddress($eml, $name);
                                
                                            //Set email format to HTML
                                            $mail->isHTML(true);
                                
                                            $mail->Subject = 'Leave Application Arrived';
                                            $mail->Body    = '<p><b style="font-size: 30px;">New Leave Application has been Recieved <a href="http://localhost/final/lms/index.php"> Click here to view </a> </b></p>';
                                
                                            $mail->send();                                                                      

                                            header("Location:Leave_Application.php?success=Your Application Has Been Sent Successfully...!");
                                            exit();
                                        }
                                    
                                        catch (Exception $e) 
                                        {
                                            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                                        }                                        

                                        // exit();
                                }
                            }
                            else
                            {
                                header("Location:Leave_Application.php?error=Application Send Is Failed...");
                                exit();
                                // die(mysqli_error($con));
                            }      
                        }
                    }                                    
                }
            } 
            else
            {
                if($leavetype="")
                {
                    header("Location:Leave_Application.php?error=Choose Any Type Of The Leave To Submit The Application");
                    exit();
                }
                else if(empty($fromdate))
                {
                    header("Location:Leave_Application.php?error=Choose The Date That Your Leave Start Before Submit The Application");
                    exit();
                }
                else if(empty($todate))
                {
                    header("Location:Leave_Application.php?error=Choose The Date That You Will Return To The Duty <br> Before Submit The Application");
                    exit();
                }
                else if(empty($noofdays))
                {
                    header("Location:Leave_Application.php?error=Input The Number Of Your Leave Days To Submit The Application");
                    exit();
                }
                else if(empty($leavereason))
                {
                    header("Location:Leave_Application.php?error=Type The Reason For Your Leave To Submit The Application");
                    exit();
                }
                // else if(empty($acting))
                // {
                //     header("Location:Leave_Application.php?error=Mention The Acting Person To Submit The Application <br> If No Acting Person Availabe Type 'No Acing Persons'");
                //     exit();
                // }
                // else if((int)substr($noofdays,3)!==5 || (int)substr4($noofdays,3)!==0)
                // {
                //     header("Location:Leave_Application.php?error=Input The Number Of Your Leave Days Correctly");
                //     exit();
                // }
                // else if((int)substr($noofdays,4)!==0)
                // {
                //     header("Location:Leave_Application.php?error=Input The Number Of Your Leave Days Correctly");
                //     exit();
                // }
                else if($fromdate>$todate)
                {
                    header("Location:Leave_Application.php?error=The Date Of Commencing Leave Sould Be Equal To Or Greater Than The Date Of Resuming Duties");
                    exit();
                }
                else if($frmdate!==$curdate)
                {
                    header("Location:Leave_Application.php?error=The Date Of Commencing Leave Sould Be Selected In The Current Year");
                    exit();
                }
                else if($tdate!==$curdate)
                {
                    header("Location:Leave_Application.php?error=The Date Of Resuming Duties Sould Be Selected In The Current Year");
                    exit();
                }                                                
                else
                {
                    $sql="INSERT INTO `leave_details`(`Empid`,`FromDate`, `ToDate`, `total_days`, `Reason`, `Acting_Person`, `CL_id`) VALUES ('".$_SESSION['empid']."','$fromdate','$todate', $noofdays, '$leavereason','$acting','".$_POST['leavetype']."')";
                
                    $res=mysqli_query($con,$sql);    

                    if($res)
                    {
                    // header("Location:Leave_Application.php?success=Your Application Has Been Sent Successfully...!");

                        $sql1="SELECT e.Email FROM employee AS e INNER JOIN manageuser AS u ON e.PIN=u.PIN where u.UserType='A'";
                        $res1=mysqli_query($con,$sql1);
                        $email=array();
                        if(mysqli_num_rows($res1)>0)
                        {                    
                            while($row1=mysqli_fetch_assoc($res1))
                            {
                            array_push($email,$row1['Email']);
                            }
                        }
                        foreach($email as $eml)
                        {                               

                            $mail = new PHPMailer(true);
                        
                                try {
                                    //Enable verbose debug output
                                    $mail->SMTPDebug = 0;//SMTP::DEBUG_SERVER;
                        
                                    //Send using SMTP
                                    $mail->isSMTP();
                        
                                    //Set the SMTP server to send through
                                    $mail->Host = 'smtp.gmail.com';
                        
                                    //Enable SMTP authentication
                                    $mail->SMTPAuth = true;
                        
                                    //SMTP username
                                    $mail->Username = 'nvtileave@gmail.com';
                        
                                    //SMTP password
                                    $mail->Password = 'pvudqogcjxikjmtr';
                        
                                    //Enable TLS encryption;
                                    $mail->SMTPSecure = "";
                        
                                    //TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above
                                    $mail->Port = 587;
                        
                                    //Recipients
                                    $mail->setFrom('nvtileave@gmail.com', 'Leave Maintenance System');
                        
                                    //Add a recipient
                                    $mail->addAddress($eml, $name);
                        
                                    //Set email format to HTML
                                    $mail->isHTML(true);
                        
                                    $mail->Subject = 'Leave Application Arrived';
                                    $mail->Body    = '<p><b style="font-size: 30px;">New Leave Application has been Recieved <a href="http://localhost/final/lms/index.php"> Click here to view </a> </b></p>';
                        
                                    $mail->send();                                                                      

                                    header("Location:Leave_Application.php?success=Your Application Has Been Sent Successfully...!");
                                    exit();
                                }
                            
                                catch (Exception $e) 
                                {
                                    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                                }                                        

                                // exit();
                        }
                    }
                    else
                    {
                        header("Location:Leave_Application.php?error=Application Send Is Failed...");
                        exit();
                        // die(mysqli_error($con));
                    }      
                }
            }            
        }
    }
    else
    {
        header("Location: login.php");
        exit();
    }
?>